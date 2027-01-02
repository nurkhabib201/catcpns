<?php

namespace App\Support;

use App\Models\ExamAnswer;
use App\Models\Package;
use App\Models\Question;
use Illuminate\Support\Collection;

/**
 * Undian soal anti-berulang.
 *
 * Soal tidak lagi diambil tetap dari paket yang dipilih, melainkan diundi
 * acak dari seluruh bank soal. Prioritas pemilihan per kategori:
 *   1. teks soal unik yang belum pernah dilihat user ini,
 *   2. teks soal unik yang sudah pernah dilihat,
 *   3. salinan teks yang sama (hanya bila stok teks unik di bank memang
 *      tidak cukup untuk memenuhi kuota, agar jumlah soal tetap utuh;
 *      pengulangan disebar merata, tidak menumpuk di satu teks).
 *
 * Dedupe memakai teks soal yang dinormalisasi, jadi salinan teks yang sama
 * di paket lain tidak terpilih dua kali selama stok unik masih ada.
 */
class ExamQuestionDraw
{
    /** Komposisi SKD gabungan standar CAT BKN (juga dipakai Tryout Kedinasan). */
    public const SKD_QUOTA = ['TWK' => 30, 'TIU' => 35, 'TKP' => 45];

    /**
     * @return Collection<int, int> id soal terurut tampil (TWK, TIU, TKP untuk SKD)
     */
    public static function drawForPackage(Package $package, int $userId): Collection
    {
        // Kedinasan memakai format SKD yang sama: kuota 30/35/45 dari bank
        // soal yang sama (paket kedinasan tidak punya soal tetap sendiri).
        $quota = $package->isCombinedSkd()
            ? self::SKD_QUOTA
            : [strtoupper((string) $package->category) => max(0, $package->questions()->count())];

        $categories = array_keys(array_filter($quota, fn ($n) => $n > 0));
        if ($categories === []) {
            return collect();
        }

        $candidates = Question::query()
            ->join('packages', 'packages.id', '=', 'questions.package_id')
            ->where(function ($q) use ($categories) {
                $q->whereIn('questions.category', $categories)
                    ->orWhere(function ($q2) use ($categories) {
                        $q2->where(function ($q3) {
                            $q3->whereNull('questions.category')->orWhere('questions.category', '');
                        })->whereIn('packages.category', $categories);
                    });
            })
            ->get([
                'questions.id',
                'questions.category',
                'questions.sub_topic',
                'questions.question_text',
                'packages.category as package_category',
            ]);

        $seenHashes = self::seenTextHashes($userId);

        $drawn = collect();
        foreach ($quota as $category => $count) {
            if ($count <= 0) {
                continue;
            }

            $pool = $candidates
                ->filter(fn ($q) => strtoupper((string) ($q->category ?: $q->package_category)) === $category)
                ->shuffle()
                ->values();

            $picked = match (true) {
                $category === 'TIU' && $count >= 15 => self::pickBalancedTiuPool($pool, $count, $seenHashes),
                $category === 'TWK' && $count >= 15 => self::pickBalancedTwkPool($pool, $count, $seenHashes),
                $category === 'TKP' && $count >= 15 => self::pickBalancedTkpPool($pool, $count, $seenHashes),
                default => self::pickFromPool($pool, $count, $seenHashes),
            };

            $drawn = $drawn->concat($picked);
        }

        return $drawn->values();
    }

