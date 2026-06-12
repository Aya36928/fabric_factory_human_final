<?php

class ReportPdfExporter
{
    public static function stream(array $reportData): void
    {
        $html = self::buildHtml($reportData);

        if (self::tryDompdf($html, $reportData['definition']['title'])) {
            return;
        }

        $pdf = self::buildSimplePdf($reportData);
        $filename = self::slugify($reportData['definition']['title']) . '.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($pdf));
        echo $pdf;
    }

    public static function buildHtml(array $reportData): string
    {
        $title = htmlspecialchars($reportData['definition']['title'], ENT_QUOTES, 'UTF-8');
        $generatedAt = date('Y-m-d H:i');
        $summaryHtml = '';

        foreach ($reportData['summary'] as $item) {
            $summaryHtml .= '<div class="summary-card"><strong>' . htmlspecialchars((string) $item['label'], ENT_QUOTES, 'UTF-8') . ':</strong> '
                . htmlspecialchars((string) $item['value'], ENT_QUOTES, 'UTF-8') . '</div>';
        }

        $headerCells = '';
        foreach ($reportData['columns'] as $column) {
            $headerCells .= '<th>' . htmlspecialchars($column['label'], ENT_QUOTES, 'UTF-8') . '</th>';
        }

        $rowsHtml = '';
        foreach ($reportData['rows'] as $row) {
            $rowsHtml .= '<tr>';
            foreach ($reportData['columns'] as $column) {
                $value = $row[$column['key']] ?? '';
                $rowsHtml .= '<td>' . htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') . '</td>';
            }
            $rowsHtml .= '</tr>';
        }

        if ($rowsHtml === '') {
            $rowsHtml = '<tr><td colspan="' . max(1, count($reportData['columns'])) . '">No data available for the selected filters.</td></tr>';
        }

        return '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
body{font-family:DejaVu Sans,Arial,sans-serif;color:#1f2937;font-size:12px;margin:24px}
h1{font-size:24px;margin:0 0 8px}
.meta{color:#6b7280;margin-bottom:18px}
.summary{display:block;margin-bottom:18px}
.summary-card{display:inline-block;background:#f3f4f6;border:1px solid #d1d5db;border-radius:6px;padding:8px 12px;margin:0 8px 8px 0}
table{width:100%;border-collapse:collapse}
th,td{border:1px solid #d1d5db;padding:8px;text-align:left}
th{background:#111827;color:#fff}
tr:nth-child(even) td{background:#f9fafb}
</style></head><body><h1>' . $title . '</h1><div class="meta">Generated at ' . htmlspecialchars($generatedAt, ENT_QUOTES, 'UTF-8')
            . '</div><div class="summary">' . $summaryHtml . '</div><table><thead><tr>' . $headerCells
            . '</tr></thead><tbody>' . $rowsHtml . '</tbody></table></body></html>';
    }

    private static function tryDompdf(string $html, string $title): bool
    {
        foreach ([__DIR__ . '/../vendor/autoload.php', __DIR__ . '/../../vendor/autoload.php'] as $autoloadPath) {
            if (is_file($autoloadPath)) {
                require_once $autoloadPath;
                break;
            }
        }

        if (!class_exists('\Dompdf\Dompdf')) {
            return false;
        }

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream(self::slugify($title) . '.pdf', ['Attachment' => true]);
        return true;
    }

    private static function buildSimplePdf(array $reportData): string
    {
        $lines = [];
        $lines[] = $reportData['definition']['title'];
        $lines[] = 'Generated at ' . date('Y-m-d H:i');
        $lines[] = '';

        foreach ($reportData['summary'] as $item) {
            $lines[] = $item['label'] . ': ' . $item['value'];
        }

        $lines[] = '';
        $lines[] = implode(' | ', array_map(static fn(array $column): string => $column['label'], $reportData['columns']));
        $lines[] = str_repeat('-', 110);

        foreach ($reportData['rows'] as $row) {
            $cells = [];
            foreach ($reportData['columns'] as $column) {
                $cells[] = self::truncate(self::latinize((string) ($row[$column['key']] ?? '')), 28);
            }
            $lines[] = implode(' | ', $cells);
        }

        if (empty($reportData['rows'])) {
            $lines[] = 'No data available.';
        }

        return self::textToPdf($lines);
    }

    private static function textToPdf(array $lines): string
    {
        $objects = [];
        $offsets = [];
        $pdf = "%PDF-1.4\n";
        $streamLines = ["BT", "/F1 10 Tf", "40 800 Td", "14 TL"];

        foreach ($lines as $index => $line) {
            if ($index > 0) {
                $streamLines[] = 'T*';
            }
            $streamLines[] = '(' . self::escapePdfText($line) . ') Tj';
        }

        $streamLines[] = 'ET';
        $contentStream = implode("\n", $streamLines);
        $objects[] = '<< /Type /Catalog /Pages 2 0 R >>';
        $objects[] = '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objects[] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 842 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>';
        $objects[] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        $objects[] = "<< /Length " . strlen($contentStream) . " >>\nstream\n" . $contentStream . "\nendstream";

        foreach ($objects as $index => $object) {
            $objectNumber = $index + 1;
            $offsets[$objectNumber] = strlen($pdf);
            $pdf .= $objectNumber . " 0 obj\n" . $object . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";

        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n" . $xrefOffset . "\n%%EOF";
        return $pdf;
    }

    private static function latinize(string $text): string
    {
        $converted = @iconv('UTF-8', 'Windows-1252//TRANSLIT//IGNORE', $text);
        return $converted !== false ? $converted : preg_replace('/[^\x20-\x7E]/', '?', $text);
    }

    private static function escapePdfText(string $text): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], self::latinize($text));
    }

    private static function truncate(string $text, int $length): string
    {
        return strlen($text) > $length ? substr($text, 0, $length - 3) . '...' : $text;
    }

    private static function slugify(string $text): string
    {
        $text = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', self::latinize($text)));
        return trim($text, '-') ?: 'report';
    }
}
