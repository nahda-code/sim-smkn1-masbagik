<?php

namespace App\Libraries;

/**
 * Pure-PHP PDF 1.4 generator tanpa dependensi eksternal (bekerja 100% offline di XAMPP Windows & cPanel Linux).
 * Menghasilkan file .pdf biner valid dengan Kop Surat, tabel multi-halaman, nomor halaman, dan blok tanda tangan.
 */
class SimplePdfBuilder
{
    /** @var list<string> */
    private array $pages = [];
    private string $currentStream = '';
    private float $y = 800.0;
    private float $pageW = 595.28; // A4 portrait width (pt)
    private float $pageH = 841.89; // A4 portrait height (pt)
    private float $marginL = 40.0;
    private float $marginR = 40.0;
    private float $marginB = 55.0;

    /**
     * Bangun dokumen PDF laporan tabel resmi (mis. Jurnal & Absensi Multi-App).
     *
     * @param array<string, mixed>       $setting InstitutionSettingModel::getCurrent()
     * @param list<string>               $headers
     * @param list<float>                $colWidths Total ~515 pt
     * @param list<list<string>>         $rows
     * @param list<string>               $metaLines
     */
    public static function buildTableReport(
        array $setting,
        string $reportTitle,
        array $metaLines,
        array $headers,
        array $colWidths,
        array $rows
    ): string {
        $pdf = new self();
        $pdf->startPage();

        // Kop Surat Sekolah
        $pdf->drawTextCenter((string) ($setting['school_header_line1'] ?? 'DINAS PENDIDIKAN DAN KEBUDAYAAN'), 8.5, true);
        $pdf->y -= 13;
        $pdf->drawTextCenter((string) ($setting['school_name'] ?? 'SMK NEGERI 1 MASBAGIK'), 13, true);
        $pdf->y -= 13;
        $pdf->drawTextCenter((string) ($setting['school_address'] ?? ''), 8, false);
        $pdf->y -= 10;
        $pdf->drawTextCenter((string) ($setting['school_contact'] ?? ''), 7.5, false);
        $pdf->y -= 6;
        $pdf->drawHLine($pdf->marginL, $pdf->pageW - $pdf->marginR, $pdf->y, 1.4);
        $pdf->y -= 2.5;
        $pdf->drawHLine($pdf->marginL, $pdf->pageW - $pdf->marginR, $pdf->y, 0.5);
        $pdf->y -= 18;

        // Judul Laporan
        $pdf->drawTextCenter(strtoupper($reportTitle), 11, true);
        $pdf->y -= 14;
        foreach ($metaLines as $m) {
            $pdf->drawTextLeft($m, $pdf->marginL, 8.5, false);
            $pdf->y -= 11;
        }
        $pdf->y -= 6;

        // Header Tabel
        $pdf->drawTableHeader($headers, $colWidths);

        if ($rows === []) {
            $pdf->drawTableRow(['Tidak ada data untuk periode / filter yang dipilih.'], [array_sum($colWidths)], $headers, $colWidths);
        } else {
            foreach ($rows as $row) {
                $pdf->drawTableRow($row, $colWidths, $headers, $colWidths);
            }
        }

        // Blok Tanda Tangan
        $pdf->y -= 24;
        if ($pdf->y < 140) {
            $pdf->finishPage();
            $pdf->startPage();
        }
        $leftX  = $pdf->marginL + 10;
        $rightX = $pdf->pageW - $pdf->marginR - 200;
        $city   = (string) ($setting['city_name'] ?? 'Masbagik');
        $dateId = date('d/m/Y');

        $pdf->drawTextLeft('Mengetahui,', $leftX, 9, false);
        $pdf->drawTextLeft($city . ', ' . $dateId, $rightX, 9, false);
        $pdf->y -= 12;
        $pdf->drawTextLeft((string) ($setting['tpms_title'] ?? 'Ketua TPMS'), $leftX, 9, false);
        $pdf->drawTextLeft((string) ($setting['principal_title'] ?? 'Kepala Sekolah'), $rightX, 9, false);
        $pdf->y -= 44;
        $pdf->drawTextLeft((string) ($setting['tpms_name'] ?? 'TPMS'), $leftX, 9, true);
        $pdf->drawTextLeft((string) ($setting['principal_name'] ?? 'Kepala Sekolah'), $rightX, 9, true);
        $pdf->y -= 11;
        $pdf->drawTextLeft('NIP. ' . (string) ($setting['tpms_nip'] ?? '-'), $leftX, 8.5, false);
        $pdf->drawTextLeft('NIP. ' . (string) ($setting['principal_nip'] ?? '-'), $rightX, 8.5, false);

        $pdf->finishPage();

        return $pdf->output();
    }

