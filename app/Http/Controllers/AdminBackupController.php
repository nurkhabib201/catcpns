<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminBackupController extends Controller
{
    private function backupDir(): string
    {
        $dir = storage_path('app/backups');
        if (! File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        return $dir;
    }

    public function index(): View
    {
        $dir = $this->backupDir();
        $files = collect(File::files($dir))
            ->filter(fn ($file) => strtolower($file->getExtension()) === 'sql')
            ->map(function ($file) {
                $size = $file->getSize();

                return [
                    'name' => $file->getFilename(),
                    'size' => $size,
                    'size_human' => $size >= 1048576
                        ? number_format($size / 1048576, 2).' MB'
                        : number_format($size / 1024, 1).' KB',
                    'modified_at' => date('d M Y H:i:s', $file->getMTime()),
                    'timestamp' => $file->getMTime(),
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        return view('admin.backups', compact('files'));
    }

    public function store(): RedirectResponse
    {
        $dir = $this->backupDir();
        $filename = 'backup_'.config('database.connections.mysql.database', 'simulasicpns').'_'.now()->format('Y-m-d_His').'.sql';
        $path = $dir.DIRECTORY_SEPARATOR.$filename;

        $db = config('database.connections.mysql');
        $mysqldump = file_exists('D:\\xampp\\mysql\\bin\\mysqldump.exe')
            ? 'D:\\xampp\\mysql\\bin\\mysqldump.exe'
            : 'mysqldump';

        $args = [
            $mysqldump,
            '--host='.($db['host'] ?? '127.0.0.1'),
            '--port='.($db['port'] ?? '3306'),
            '--user='.($db['username'] ?? 'root'),
        ];
        if (! empty($db['password'])) {
            $args[] = '--password='.$db['password'];
        }
        $args[] = '--single-transaction';
        $args[] = '--routines';
        $args[] = $db['database'];

        // Dump PHP dipakai agar secret integrasi (terenkripsi sekalipun)
        // tidak ikut masuk file backup. Setelah restore, Admin memasang
        // ulang secret di Pengaturan Integrasi.
        File::put($path, $this->generatePhpSqlDump());

        return back()->with('success', "Backup database berhasil dibuat: {$filename}");
    }

    public function download(string $filename): BinaryFileResponse
    {
        $path = $this->resolveSafePath($filename);
        abort_unless(File::exists($path), 404);

        return response()->download($path);
    }

    public function restore(string $filename): RedirectResponse
    {
        $path = $this->resolveSafePath($filename);
        abort_unless(File::exists($path), 404);

        $this->executeSqlRestore($path);

        return back()->with('success', "Database berhasil di-restore dari file: {$filename}");
    }

    public function uploadRestore(Request $request): RedirectResponse
    {
        $request->validate([
            'sql_file' => ['required', 'file', 'max:51200'],
        ]);

        $file = $request->file('sql_file');
        if (strtolower($file->getClientOriginalExtension()) !== 'sql') {
            return back()->with('error', 'File harus berformat .sql');
        }

        // Anti-Ransomware & Malware Upload Guard
        $head = file_get_contents($file->getRealPath(), false, null, 0, 2048) ?: '';
        if (str_contains($head, '<?php') || str_starts_with($head, 'MZ') || str_contains($head, "\x00")) {
            \App\Models\SecurityLog::create([
                'ip_address' => \App\Support\SecurityMonitor::maskIp($request->ip()),
                'ip_hash' => \App\Support\SecurityMonitor::ipHash($request->ip()),
                'severity' => 'critical',
                'threat_type' => 'ransomware_upload',
                'method' => $request->method(),
                'path' => '/'.$request->path(),
                'details' => 'Upaya unggah file mencurigakan (binary/executable/PHP) berkedok .sql ditolak.',
                'action_taken' => 'blocked',
            ]);

            return back()->with('error', 'File ditolak oleh Anti-Ransomware Guard: bukan file SQL teks yang valid.');
        }

        $filename = 'upload_'.now()->format('Y-m-d_His').'_'.preg_replace('/[^A-Za-z0-9_\-.]/', '_', $file->getClientOriginalName());
        $dest = $this->backupDir().DIRECTORY_SEPARATOR.$filename;
        $file->move($this->backupDir(), $filename);

        $this->executeSqlRestore($dest);

        return back()->with('success', "File {$filename} berhasil diunggah dan di-restore ke database.");
    }

    public function destroy(string $filename): RedirectResponse
    {
        $path = $this->resolveSafePath($filename);
        if (File::exists($path)) {
            File::delete($path);
        }

        return back()->with('success', "File backup {$filename} berhasil dihapus.");
    }

    private function resolveSafePath(string $filename): string
    {
        $safe = basename($filename);
        abort_unless(str_ends_with(strtolower($safe), '.sql'), 400);

        return $this->backupDir().DIRECTORY_SEPARATOR.$safe;
    }

    private function executeSqlRestore(string $path): void
    {
        $db = config('database.connections.mysql');
        $mysqlBin = file_exists('D:\\xampp\\mysql\\bin\\mysql.exe')
            ? 'D:\\xampp\\mysql\\bin\\mysql.exe'
            : 'mysql';

        $args = [
            $mysqlBin,
            '--host='.($db['host'] ?? '127.0.0.1'),
            '--port='.($db['port'] ?? '3306'),
            '--user='.($db['username'] ?? 'root'),
        ];
        if (! empty($db['password'])) {
            $args[] = '--password='.$db['password'];
        }
        $args[] = $db['database'];

        $result = Process::input(File::get($path))->run($args);

        if (! $result->successful()) {
            DB::unprepared(File::get($path));
        }
    }

    private function generatePhpSqlDump(): string
    {
        $pdo = DB::connection()->getPdo();
        $tables = DB::select('SHOW TABLES');
        $sql = "-- CATCPNS SQL Backup\n-- Generated: ".now()->toDateTimeString()."\n\nSET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $tableObj) {
            $table = array_values((array) $tableObj)[0];
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $createSql = ((array) $create[0])['Create Table'] ?? '';
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n{$createSql};\n\n";

            $rows = DB::table($table)->get();
            if ($table === 'settings') {
                $rows = $rows->reject(fn ($row) => in_array($row->key, \App\Support\AppSettings::SECRET_KEYS, true))->values();
            }
            foreach ($rows->chunk(200) as $chunk) {
                $valuesList = [];
                foreach ($chunk as $row) {
                    $vals = array_map(function ($v) use ($pdo) {
                        return $v === null ? 'NULL' : $pdo->quote((string) $v);
                    }, (array) $row);
                    $valuesList[] = '('.implode(',', $vals).')';
                }
                if ($valuesList) {
                    $cols = array_keys((array) $chunk->first());
                    $colList = '`'.implode('`,`', $cols).'`';
                    $sql .= "INSERT INTO `{$table}` ({$colList}) VALUES ".implode(",\n", $valuesList).";\n";
                }
            }
            $sql .= "\n";
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }
}
