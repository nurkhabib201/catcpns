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

            $drawn = $drawn->concat(self::pickFromPool($pool, $count, $seenHashes));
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
}