    /**
     * Bangun dokumen PDF formal terstruktur (Surat Panggilan BK, Berita Acara Supervisi, Rekap SPMI).
     *
     * @param array<string, mixed>                                  $meta
     * @param list<array{heading?:string, lines:list<string>}>      $sections
     */
    public static function renderDocument(array $meta, array $sections): string
    {
        $pdf = new self();
        $pdf->startPage();

        $schoolHeader = (string) ($meta['header_line1'] ?? 'PEMERINTAH PROVINSI NUSA TENGGARA BARAT — DINAS PENDIDIKAN DAN KEBUDAYAAN');
        $schoolName   = (string) ($meta['school_name'] ?? 'SMK NEGERI 1 MASBAGIK');
        $schoolAddr   = (string) ($meta['school_address'] ?? 'Jl. Raya Masbagik - Selong, Masbagik Selatan, Lombok Timur, NTB');

        $pdf->drawTextCenter($schoolHeader, 8, true);
        $pdf->y -= 13;
        $pdf->drawTextCenter($schoolName, 13.5, true);
        $pdf->y -= 13;
        $pdf->drawTextCenter($schoolAddr, 8, false);
        $pdf->y -= 7;
        $pdf->drawHLine($pdf->marginL, $pdf->pageW - $pdf->marginR, $pdf->y, 1.5);
        $pdf->y -= 2.5;
        $pdf->drawHLine($pdf->marginL, $pdf->pageW - $pdf->marginR, $pdf->y, 0.5);
        $pdf->y -= 20;

        $pdf->drawTextCenter(strtoupper((string) ($meta['title'] ?? 'DOKUMEN RESMI')), 11.5, true);
        $pdf->y -= 14;
        if (! empty($meta['subtitle'])) {
            $pdf->drawTextCenter((string) $meta['subtitle'], 9, false);
            $pdf->y -= 16;
        }

        foreach ($sections as $sec) {
            if ($pdf->y < 110) {
                $pdf->finishPage();
                $pdf->startPage();
            }
            if (! empty($sec['heading'])) {
                $pdf->drawTextLeft((string) $sec['heading'], $pdf->marginL, 9.5, true);
                $pdf->y -= 13;
            }
            foreach (($sec['lines'] ?? []) as $line) {
                foreach ($pdf->wrapText((string) $line, 92, 12) as $wrapped) {
                    if ($pdf->y < 85) {
                        $pdf->finishPage();
                        $pdf->startPage();
                    }
                    $pdf->drawTextLeft($wrapped, $pdf->marginL, 9, false);
                    $pdf->y -= 12.5;
                }
            }
            $pdf->y -= 8;
        }

        if (! empty($meta['signer_right_name']) || ! empty($meta['signer_left_name'])) {
            $pdf->y -= 16;
            if ($pdf->y < 140) {
                $pdf->finishPage();
                $pdf->startPage();
            }
            $leftX  = $pdf->marginL + 10;
            $rightX = $pdf->pageW - $pdf->marginR - 200;
            $city   = (string) ($meta['city'] ?? 'Masbagik');
            $dateId = (string) ($meta['date_label'] ?? date('d/m/Y'));

            $pdf->drawTextLeft((string) ($meta['signer_left_prefix'] ?? 'Mengetahui,'), $leftX, 9, false);
            $pdf->drawTextLeft($city . ', ' . $dateId, $rightX, 9, false);
            $pdf->y -= 12;
            $pdf->drawTextLeft((string) ($meta['signer_left_title'] ?? 'Kepala Sekolah'), $leftX, 9, false);
            $pdf->drawTextLeft((string) ($meta['signer_right_title'] ?? 'Koordinator BK'), $rightX, 9, false);
            $pdf->y -= 44;
            $pdf->drawTextLeft((string) ($meta['signer_left_name'] ?? 'Makbuludin, S.Pd., M.Pd.'), $leftX, 9, true);
            $pdf->drawTextLeft((string) ($meta['signer_right_name'] ?? 'Baiq Nurul Aini, S.Pd.'), $rightX, 9, true);
            $pdf->y -= 11;
            $pdf->drawTextLeft('NIP. ' . (string) ($meta['signer_left_nip'] ?? '197005121998021001'), $leftX, 8.5, false);
            $pdf->drawTextLeft('NIP. ' . (string) ($meta['signer_right_nip'] ?? '199003212015032004'), $rightX, 8.5, false);
        }

        $pdf->finishPage();

        return $pdf->output();
    }

