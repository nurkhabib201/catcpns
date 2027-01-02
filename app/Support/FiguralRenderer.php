<?php

namespace App\Support;

class FiguralRenderer
{
    /**
     * Render teks soal/opsi dan ubah token [[FIGURAL:...]] menjadi SVG aman
     * (dibangun dari primitif tervalidasi, bukan HTML mentah dari database).
     */
    public static function render(?string $content): string
    {
        $content = (string) $content;
        if ($content === '') {
            return '';
        }

        if (! str_contains($content, '[[FIGURAL:') && ! str_contains($content, '[[TABEL:')) {
            return nl2br(e($content));
        }

        $parts = preg_split('/(\[\[(?:FIGURAL|TABEL):.*?\]\])/s', $content, -1, PREG_SPLIT_DELIM_CAPTURE);
        $html = '';

        foreach ($parts as $part) {
            if (preg_match('/^\[\[FIGURAL:(.*)\]\]$/s', $part, $m)) {
                $spec = json_decode($m[1], true);
                if (is_array($spec)) {
                    $html .= self::buildSvgBlock($spec);
                }
            } elseif (preg_match('/^\[\[TABEL:(.*)\]\]$/s', $part, $m)) {
                $spec = json_decode($m[1], true);
                if (is_array($spec)) {
                    $html .= self::buildTableBlock($spec);
                }
            } elseif (trim($part) !== '') {
                $html .= '<div>'.nl2br(e(trim($part))).'</div>';
            }
        }

        return $html;
    }

