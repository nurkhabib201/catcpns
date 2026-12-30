<?php

namespace App\Support;

use Throwable;

class ServerHealth
{
    /**
     * Baca statistik RAM, Swap, dan Storage server tanpa shell_exec
     * (aman jika fungsi exec dinonaktifkan di production).
     *
     * @return array<string, mixed>
     */
    public static function summary(): array
    {
        $diskPath = base_path();
        $diskTotal = @disk_total_space($diskPath) ?: 0;
        $diskFree = @disk_free_space($diskPath) ?: 0;
        $diskUsed = max(0, $diskTotal - $diskFree);
        $diskUsedPct = $diskTotal > 0 ? round(($diskUsed / $diskTotal) * 100, 1) : 0.0;

        $memTotalMb = null;
        $memAvailMb = null;
        $memUsedMb = null;
        $memUsedPct = null;
        $swapTotalMb = null;
        $swapUsedMb = null;

        try {
            if (is_readable('/proc/meminfo')) {
                $raw = file_get_contents('/proc/meminfo');
                if ($raw !== false) {
                    $kb = [];
                    foreach (explode("\n", $raw) as $line) {
                        if (preg_match('/^([A-Za-z0-9_()]+):\s+(\d+)\s+kB/i', trim($line), $m)) {
                            $kb[$m[1]] = (int) $m[2];
                        }
                    }

                    if (! empty($kb['MemTotal'])) {
                        $memTotalMb = round($kb['MemTotal'] / 1024);
                        $availKb = $kb['MemAvailable'] ?? (($kb['MemFree'] ?? 0) + ($kb['Buffers'] ?? 0) + ($kb['Cached'] ?? 0));
                        $memAvailMb = round($availKb / 1024);
                        $memUsedMb = max(0, $memTotalMb - $memAvailMb);
                        $memUsedPct = $memTotalMb > 0 ? round(($memUsedMb / $memTotalMb) * 100, 1) : 0.0;
                    }

                    if (isset($kb['SwapTotal'])) {
                        $swapTotalMb = round($kb['SwapTotal'] / 1024);
                        $swapFreeMb = round(($kb['SwapFree'] ?? 0) / 1024);
                        $swapUsedMb = max(0, $swapTotalMb - $swapFreeMb);
                    }
                }
            }
        } catch (Throwable) {
            // Biarkan null jika tidak tersedia (mis. Windows lokal)
        }

        $alarms = [];
        $overall = 'ok'; // ok | warning | danger

        if ($memAvailMb !== null) {
            if ($memAvailMb < 250 || $memUsedPct >= 88) {
                $overall = 'danger';
                $alarms[] = [
                    'level' => 'danger',
                    'title' => 'RAM Kritis — Disarankan Upgrade VPS!',
                    'message' => "RAM tersedia tinggal {$memAvailMb} MB (< 250 MB, terpakai {$memUsedPct}%). Sebaiknya segera upgrade VPS ke paket RAM lebih besar (mis. 4 GB).",
                ];
            } elseif ($memAvailMb < 450 || $memUsedPct >= 78) {
                if ($overall === 'ok') {
                    $overall = 'warning';
                }
                $alarms[] = [
                    'level' => 'warning',
                    'title' => 'RAM Mulai Menipis',
                    'message' => "RAM tersedia tersisa {$memAvailMb} MB (terpakai {$memUsedPct}%). Pantau saat banyak peserta ujian bersamaan.",
                ];
            }
        }

        if ($diskTotal > 0) {
            $diskFreeGb = round($diskFree / (1024 ** 3), 1);
            if ($diskUsedPct >= 85 || $diskFreeGb < 3) {
                $overall = 'danger';
                $alarms[] = [
                    'level' => 'danger',
                    'title' => 'Storage Hampir Penuh — Perlu Tindakan!',
                    'message' => "Disk sudah terpakai {$diskUsedPct}% (sisa {$diskFreeGb} GB). Hapus backup/log lama atau upgrade kapasitas disk VPS.",
                ];
            } elseif ($diskUsedPct >= 75 || $diskFreeGb < 6) {
                if ($overall === 'ok') {
                    $overall = 'warning';
                }
                $alarms[] = [
                    'level' => 'warning',
                    'title' => 'Storage Mulai Padat',
                    'message' => "Disk sudah terpakai {$diskUsedPct}% (sisa {$diskFreeGb} GB).",
                ];
            }
        }

        return [
            'overall' => $overall,
            'alarms' => $alarms,
            'ram' => [
                'supported' => $memTotalMb !== null,
                'total_mb' => $memTotalMb,
                'used_mb' => $memUsedMb,
                'avail_mb' => $memAvailMb,
                'used_pct' => $memUsedPct,
            ],
            'swap' => [
                'supported' => $swapTotalMb !== null && $swapTotalMb > 0,
                'total_mb' => $swapTotalMb,
                'used_mb' => $swapUsedMb,
            ],
            'disk' => [
                'total_gb' => round($diskTotal / (1024 ** 3), 1),
                'used_gb' => round($diskUsed / (1024 ** 3), 1),
                'free_gb' => round($diskFree / (1024 ** 3), 1),
                'used_pct' => $diskUsedPct,
            ],
        ];
    }
}
