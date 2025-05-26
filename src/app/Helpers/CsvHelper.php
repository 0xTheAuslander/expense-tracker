<?php
declare(strict_types=1);

namespace App\Helpers;

class CsvHelper
{
    /**
     * Parse a CSV file into an array of associative rows with normalized keys.
     *
     * @param string $path
     * @return array<int, array{date:string,checkNumber:string,description:string,amount:float}>
     * @throws \RuntimeException if the file cannot be read or the header is invalid
     */
    public static function parse(string $path): array
    {
        if (!is_readable($path)) {
            throw new \RuntimeException("Cannot read CSV at: $path");
        }

        $rows = [];
        if (($fh = fopen($path, 'r')) === false) {
            throw new \RuntimeException("Failed to open CSV at: $path");
        }

        // 1) Read the header row
        $rawHeader = fgetcsv($fh);
        if (!is_array($rawHeader)) {
            fclose($fh);
            throw new \RuntimeException("Invalid or missing header in CSV at: $path");
        }

        // 2) Normalize header into the exact keys we expect
        $header = array_map(function(string $h) {
            return match (trim($h)) {
                'Date'        => 'date',
                'Check #'     => 'checkNumber',
                'Description' => 'description',
                'Amount'      => 'amount',
                default       => strtolower(preg_replace('/[^a-z0-9]+/', '', $h)),
            };
        }, $rawHeader);

        // 3) Read and process each data row
        while (($rawRow = fgetcsv($fh)) !== false) {
            // Skip any rows that don’t have the same column count as the header
            if (count($rawRow) !== count($header)) {
                continue;
            }

            // Combine header+row into an associative array
            $assoc = array_combine($header, $rawRow);
            if ($assoc === false) {
                // Shouldn’t happen thanks to the count check, but guard anyway
                continue;
            }

            // 4) Clean & cast the 'amount' field
            //    strip dollar signs, commas, then cast to float
            $assoc['amount'] = (float) str_replace(['$', ','], '', $assoc['amount']);

            $rows[] = $assoc;
        }

        fclose($fh);
        return $rows;
    }
}