    private static function buildTableBlock(array $spec): string
    {
        $headers = $spec['headers'] ?? [];
        $rows = $spec['rows'] ?? [];
        if (! is_array($headers) || ! is_array($rows) || ($headers === [] && $rows === [])) {
            return '';
        }

        $html = '<div class="table-responsive my-2" style="max-width: 420px;">';
        $html .= '<table class="table table-bordered table-sm text-center bg-white mb-0">';

        if ($headers !== []) {
            $html .= '<thead class="table-light"><tr>';
            foreach ($headers as $h) {
                $html .= '<th>'.e((string) $h).'</th>';
            }
            $html .= '</tr></thead>';
        }

        if ($rows !== []) {
            $html .= '<tbody>';
            foreach ($rows as $row) {
                if (! is_array($row)) {
                    continue;
                }
                $html .= '<tr>';
                foreach ($row as $cell) {
                    $html .= '<td>'.e((string) $cell).'</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</tbody>';
        }

        $html .= '</table></div>';

        return $html;
    }

    /** @param array<string, mixed> $spec */
    private static function buildSvgBlock(array $spec): string
    {
        $kind = (string) ($spec['kind'] ?? 'single');

        if ($kind === 'serial') {
            $boxes = (array) ($spec['boxes'] ?? []);
            $cells = '';
            foreach ($boxes as $box) {
                $cells .= '<div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-2 p-1" style="width:76px;height:76px;">'
                    .self::drawCellSvg((array) $box)
                    .'</div><span class="text-secondary fw-bold mx-1">&rarr;</span>';
            }
            $cells .= '<div class="d-inline-flex align-items-center justify-content-center bg-primary-lt border border-primary rounded-2 fw-bold text-primary fs-2" style="width:76px;height:76px;">?</div>';

            return '<div class="d-flex flex-wrap align-items-center gap-1 my-2">'.$cells.'</div>';
        }

        if ($kind === 'analogy') {
            $a = self::drawCellSvg((array) ($spec['a'] ?? []));
            $b = self::drawCellSvg((array) ($spec['b'] ?? []));
            $c = self::drawCellSvg((array) ($spec['c'] ?? []));

            return '<div class="d-flex flex-wrap align-items-center gap-2 my-2">'
                .'<div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-2 p-1" style="width:76px;height:76px;">'.$a.'</div>'
                .'<span class="fw-bold text-secondary fs-3">:</span>'
                .'<div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-2 p-1" style="width:76px;height:76px;">'.$b.'</div>'
                .'<span class="fw-bold text-primary fs-3 mx-1">=</span>'
                .'<div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-2 p-1" style="width:76px;height:76px;">'.$c.'</div>'
                .'<span class="fw-bold text-secondary fs-3">:</span>'
                .'<div class="d-inline-flex align-items-center justify-content-center bg-primary-lt border border-primary rounded-2 fw-bold text-primary fs-2" style="width:76px;height:76px;">?</div>'
                .'</div>';
        }

        // Single figure (dipakai untuk opsi A-E atau soal tunggal)
        return '<div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-2 p-1 my-1" style="width:72px;height:72px;">'
            .self::drawCellSvg((array) ($spec['cell'] ?? $spec))
            .'</div>';
    }

    /** @param array<string, mixed> $cell */
    private static function drawCellSvg(array $cell): string
    {
        $shape = (string) ($cell['shape'] ?? 'arrow');
        $rot = (int) ($cell['rot'] ?? 0);
        $fill = (bool) ($cell['fill'] ?? false);
        $dotPos = $cell['dot'] ?? null; // 'tl'|'tr'|'br'|'bl'|null
        $inner = (string) ($cell['inner'] ?? ''); // 'circle'|'square'|'triangle'|'cross'|''
        $count = max(0, min(6, (int) ($cell['count'] ?? 0)));

        $stroke = '#0f172a';
        $fillColor = $fill ? '#2563eb' : 'none';
        $shapeFill = $fill ? '#2563eb' : '#ffffff';

        $svgBody = '';

        // Sudut dot (jika ada)
        $dotCoords = [
            'tl' => [14, 14],
            'tr' => [50, 14],
            'br' => [50, 50],
            'bl' => [14, 50],
        ];
        if (is_string($dotPos) && isset($dotCoords[$dotPos])) {
            [$dx, $dy] = $dotCoords[$dotPos];
            $svgBody .= '<circle cx="'.$dx.'" cy="'.$dy.'" r="4.5" fill="#dc2626" />';
        }

        // Bentuk utama yang dirotasi terhadap pusat (32, 32)
        $main = match ($shape) {
            'arrow' => '<line x1="32" y1="50" x2="32" y2="16" stroke="'.$stroke.'" stroke-width="3.2" stroke-linecap="round" />'
                .'<polygon points="32,10 23,22 41,22" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.5" stroke-linejoin="round" />',
            'triangle' => '<polygon points="32,13 49,47 15,47" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" stroke-linejoin="round" />',
            'square' => '<rect x="16" y="16" width="32" height="32" rx="3" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" />',
            'diamond' => '<polygon points="32,12 52,32 32,52 12,32" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" stroke-linejoin="round" />',
            'pentagon' => '<polygon points="32,12 51,26 44,49 20,49 13,26" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" stroke-linejoin="round" />',
            'lshape' => '<path d="M22 14 V46 H46" fill="none" stroke="'.$stroke.'" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />'
                .'<circle cx="22" cy="14" r="4" fill="'.$fillColor.'" stroke="'.$stroke.'" stroke-width="2" />',
            'halfcircle' => '<path d="M14 36 A18 18 0 0 1 50 36 Z" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" />',
            'circle' => '<circle cx="32" cy="32" r="18" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" />',
            default => '<circle cx="32" cy="32" r="16" fill="'.$shapeFill.'" stroke="'.$stroke.'" stroke-width="2.8" />',
        };

        $svgBody .= '<g transform="rotate('.$rot.' 32 32)">'.$main.'</g>';

        // Elemen dalam (untuk analogi / ketidaksamaan)
        if ($inner === 'circle') {
            $svgBody .= '<circle cx="32" cy="32" r="7" fill="#0f172a" />';
        } elseif ($inner === 'square') {
            $svgBody .= '<rect x="26" y="26" width="12" height="12" fill="#0f172a" />';
        } elseif ($inner === 'triangle') {
            $svgBody .= '<polygon points="32,25 38,37 26,37" fill="#0f172a" />';
        } elseif ($inner === 'cross') {
            $svgBody .= '<line x1="26" y1="26" x2="38" y2="38" stroke="#dc2626" stroke-width="2.5" />'
                .'<line x1="38" y1="26" x2="26" y2="38" stroke="#dc2626" stroke-width="2.5" />';
        }

        // Titik hitungan di bagian bawah (jika ada)
        if ($count > 0) {
            $startX = 32 - (($count - 1) * 9) / 2;
            for ($k = 0; $k < $count; $k++) {
                $cx = $startX + $k * 9;
                $svgBody .= '<circle cx="'.$cx.'" cy="56" r="2.8" fill="#0f172a" />';
            }
        }

        return '<svg viewBox="0 0 64 64" width="62" height="62" aria-hidden="true">'.$svgBody.'</svg>';
    }
}
