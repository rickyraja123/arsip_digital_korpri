<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Services\DatabaseBackupService;
use App\Services\DatabaseRestoreService;

class BackupController extends Controller
{
    /**
     * Backup Database
     */
    public function backup(DatabaseBackupService $backupService)
    {
        try {

            $fullPath = $backupService->backup();

            Activity::catat(
                'backup',
                'Melakukan backup database sistem'
            );

            return response()
                ->download($fullPath)
                ->deleteFileAfterSend(false);

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Backup database gagal : ' . $e->getMessage()
            );
        }
    }

    /**
     * Form Recovery
     */
    public function showRecoveryForm()
    {
        return view('backup.recovery');
    }

    /**
     * Restore Database
     */
    public function restore(
        Request $request,
        DatabaseRestoreService $restoreService
    )
    {
        $request->validate([
            'sql_file' => 'required|file'
        ]);

        $file = $request->file('sql_file');

        $path = $file->getRealPath();

        if (!$path) {
            return back()->with(
                'error',
                'File backup tidak valid.'
            );
        }

        try {

            $restoreService->restore($path);

            Activity::catat(
                'recovery',
                'Melakukan recovery database sistem'
            );

            return redirect()
                ->route('dashboard')
                ->with(
                    'success',
                    'Database berhasil direcovery.'
                );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                'Recovery database gagal : ' . $e->getMessage()
            );
        }
    }
}