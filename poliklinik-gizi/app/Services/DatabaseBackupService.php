<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class DatabaseBackupService
{
    public function backup()
    {
        // Folder penyimpanan backup
        $backupFolder = storage_path('app/backups');

        if (!file_exists($backupFolder)) {
            mkdir($backupFolder, 0777, true);
        }

        // Nama file backup
        $filename = 'backup_' . date('Ymd_His') . '.sql';
        $fullPath = $backupFolder . DIRECTORY_SEPARATOR . $filename;

        // Ambil seluruh tabel
        $tables = DB::select('SHOW TABLES');

        // Header SQL
        $sql = "";
        $sql .= "-- ==========================================\n";
        $sql .= "-- Backup Database Puskesmas\n";
        $sql .= "-- Tanggal : " . date('Y-m-d H:i:s') . "\n";
        $sql .= "-- ==========================================\n\n";

        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        // Proses setiap tabel
        foreach ($tables as $table) {

            // Nama tabel
            $tableName = array_values((array) $table)[0];

            // Ambil struktur tabel
            $createTable = DB::select("SHOW CREATE TABLE `$tableName`");
            $createStatement = array_values((array) $createTable[0])[1];

            // Header tabel
            $sql .= "-- -------------------------------------------\n";
            $sql .= "-- Table : {$tableName}\n";
            $sql .= "-- -------------------------------------------\n\n";

            // Drop table
            $sql .= "DROP TABLE IF EXISTS `$tableName`;\n";

            // Create table
            $sql .= $createStatement . ";\n\n";

            // Ambil seluruh data
            $rows = DB::table($tableName)->get();

            foreach ($rows as $row) {

                $row = (array) $row;

                // Nama kolom
                $columns = array_map(function ($column) {
                    return "`{$column}`";
                }, array_keys($row));

                // Nilai kolom
                $values = array_map(function ($value) {

                    if (is_null($value)) {
                        return "NULL";
                    }

                    return DB::getPdo()->quote($value);

                }, array_values($row));

                // INSERT INTO
                $sql .= "INSERT INTO `{$tableName}` (";
                $sql .= implode(", ", $columns);
                $sql .= ") VALUES (";
                $sql .= implode(", ", $values);
                $sql .= ");\n";
            }

            $sql .= "\n\n";
        }

        // Aktifkan kembali foreign key
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        // Simpan file
        file_put_contents($fullPath, $sql);

        return $fullPath;
    }
}