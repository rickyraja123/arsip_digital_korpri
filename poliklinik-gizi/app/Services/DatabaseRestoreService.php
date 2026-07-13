<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DatabaseRestoreService
{
    public function restore($sqlFile)
    {
        // Pastikan file ada
        if (!file_exists($sqlFile)) {
            throw new \Exception('File backup tidak ditemukan.');
        }

        // Ambil isi file SQL
        $sql = file_get_contents($sqlFile);

        if ($sql === false) {
            throw new \Exception('Gagal membaca file backup.');
        }

        // Pisahkan berdasarkan baris
        $lines = explode("\n", $sql);

        $cleanSql = "";

        foreach ($lines as $line) {

            // Hilangkan komentar
            if (str_starts_with(trim($line), '--')) {
                continue;
            }

            // Hilangkan baris kosong
            if (trim($line) == "") {
                continue;
            }

            $cleanSql .= $line . "\n";
        }

        // Pecah berdasarkan tanda titik koma
        $queries = preg_split('/;\s*\n/', $cleanSql);

        // Hapus query kosong
        $queries = array_filter($queries, function ($query) {
            return trim($query) != "";
        });

       try {

            foreach ($queries as $query) {

                $query = trim($query);

                if ($query == '') {
                    continue;
                }

                DB::unprepared($query . ';');
            }

            return true;

        } catch (\Exception $e) {

            throw new \Exception(
                'Restore database gagal: ' . $e->getMessage()
            );

        }
    }
}