<?php

namespace App\Support;

/**
 * Lightweight, zero-temp-file native XLSX (OOXML) generator.
 * Streams a standards-compliant .xlsx workbook directly in memory with bold headers and column widths.
 */
class SimpleXlsx
{
    /**
     * Build binary .xlsx bytes from a single worksheet.
     *
     * @param  list<string>  $headers
     * @param  list<list<string|int|float|null>>  $rows
     */
    public static function build(string $sheetTitle, array $headers, array $rows): string
    {
        $safeTitle = mb_substr(preg_replace('/[\[\]\:\*\?\/\\\\]/', ' ', $sheetTitle) ?: 'Sheet1', 0, 31);

        $allRows = array_merge([$headers], $rows);
        $colWidths = [];
        foreach ($allRows as $row) {
            foreach (array_values($row) as $cIdx => $cell) {
                $len = mb_strlen((string) ($cell ?? ''));
                $colWidths[$cIdx] = max($colWidths[$cIdx] ?? 10, min($len + 4, 52));
            }
        }

        $colsXml = '<cols>';
        foreach ($colWidths as $cIdx => $width) {
            $colNum = $cIdx + 1;
            $colsXml .= sprintf('<col min="%d" max="%d" width="%.1f" customWidth="1"/>', $colNum, $colNum, $width);
        }
        $colsXml .= '</cols>';

        $sheetDataXml = '<sheetData>';
        foreach ($allRows as $rIdx => $row) {
            $rowNum = $rIdx + 1;
            $styleAttr = $rIdx === 0 ? ' s="1"' : ' s="2"';
            $sheetDataXml .= '<row r="' . $rowNum . '">';
            foreach (array_values($row) as $cIdx => $cell) {
                $ref = self::colLetter($cIdx) . $rowNum;
                $val = self::xmlEscape((string) ($cell ?? ''));
                $sheetDataXml .= '<c r="' . $ref . '" t="inlineStr"' . $styleAttr . '><is><t xml:space="preserve">' . $val . '</t></is></c>';
            }
            $sheetDataXml .= '</row>';
        }
        $sheetDataXml .= '</sheetData>';

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
                . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
                . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
                . '</Types>',

            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
                . '</Relationships>',

            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
                . '<sheets><sheet name="' . self::xmlEscape($safeTitle) . '" sheetId="1" r:id="rId1"/></sheets>'
                . '</workbook>',

            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
                . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
                . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
                . '</Relationships>',

            'xl/styles.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<fonts count="2">'
                . '<font><sz val="10"/><name val="Calibri"/></font>'
                . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
                . '</fonts>'
                . '<fills count="3">'
                . '<fill><patternFill patternType="none"/></fill>'
                . '<fill><patternFill patternType="gray125"/></fill>'
                . '<fill><patternFill patternType="solid"><fgColor rgb="FF0B2D6B"/><bgColor indexed="64"/></patternFill></fill>'
                . '</fills>'
                . '<borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders>'
                . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
                . '<cellXfs count="3">'
                . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
                . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
                . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0" applyAlignment="1"><alignment vertical="top" wrapText="1"/></xf>'
                . '</cellXfs>'
                . '</styleSheet>',

            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
                . $colsXml
                . $sheetDataXml
                . '</worksheet>',
        ];

        return self::zipInMemory($files);
    }

    private static function colLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }

        return $letter;
    }

    private static function xmlEscape(string $value): string
    {
        // Strip invalid XML 1.0 control characters
        $clean = preg_replace('/[^\x09\x0A\x0D\x20-\x{D7FF}\x{E000}-\x{FFFD}]/u', '', $value) ?? '';

        return htmlspecialchars($clean, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /**
     * Assemble a standards-compliant ZIP archive entirely in memory.
     *
     * @param  array<string, string>  $files
     */
    private static function zipInMemory(array $files): string
    {
        $data = '';
        $centralDir = '';
        $offset = 0;
        $count = 0;

        foreach ($files as $name => $content) {
            $nameLen = strlen($name);
            $uncompressedLen = strlen($content);
            $crc = crc32($content);
            $compressed = gzdeflate($content, 6);
            $compressedLen = strlen($compressed);

            // Local file header
            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50,
                20,         // version needed
                0,          // general purpose bit flag
                8,          // compression method: deflate
                0,          // mod time
                0,          // mod date
                $crc,
                $compressedLen,
                $uncompressedLen,
                $nameLen,
                0           // extra field length
            );

            $data .= $localHeader . $name . $compressed;

            // Central directory header
            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50,
                20,         // version made by
                20,         // version needed
                0,          // general purpose bit flag
                8,          // deflate
                0,          // mod time
                0,          // mod date
                $crc,
                $compressedLen,
                $uncompressedLen,
                $nameLen,
                0,          // extra length
                0,          // comment length
                0,          // disk number
                0,          // internal file attrs
                0,          // external file attrs
                $offset
            ) . $name;

            $offset += strlen($localHeader) + $nameLen + $compressedLen;
            $count++;
        }

        // End of central directory record
        $eocd = pack(
            'VvvvvVVv',
            0x06054B50,
            0,
            0,
            $count,
            $count,
            strlen($centralDir),
            $offset,
            0
        );

        return $data . $centralDir . $eocd;
    }
}
