<?php

namespace App\Support;

use RuntimeException;
use ZipArchive;

final class TableExport
{
    public static function download($format, string $name, array $headers, iterable $rows)
    {
        abort_unless(in_array($format, ['csv', 'xlsx'], true), 400);
        $headers = array_map(fn ($heading) => __($heading), $headers);
        $mime = $format === 'csv' ? 'text/csv; charset=UTF-8'
            : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';

        return response()->streamDownload(function () use ($format, $headers, $rows) {
            if ($format === 'csv') {
                $out = fopen('php://output', 'wb');
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, $headers, ',', '"', '', "\r\n");
                foreach ($rows as $row) {
                    // Keep spreadsheet formulas in user input inert while retaining numeric amounts.
                    $safe = array_map(fn ($v) => is_string($v) && preg_match('/^[\s\p{Z}\p{C}]*[=+@-]/u', $v)
                        ? "'".$v : $v, $row);
                    fputcsv($out, $safe, ',', '"', '', "\r\n");
                }
                fclose($out);
                return;
            }
            self::workbook($headers, $rows);
        }, $name.'-'.today()->toDateString().'.'.$format, [
            'Content-Type' => $mime, 'Cache-Control' => 'private, no-store',
        ]);
    }

    private static function workbook(array $headers, iterable $rows): void
    {
        $sheet = tmpfile();
        $file = tempnam(sys_get_temp_dir(), 'ef-');
        if (!$sheet || !$file) {
            throw new RuntimeException('Cannot create temporary export files.');
        }
        try {
            self::buildWorkbook($sheet, $file, $headers, $rows);
            readfile($file);
        } finally {
            fclose($sheet);
            unlink($file);
        }
    }

    private static function buildWorkbook($sheet, string $file, array $headers, iterable $rows): void
    {
        $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $package = 'http://schemas.openxmlformats.org/package/2006';
        $type = 'application/vnd.openxmlformats-officedocument.spreadsheetml';
        fwrite($sheet, '<worksheet xmlns="'.$main.'"><cols><col min="1" max="6" width="23" customWidth="1"/></cols><sheetData>');
        self::writeRow($sheet, $headers);
        foreach ($rows as $row) {
            self::writeRow($sheet, $row);
        }
        fwrite($sheet, '</sheetData></worksheet>');
        fflush($sheet);

        $zip = new ZipArchive();
        if ($zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Cannot open workbook.');
        }
        $zip->addFromString('[Content_Types].xml', <<<XML
            <Types xmlns="$package/content-types">
              <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
              <Override PartName="/xl/workbook.xml" ContentType="$type.sheet.main+xml"/>
              <Override PartName="/xl/worksheets/sheet1.xml" ContentType="$type.worksheet+xml"/>
            </Types>
            XML);
        $zip->addFromString('_rels/.rels', <<<XML
            <Relationships xmlns="$package/relationships">
              <Relationship Id="rId1" Type="$rel/officeDocument" Target="xl/workbook.xml"/>
            </Relationships>
            XML);
        $zip->addFromString('xl/workbook.xml', <<<XML
            <workbook xmlns="$main" xmlns:r="$rel">
              <sheets><sheet name="ExpenseFlow" sheetId="1" r:id="rId1"/></sheets>
            </workbook>
            XML);
        $zip->addFromString('xl/_rels/workbook.xml.rels', <<<XML
            <Relationships xmlns="$package/relationships">
              <Relationship Id="rId1" Type="$rel/worksheet" Target="worksheets/sheet1.xml"/>
            </Relationships>
            XML);
        $zip->addFile(stream_get_meta_data($sheet)['uri'], 'xl/worksheets/sheet1.xml');
        if (!$zip->close()) {
            throw new RuntimeException('Cannot save workbook.');
        }

    }

    private static function writeRow($sheet, array $values): void
    {
        fwrite($sheet, '<row>');
        foreach ($values as $value) {
            if (is_int($value) || is_float($value)) {
                fwrite($sheet, '<c><v>'.$value.'</v></c>');
            } else {
                $text = htmlspecialchars((string) $value, ENT_XML1 | ENT_SUBSTITUTE | ENT_DISALLOWED, 'UTF-8');
                fwrite($sheet, '<c t="inlineStr"><is><t xml:space="preserve">'.$text.'</t></is></c>');
            }
        }
        fwrite($sheet, '</row>');
    }
}
