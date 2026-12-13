<?php
namespace App\Services;

use App\Core\Database;

class BackupService
{
    public static function binary(string $name): ?string
    {
        $candidates = [];
        $phpDir = dirname(PHP_BINARY);
        $candidates[] = $phpDir . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'mysql' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . $name . '.exe';
        $candidates[] = 'C:' . DIRECTORY_SEPARATOR . 'xampp' . DIRECTORY_SEPARATOR . 'mysql' . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . $name . '.exe';
        $candidates[] = '/usr/bin/' . $name;
        $candidates[] = '/usr/local/bin/' . $name;
        foreach ($candidates as $c) {
            if (is_file($c)) return realpath($c);
        }
        $found = @shell_exec(PHP_OS_FAMILY === 'Windows' ? 'where ' . $name : 'command -v ' . $name);
        if (is_string($found) && trim($found) !== '') {
            $first = trim(strtok($found, "\r\n"));
            if (is_file($first)) return $first;
        }
        return null;
    }

    public static function directory(): string
    {
        $dir = ROOT_PATH . '/storage/backups';
        if (!is_dir($dir)) mkdir($dir, 0775, true);
        return $dir;
    }

    public static function create(?int $userId = null, string $prefix = 'backup'): string
    {
        $bin = self::binary('mysqldump');
        if (!$bin) throw new \RuntimeException('mysqldump não encontrado. Verifique a instalação do MySQL/MariaDB.');
        $c = config('db');
        $filename = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.sql';
        $file = self::directory() . DIRECTORY_SEPARATOR . $filename;
        $cmd = [
            $bin,
            '--host=' . $c['host'],
            '--port=' . $c['port'],
            '--user=' . $c['user'],
            '--password=' . $c['pass'],
            '--single-transaction',
            '--routines',
            '--result-file=' . $file,
            $c['name'],
        ];
        $descriptors = [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $process = proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) throw new \RuntimeException('Não foi possível executar o mysqldump.');
        fclose($pipes[0]);
        stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $code = proc_close($process);
        if ($code !== 0 || !is_file($file) || filesize($file) === 0) {
            @unlink($file);
            throw new \RuntimeException('Falha ao gerar backup: ' . trim($error));
        }
        Database::insert('backups', [
            'filename' => $filename,
            'size_bytes' => filesize($file),
            'user_id' => $userId,
        ]);
        self::prune((int)setting('backup_retention', 30));
        \App\Core\Audit::log('backup_criado', 'backup', null, $filename);
        return $filename;
    }

    public static function restore(string $filename, ?int $userId = null): void
    {
        $path = self::safePath($filename);
        if (!is_file($path)) throw new \RuntimeException('Arquivo de backup não encontrado.');
        $bin = self::binary('mysql');
        if (!$bin) throw new \RuntimeException('Cliente mysql não encontrado.');
        $c = config('db');
        $cmd = [
            $bin,
            '--host=' . $c['host'],
            '--port=' . $c['port'],
            '--user=' . $c['user'],
            '--password=' . $c['pass'],
            $c['name'],
        ];
        $descriptors = [0 => ['file', $path, 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']];
        $process = proc_open($cmd, $descriptors, $pipes);
        if (!is_resource($process)) throw new \RuntimeException('Não foi possível executar a restauração.');
        stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        $code = proc_close($process);
        if ($code !== 0) throw new \RuntimeException('Falha na restauração: ' . trim($error));
        \App\Core\Audit::log('backup_restaurado', 'backup', null, $filename);
    }

    public static function safePath(string $filename): string
    {
        $filename = basename($filename);
        return self::directory() . DIRECTORY_SEPARATOR . $filename;
    }

    public static function delete(string $filename): void
    {
        $path = self::safePath($filename);
        if (is_file($path)) @unlink($path);
        Database::run('DELETE FROM backups WHERE filename = ?', [basename($filename)]);
        \App\Core\Audit::log('backup_excluido', 'backup', null, $filename);
    }

    public static function prune(int $keep): void
    {
        if ($keep <= 0) return;
        $rows = Database::all('SELECT * FROM backups ORDER BY id DESC');
        $old = array_slice($rows, $keep);
        foreach ($old as $row) {
            $path = self::safePath($row['filename']);
            if (is_file($path)) @unlink($path);
            Database::run('DELETE FROM backups WHERE id = ?', [(int)$row['id']]);
        }
    }

    public static function maybeAuto(?int $userId = null): void
    {
        if (setting('backup_auto', '0') !== '1') return;
        $last = Database::value('SELECT MAX(created_at) FROM backups');
        if ($last && strtotime($last) > strtotime('-1 day')) return;
        try {
            self::create($userId, 'auto');
        } catch (\Throwable $e) {
            error_log('[WD ERP] Backup automático falhou: ' . $e->getMessage());
        }
    }
}
