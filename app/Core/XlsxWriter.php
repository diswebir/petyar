<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Minimal XLSX (OOXML) writer using ZipArchive — no external dependencies.
 * All cells are written as inline strings (safe for Persian text), numbers
 * that look numeric are written as numbers. Formula injection is impossible
 * because text cells are never emitted as formulas.
 */
final class XlsxWriter
{
    /**
     * @param list<string> $headers
     * @param list<list<mixed>> $rows
     */
    public static function build(array $headers, array $rows, string $sheetTitle = 'گزارش'): string
    {
        if (!extension_loaded('zip')) {
            throw new RuntimeException('افزونه zip در دسترس نیست.');
        }
        $tmp = tempnam(sys_get_temp_dir(), 'petyar-xlsx-') . '.xlsx';
        $zip = new \ZipArchive();
        if ($zip->open($tmp, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('ایجاد فایل Excel ممکن نیست.');
        }
        $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>');
        $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $title = self::xml($sheetTitle);
        $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $title . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', self::sheetXml($headers, $rows));
        $zip->close();
        $data = file_get_contents($tmp);
        @unlink($tmp);
        return $data === false ? '' : $data;
    }

    /** @param list<string> $headers @param list<list<mixed>> $rows */
    private static function sheetXml(array $headers, array $rows): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        $xml .= self::rowXml(1, $headers);
        $r = 2;
        foreach ($rows as $row) {
            $xml .= self::rowXml($r++, array_values($row));
        }
        return $xml . '</sheetData></worksheet>';
    }

    /** @param list<mixed> $cells */
    private static function rowXml(int $rowNumber, array $cells): string
    {
        $xml = '<row r="' . $rowNumber . '">';
        $col = 0;
        foreach ($cells as $value) {
            $ref = self::columnName($col) . $rowNumber;
            $xml .= self::cellXml($ref, $value);
            $col++;
        }
        return $xml . '</row>';
    }

    private static function cellXml(string $ref, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '<c r="' . $ref . '"/>';
        }
        if (is_int($value) || is_float($value) || (is_string($value) && is_numeric($value) && preg_match('/^-?\d+(\.\d+)?$/', trim($value)) === 1 && strlen($value) <= 15)) {
            return '<c r="' . $ref . '"><v>' . self::xml((string)$value) . '</v></c>';
        }
        return '<c r="' . $ref . '" t="inlineStr"><is><t xml:space="preserve">' . self::xml((string)$value) . '</t></is></c>';
    }

    private static function columnName(int $index): string
    {
        $name = '';
        $n = $index;
        do {
            $name = chr(65 + ($n % 26)) . $name;
            $n = intdiv($n, 26) - 1;
        } while ($n >= 0);
        return $name;
    }

    private static function xml(string $value): string
    {
        return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
