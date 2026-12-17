<?php

namespace App\Services;

class Csv
{
    public static function download(string $name, array $header, iterable $rows, callable $fields)
    {
        return response()->streamDownload(function () use ($header, $rows, $fields) {
            $file = fopen('php://output', 'wb');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $header, ';', '"', '', "\r\n");
            foreach ($rows as $row) {
                $values = array_map(fn ($cell) => preg_match('/^\s*[=+@-]/u', (string) $cell) ? "'".$cell : $cell, $fields($row));
                fputcsv($file, $values, ';', '"', '', "\r\n");
            }
            fclose($file);
        }, $name, ['Content-Type' => 'text/csv; charset=utf-8']);
    }
}