    public static function normalizeText(?string $text): string
    {
        $text = mb_strtolower(strip_tags((string) $text));
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text) ?? '';

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
    }

    public static function textHash(?string $text): string
    {
        return sha1(self::normalizeText($text));
    }

    /** Hash teks semua soal yang pernah muncul di sesi user ini. */
    private static function seenTextHashes(int $userId): array
    {
        return ExamAnswer::query()
            ->join('exam_sessions', 'exam_sessions.id', '=', 'exam_answers.exam_session_id')
            ->join('questions', 'questions.id', '=', 'exam_answers.question_id')
            ->where('exam_sessions.user_id', $userId)
            ->pluck('questions.question_text')
            ->map(fn ($text) => self::textHash($text))
            ->unique()
            ->flip()
            ->all();
    }

    /**
     * @param  Collection<int, Question>  $pool  kandidat acak satu kategori
     * @param  array<string, int>  $seenHashes
     * @return Collection<int, int>
     */
    private static function pickFromPool(Collection $pool, int $count, array $seenHashes): Collection
    {
        // Kelompokkan salinan teks yang sama; wakil tiap teks dipilih acak
        // karena $pool sudah diacak.
        $byHash = [];
        foreach ($pool as $question) {
            $byHash[self::textHash($question->question_text)][] = $question->id;
        }

        $unseenUnique = [];
        $seenUnique = [];
        foreach ($byHash as $hash => $ids) {
            if (isset($seenHashes[$hash])) {
                $seenUnique[] = $ids[0];
            } else {
                $unseenUnique[] = $ids[0];
            }
        }
        shuffle($unseenUnique);
        shuffle($seenUnique);

        $picked = array_slice(array_merge($unseenUnique, $seenUnique), 0, $count);

        // Stok teks unik tidak cukup: lengkapi dari salinan teks lain secara
        // bergiliran (round-robin) agar pengulangan tersebar merata dan
        // teks yang belum pernah dilihat user didahulukan.
        if (count($picked) < $count) {
            $usedIds = array_flip($picked);
            $unseenHashes = [];
            $seenHashList = [];
            foreach (array_keys($byHash) as $hash) {
                if (isset($seenHashes[$hash])) {
                    $seenHashList[] = $hash;
                } else {
                    $unseenHashes[] = $hash;
                }
            }
            shuffle($unseenHashes);
            shuffle($seenHashList);
            $hashes = array_merge($unseenHashes, $seenHashList);

            $round = 1;
            while (count($picked) < $count) {
                $progress = false;
                foreach ($hashes as $hash) {
                    if (count($picked) >= $count) {
                        break;
                    }
                    $candidate = $byHash[$hash][$round] ?? null;
                    if ($candidate !== null && ! isset($usedIds[$candidate])) {
                        $picked[] = $candidate;
                        $usedIds[$candidate] = true;
                        $progress = true;
                    }
                }
                if (! $progress) {
                    break; // bank benar-benar habis
                }
                $round++;
            }
        }

        return collect($picked);
    }

    /**
     * Bagi undian TIU secara proporsional agar setiap sesi (Paket TIU maupun
     * SKD Gabungan) selalu memuat soal gambar (figural), deret/tabel/suku ke-n,
     * verbal/logika/analitis, peluang/statistika/kuantitatif, dan aritmetika/hitung cepat.
     *
     * @param  Collection<int, Question>  $pool
     * @param  array<string, int>  $seenHashes
     * @return Collection<int, int>
     */
    private static function pickBalancedTiuPool(Collection $pool, int $count, array $seenHashes): Collection
    {
        $buckets = [
            'figural' => collect(),
            'deret' => collect(),
            'verbal' => collect(),
            'peluang' => collect(),
            'aritmetika' => collect(),
        ];

        foreach ($pool as $q) {
            $sub = mb_strtolower((string) ($q->sub_topic ?? ''));
            $txt = (string) $q->question_text;

            if (str_contains($txt, '[[FIGURAL:') || str_contains($sub, 'figural')) {
                $buckets['figural']->push($q);
            } elseif (
                str_contains($txt, '[[TABEL:')
                || str_contains($sub, 'deret')
                || str_contains($sub, 'tabel')
                || str_contains($sub, 'suku ke')
            ) {
                $buckets['deret']->push($q);
            } elseif (
                str_contains($sub, 'verbal')
                || str_contains($sub, 'analogi')
                || str_contains($sub, 'silogisme')
                || str_contains($sub, 'analitis')
                || str_contains($sub, 'logika')
                || str_contains($sub, 'induktif')
                || str_contains($sub, 'sinonim')
                || str_contains($sub, 'antonim')
                || str_contains($sub, 'negasi')
            ) {
                $buckets['verbal']->push($q);
            } elseif (
                str_contains($sub, 'peluang')
                || str_contains($sub, 'kombinatorika')
                || str_contains($sub, 'statistika')
                || str_contains($sub, 'median')
                || str_contains($sub, 'perbandingan kuantitatif')
                || str_contains($sub, 'kecukupan data')
            ) {
                $buckets['peluang']->push($q);
            } else {
                $buckets['aritmetika']->push($q);
            }
        }

        $figuralN = max(1, (int) round($count * 0.14));
        $deretN = max(1, (int) round($count * 0.20));
        $verbalN = max(1, (int) round($count * 0.28));
        $peluangN = max(1, (int) round($count * 0.14));
        $aritN = max(0, $count - ($figuralN + $deretN + $verbalN + $peluangN));

        $targets = [
            'figural' => $figuralN,
            'deret' => $deretN,
            'verbal' => $verbalN,
            'peluang' => $peluangN,
            'aritmetika' => $aritN,
        ];

        $picked = collect();
        foreach ($targets as $key => $targetCount) {
            if ($targetCount <= 0 || $buckets[$key]->isEmpty()) {
                continue;
            }
            $picked = $picked->concat(self::pickFromPool($buckets[$key], $targetCount, $seenHashes));
        }

        $picked = $picked->unique()->values();
        if ($picked->count() < $count) {
            $used = $picked->flip();
            $remainingPool = $pool->reject(fn ($q) => isset($used[$q->id]))->values();
            $extra = self::pickFromPool($remainingPool, $count - $picked->count(), $seenHashes);
            $picked = $picked->concat($extra)->unique()->values();
        }

        return $picked->take($count)->shuffle()->values();
    }

    /**
     * Bagi undian TWK secara proporsional agar setiap sesi (Paket TWK maupun
     * SKD Gabungan) selalu memuat Pancasila/Bhinneka, UUD/Konstitusi/Demokrasi,
     * Sejarah/Ancaman/Bela Negara, Integritas/Nasionalisme, dan Bahasa Indonesia (EYD V),
     * lalu diacak urutannya.
     *
     * @param  Collection<int, Question>  $pool
     * @param  array<string, int>  $seenHashes
     * @return Collection<int, int>
     */
    private static function pickBalancedTwkPool(Collection $pool, int $count, array $seenHashes): Collection
    {
        $buckets = [
            'pancasila' => collect(),
            'uud' => collect(),
            'sejarah' => collect(),
            'integritas' => collect(),
            'bahasa' => collect(),
        ];

        foreach ($pool as $q) {
            $sub = mb_strtolower((string) ($q->sub_topic ?? ''));

            if (str_contains($sub, 'bahasa') || str_contains($sub, 'eyd') || str_contains($sub, 'gagasan') || str_contains($sub, 'ide pokok') || str_contains($sub, 'kalimat')) {
                $buckets['bahasa']->push($q);
            } elseif (str_contains($sub, 'pancasila') || str_contains($sub, 'bhinneka') || str_contains($sub, 'budaya')) {
                $buckets['pancasila']->push($q);
            } elseif (str_contains($sub, 'uud') || str_contains($sub, 'konstitusi') || str_contains($sub, 'amandemen') || str_contains($sub, 'demokrasi') || str_contains($sub, 'pemilu') || str_contains($sub, 'otoda') || str_contains($sub, 'tata negara')) {
                $buckets['uud']->push($q);
            } elseif (str_contains($sub, 'sejarah') || str_contains($sub, 'pergerakan') || str_contains($sub, 'kemerdekaan') || str_contains($sub, 'ancaman') || str_contains($sub, 'bela negara') || str_contains($sub, 'nkri')) {
                $buckets['sejarah']->push($q);
            } else {
                $buckets['integritas']->push($q);
            }
        }

        $pancasilaN = max(1, (int) round($count * 0.20));
        $uudN = max(1, (int) round($count * 0.23));
        $sejarahN = max(1, (int) round($count * 0.20));
        $bahasaN = max(1, (int) round($count * 0.20));
        $integritasN = max(0, $count - ($pancasilaN + $uudN + $sejarahN + $bahasaN));

        $targets = [
            'pancasila' => $pancasilaN,
            'uud' => $uudN,
            'sejarah' => $sejarahN,
            'bahasa' => $bahasaN,
            'integritas' => $integritasN,
        ];

        $picked = collect();
        foreach ($targets as $key => $targetCount) {
            if ($targetCount <= 0 || $buckets[$key]->isEmpty()) {
                continue;
            }
            $picked = $picked->concat(self::pickFromPool($buckets[$key], $targetCount, $seenHashes));
        }

        $picked = $picked->unique()->values();
        if ($picked->count() < $count) {
            $used = $picked->flip();
            $remainingPool = $pool->reject(fn ($q) => isset($used[$q->id]))->values();
            $extra = self::pickFromPool($remainingPool, $count - $picked->count(), $seenHashes);
            $picked = $picked->concat($extra)->unique()->values();
        }

        return $picked->take($count)->shuffle()->values();
    }

    /**
     * Bagi undian TKP secara proporsional agar setiap sesi (Paket TKP maupun
     * SKD Gabungan) selalu memuat Pelayanan Publik, Jejaring Kerja, Sosial Budaya,
     * Adaptasi TIK, Profesionalisme, dan Anti-Radikalisme, lalu diacak urutannya.
     *
     * @param  Collection<int, Question>  $pool
     * @param  array<string, int>  $seenHashes
     * @return Collection<int, int>
     */
    private static function pickBalancedTkpPool(Collection $pool, int $count, array $seenHashes): Collection
    {
        $buckets = [
            'pelayanan' => collect(),
            'jejaring' => collect(),
            'sosbud' => collect(),
            'tik' => collect(),
            'profesionalisme' => collect(),
            'antiradikalisme' => collect(),
        ];

        foreach ($pool as $q) {
            $sub = mb_strtolower((string) ($q->sub_topic ?? ''));

            if (str_contains($sub, 'pelayanan')) {
                $buckets['pelayanan']->push($q);
            } elseif (str_contains($sub, 'jejaring') || str_contains($sub, 'tim') || str_contains($sub, 'kepemimpinan')) {
                $buckets['jejaring']->push($q);
            } elseif (str_contains($sub, 'sosial') || str_contains($sub, 'budaya')) {
                $buckets['sosbud']->push($q);
            } elseif (str_contains($sub, 'tik') || str_contains($sub, 'teknologi') || str_contains($sub, 'digital')) {
                $buckets['tik']->push($q);
            } elseif (str_contains($sub, 'radikal') || str_contains($sub, 'intoleran')) {
                $buckets['antiradikalisme']->push($q);
            } else {
                $buckets['profesionalisme']->push($q);
            }
        }

        $n1 = max(1, (int) round($count * 0.18));
        $n2 = max(1, (int) round($count * 0.16));
        $n3 = max(1, (int) round($count * 0.16));
        $n4 = max(1, (int) round($count * 0.16));
        $n5 = max(1, (int) round($count * 0.17));
        $n6 = max(0, $count - ($n1 + $n2 + $n3 + $n4 + $n5));

        $targets = [
            'pelayanan' => $n1,
            'jejaring' => $n2,
            'sosbud' => $n3,
            'tik' => $n4,
            'profesionalisme' => $n5,
            'antiradikalisme' => $n6,
        ];

        $picked = collect();
        foreach ($targets as $key => $targetCount) {
            if ($targetCount <= 0 || $buckets[$key]->isEmpty()) {
                continue;
            }
            $picked = $picked->concat(self::pickFromPool($buckets[$key], $targetCount, $seenHashes));
        }

        $picked = $picked->unique()->values();
        if ($picked->count() < $count) {
            $used = $picked->flip();
            $remainingPool = $pool->reject(fn ($q) => isset($used[$q->id]))->values();
            $extra = self::pickFromPool($remainingPool, $count - $picked->count(), $seenHashes);
            $picked = $picked->concat($extra)->unique()->values();
        }

        return $picked->take($count)->shuffle()->values();
    }
}