    private function startPage(): void
    {
        $this->currentStream = '';
        $this->y             = $this->pageH - 42.0;
    }

    private function finishPage(): void
    {
        $pageNum = count($this->pages) + 1;
        $footer  = 'Halaman ' . $pageNum . ' — SI-SPMI SMKN 1 Masbagik (Otomatis dari Paket Multi-App)';
        $this->currentStream .= sprintf(
            "BT /F1 7.5 Tf %.2f 26 Td (%s) Tj ET\n",
            $this->marginL,
            $this->escapePdfText($footer)
        );
        $this->pages[] = $this->currentStream;
    }

    /**
     * @param list<string> $headers
     * @param list<float>  $widths
     */
    private function drawTableHeader(array $headers, array $widths): void
    {
        $rowH = 18.0;
        $x    = $this->marginL;
        $top  = $this->y;
        $bot  = $top - $rowH;

        $this->currentStream .= sprintf("0.92 0.94 0.97 rg %.2f %.2f %.2f %.2f re f 0 0 0 rg\n", $x, $bot, array_sum($widths), $rowH);
        $this->currentStream .= "0.4 w 0.35 0.35 0.35 RG\n";

        foreach ($headers as $i => $h) {
            $w = $widths[$i] ?? 80.0;
            $this->currentStream .= sprintf("%.2f %.2f %.2f %.2f re S\n", $x, $bot, $w, $rowH);
            $this->currentStream .= sprintf(
                "BT /F2 8 Tf %.2f %.2f Td (%s) Tj ET\n",
                $x + 4,
                $top - 12,
                $this->escapePdfText($this->truncate($h, (int) floor(($w - 6) / 4.4)))
            );
            $x += $w;
        }
        $this->y = $bot;
    }

    /**
     * @param list<string> $cells
     * @param list<float>  $widths
     * @param list<string> $headers
     * @param list<float>  $headerWidths
     */
    private function drawTableRow(array $cells, array $widths, array $headers, array $headerWidths): void
    {
        $wrapped  = [];
        $maxLines = 1;
        foreach ($cells as $i => $text) {
            $w          = $widths[$i] ?? 80.0;
            $maxChars   = max(8, (int) floor(($w - 8) / 4.2));
            $lines      = $this->wrapText($text, $maxChars, 5);
            $wrapped[$i] = $lines;
            $maxLines   = max($maxLines, count($lines));
        }

        $lineH = 10.5;
        $rowH  = ($maxLines * $lineH) + 7.0;

        if ($this->y - $rowH < $this->marginB) {
            $this->finishPage();
            $this->startPage();
            $this->drawTableHeader($headers, $headerWidths);
        }

        $top = $this->y;
        $bot = $top - $rowH;
        $x   = $this->marginL;

        $this->currentStream .= "0.35 w 0.55 0.55 0.55 RG 0 0 0 rg\n";
        foreach ($cells as $i => $text) {
            $w = $widths[$i] ?? 80.0;
            $this->currentStream .= sprintf("%.2f %.2f %.2f %.2f re S\n", $x, $bot, $w, $rowH);
            $ly = $top - 11.5;
            foreach ($wrapped[$i] as $line) {
                $this->currentStream .= sprintf(
                    "BT /F1 7.8 Tf %.2f %.2f Td (%s) Tj ET\n",
                    $x + 4,
                    $ly,
                    $this->escapePdfText($line)
                );
                $ly -= $lineH;
            }
            $x += $w;
        }

        $this->y = $bot;
    }

