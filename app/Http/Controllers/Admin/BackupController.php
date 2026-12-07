<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class BackupController extends Controller
{
    public function index(): View
    {
        $files = collect(Storage::disk('local')->files('backups'))
            ->map(fn ($path) => [
                'filename' => basename($path),
                'size' => Storage::disk('local')->size($path),
                'modified' => Storage::disk('local')->lastModified($path),
            ])
            ->sortByDesc('modified')
            ->values();

        return view('admin.backup.index', compact('files'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'type' => ['required', 'in:database,full'],
        ]);

        $filename = $this->createBackup($request->input('type'));

        Activity::log('backup.create', 'Backup', null, ['file' => $filename, 'type' => $request->input('type')]);

        return back()->with('success', 'Backup berhasil dibuat: '.$filename);
    }

    public function destroy(string $filename): RedirectResponse
    {
        abort_unless(preg_match('/^[A-Za-z0-9_\-.]+$/', $filename), 404);

        $path = 'backups/'.$filename;

        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
            Activity::log('backup.destroy', 'Backup', null, ['file' => $filename]);
        }

        return back()->with('success', 'File backup "'.$filename.'" dihapus.');
    }

    private function createBackup(string $type): string
    {
        Storage::disk('local')->makeDirectory('backups');

        $timestamp = now()->format('Ymd_His');
        $host = parse_url(config('database.connections.mysql.host') ?? 'localhost', PHP_URL_HOST) ?: 'db';
        $dbName = config('database.connections.mysql.database') ?? 'tendaku';
        $dumpFile = "backups/{$host}_{$dbName}_{$timestamp}.sql";

        $this->dumpDatabase($dumpFile);

        if ($type !== 'full') {
            return basename($dumpFile);
        }

        $zipFile = "backups/{$host}_{$dbName}_{$timestamp}.zip";
        $zip = new ZipArchive;
        $zip->open(Storage::disk('local')->path($zipFile), ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFile(Storage::disk('local')->path($dumpFile), basename($dumpFile));

        foreach (['app', 'public/uploads'] as $dir) {
            $abs = base_path($dir);
            if (is_dir($abs)) {
                $this->addDirectoryToZip($zip, $abs, $dir);
            }
        }

        $zip->close();
        Storage::disk('local')->delete($dumpFile);

        return basename($zipFile);
    }

    private function addDirectoryToZip(ZipArchive $zip, string $base, string $prefix, int $depth = 0): void
    {
        if ($depth > 8) {
            return;
        }

        foreach (scandir($base) ?: [] as $entry) {
            if (in_array($entry, ['.', '..', 'node_modules', 'vendor'], true)) {
                continue;
            }

            $path = $base.DIRECTORY_SEPARATOR.$entry;

            if (is_dir($path)) {
                $this->addDirectoryToZip($zip, $path, $prefix.'/'.$entry, $depth + 1);
            } else {
                $zip->addFile($path, $prefix.'/'.$entry);
            }
        }
    }

    private function dumpDatabase(string $destination): void
    {
        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $port = $config['port'] ?? 3306;

        $parts = [
            'mysqldump',
            '--host='.escapeshellarg((string) ($config['host'] ?? '127.0.0.1')),
            '--port='.escapeshellarg((string) $port),
            '--user='.escapeshellarg((string) ($config['username'] ?? 'root')),
            '--single-transaction',
            '--routines',
            '--triggers',
            escapeshellarg((string) ($config['database'] ?? 'tendaku')),
        ];

        $password = (string) ($config['password'] ?? '');
        if ($password !== '') {
            array_splice($parts, 1, 0, ['--password='.escapeshellarg($password)]);
        }

        $command = implode(' ', $parts).' 2>&1';

        $output = [];
        $exitCode = 0;
        exec($command, $output, $exitCode);

        if ($exitCode !== 0) {
            throw new \RuntimeException('mysqldump gagal: '.implode("\n", $output));
        }

        Storage::disk('local')->put($destination, implode("\n", $output));
    }
}