    private function drawTextCenter(string $text, float $size, bool $bold): void
    {
        $clean = $this->toAscii($text);
        $estW  = strlen($clean) * ($size * 0.48);
        $x     = max($this->marginL, ($this->pageW - $estW) / 2.0);
        $font  = $bold ? '/F2' : '/F1';
        $this->currentStream .= sprintf("BT %s %.1f Tf %.2f %.2f Td (%s) Tj ET\n", $font, $size, $x, $this->y, $this->escapePdfText($clean));
    }

    private function drawTextLeft(string $text, float $x, float $size, bool $bold): void
    {
        $font = $bold ? '/F2' : '/F1';
        $this->currentStream .= sprintf("BT %s %.1f Tf %.2f %.2f Td (%s) Tj ET\n", $font, $size, $x, $this->y, $this->escapePdfText($text));
    }

    private function drawHLine(float $x1, float $x2, float $y, float $width): void
    {
        $this->currentStream .= sprintf("%.2f w 0.1 0.1 0.1 RG %.2f %.2f m %.2f %.2f l S\n", $width, $x1, $y, $x2, $y);
    }

    /**
     * @return list<string>
     */
    private function wrapText(string $text, int $maxChars, int $maxLines): array
    {
        $clean = trim(preg_replace('/\s+/', ' ', $this->toAscii($text)) ?? '');
        if ($clean === '') {
            return ['-'];
        }
        $lines = explode("\n", wordwrap($clean, $maxChars, "\n", true));
        if (count($lines) > $maxLines) {
            $lines                 = array_slice($lines, 0, $maxLines);
            $lines[$maxLines - 1] = $this->truncate($lines[$maxLines - 1], max(4, $maxChars - 3)) . '...';
        }

        return $lines;
    }

    private function truncate(string $text, int $limit): string
    {
        $clean = $this->toAscii($text);

        return strlen($clean) > $limit ? substr($clean, 0, max(1, $limit - 2)) . '..' : $clean;
    }

    private function toAscii(string $text): string
    {
        $map = [
            '—' => '-', '–' => '-', '•' => '-', '·' => '-', '“' => '"', '”' => '"', '‘' => "'", '’' => "'",
            'é' => 'e', 'è' => 'e', 'à' => 'a', 'ü' => 'u',
        ];
        $str = strtr($text, $map);

        return preg_replace('/[^\x20-\x7E]/', ' ', $str) ?? '';
    }

    private function escapePdfText(string $text): string
    {
        $clean = $this->toAscii($text);

        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $clean);
    }

    private function output(): string
    {
        $objects = [];
        $addObj  = static function (string $body) use (&$objects): int {
            $objects[] = $body;

            return count($objects);
        };

        $catalogId = $addObj(''); // 1 placeholder
        $pagesId   = $addObj(''); // 2 placeholder
        $font1Id   = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>');
        $font2Id   = $addObj('<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>');

        $pageIds = [];
        foreach ($this->pages as $stream) {
            $contentId = $addObj("<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream");
            $pageIds[] = $addObj(sprintf(
                '<< /Type /Page /Parent %d 0 R /MediaBox [0 0 %.2f %.2f] /Resources << /Font << /F1 %d 0 R /F2 %d 0 R >> >> /Contents %d 0 R >>',
                $pagesId,
                $this->pageW,
                $this->pageH,
                $font1Id,
                $font2Id,
                $contentId
            ));
        }

        $kids                    = implode(' ', array_map(static fn (int $id): string => $id . ' 0 R', $pageIds));
        $objects[$pagesId - 1]   = sprintf('<< /Type /Pages /Kids [%s] /Count %d >>', $kids, count($pageIds));
        $objects[$catalogId - 1] = sprintf('<< /Type /Catalog /Pages %d 0 R >>', $pagesId);

        $pdf     = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $idx => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($idx + 1) . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= sprintf("trailer\n<< /Size %d /Root %d 0 R >>\nstartxref\n%d\n%%%%EOF", count($objects) + 1, $catalogId, $xrefPos);

        return $pdf;
    }
}
