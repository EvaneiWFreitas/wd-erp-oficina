<?php
namespace App\Core;

class License
{
    public const TYPES = [
        'trial' => 'Avaliação (30 dias)',
        '30' => 'Licença 30 dias',
        '90' => 'Licença 90 dias',
        '180' => 'Licença 180 dias',
        'anual' => 'Licença anual',
        'vitalicia' => 'Licença vitalícia',
    ];

    public const DAYS = [
        'trial' => 30,
        '30' => 30,
        '90' => 90,
        '180' => 180,
        'anual' => 365,
        'vitalicia' => null,
    ];

    public static function secret(): string
    {
        return (string)config('license.secret', '');
    }

    public static function installId(): string
    {
        $id = setting('install_id');
        if (!$id) {
            $id = self::generateInstallId();
            set_setting('install_id', $id);
        }
        return $id;
    }

    public static function generateInstallId(): string
    {
        $seed = php_uname('n') . '|' . ROOT_PATH . '|' . (string)config('db.name') . '|' . random_bytes(16);
        return 'WD-' . strtoupper(substr(hash('sha256', $seed), 0, 16));
    }

    public static function sign(string $payload): string
    {
        return hash_hmac('sha256', $payload, self::secret());
    }

    public static function canonical(string $type, string $install, string $starts, ?string $expires): string
    {
        return $type . '|' . $install . '|' . $starts . '|' . ($expires ?? 'lifetime');
    }

    /**
     * Gera uma chave de ativação assinada (HMAC-SHA256) para a instalação atual.
     */
    public static function generateKey(string $type, ?string $installId = null): string
    {
        if (!isset(self::TYPES[$type])) throw new \InvalidArgumentException('Tipo de licença inválido.');
        $installId = $installId ?: self::installId();
        $starts = date('Y-m-d H:i:s');
        $days = self::DAYS[$type];
        $expires = $days === null ? null : date('Y-m-d H:i:s', strtotime('+' . $days . ' days'));
        $payload = json_encode(['v' => 1, 'i' => $installId, 't' => $type, 's' => $starts, 'e' => $expires], JSON_UNESCAPED_SLASHES);
        $b64 = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');
        return 'WDK1.' . $b64 . '.' . self::sign($b64);
    }

    public static function parseKey(string $key): ?array
    {
        $key = trim($key);
        $parts = explode('.', $key);
        if (count($parts) !== 3 || $parts[0] !== 'WDK1') return null;
        [$prefix, $b64, $sig] = $parts;
        if (!hash_equals(self::sign($b64), $sig)) return null;
        $json = base64_decode(strtr($b64, '-_', '+/'), true);
        if ($json === false) return null;
        $payload = json_decode($json, true);
        if (!is_array($payload) || !isset($payload['i'], $payload['t'], $payload['s'])) return null;
        if (!isset(self::TYPES[$payload['t']])) return null;
        return $payload;
    }

    public static function activate(string $key, ?int $userId = null): array
    {
        $payload = self::parseKey($key);
        if (!$payload) return ['ok' => false, 'message' => 'Chave de ativação inválida ou assinatura incorreta.'];
        if (!hash_equals(self::installId(), (string)$payload['i'])) {
            return ['ok' => false, 'message' => 'Esta chave pertence a outra instalação. Código atual: ' . self::installId()];
        }
        $type = $payload['t'];
        $starts = $payload['s'];
        $expires = $payload['e'] ?? null;
        if ($expires !== null && strtotime($expires) !== false && strtotime($expires) < time()) {
            return ['ok' => false, 'message' => 'Esta chave já está expirada (' . datetimebr($expires) . ').'];
        }
        $signature = self::sign(self::canonical($type, self::installId(), $starts, $expires));
        Database::transaction(function () use ($type, $key, $starts, $expires, $signature, $userId) {
            Database::run("UPDATE licenses SET status = 'substituida' WHERE status = 'ativa'");
            $id = Database::insert('licenses', [
                'license_type' => $type,
                'install_id' => self::installId(),
                'key_hash' => hash('sha256', $key),
                'starts_at' => $starts,
                'expires_at' => $expires,
                'signature' => $signature,
                'status' => 'ativa',
                'activated_by' => $userId,
            ]);
            Database::insert('license_history', [
                'license_id' => $id,
                'action' => 'ativacao',
                'details' => 'Licença ' . self::TYPES[$type] . ' ativada até ' . ($expires ? datetimebr($expires) : 'vitalícia') . '.',
                'user_id' => $userId,
            ]);
        });
        Audit::log('licenca_ativada', 'license', null, 'Tipo: ' . $type . ' / expira: ' . ($expires ?: 'vitalícia'));
        return ['ok' => true, 'message' => 'Licença ativada com sucesso!', 'expires' => $expires];
    }

    public static function extend(int $days, ?int $userId = null): void
    {
        if ($days <= 0) throw new \InvalidArgumentException('Período inválido.');
        $current = Database::first("SELECT * FROM licenses WHERE status = 'ativa' ORDER BY id DESC LIMIT 1");
        if (!$current) throw new \RuntimeException('Não existe licença ativa para prorrogar.');
        $base = $current['expires_at'] ? max(time(), strtotime($current['expires_at'])) : time();
        $starts = date('Y-m-d H:i:s');
        $expires = date('Y-m-d H:i:s', $base + $days * 86400);
        $type = $current['license_type'];
        $signature = self::sign(self::canonical($type, self::installId(), $starts, $expires));
        Database::transaction(function () use ($current, $type, $starts, $expires, $signature, $days, $userId) {
            Database::update('licenses', ['status' => 'substituida'], 'id = ?', [(int)$current['id']]);
            $id = Database::insert('licenses', [
                'license_type' => $type,
                'install_id' => self::installId(),
                'key_hash' => hash('sha256', 'EXTEND-' . $current['id'] . '-' . $starts),
                'starts_at' => $starts,
                'expires_at' => $expires,
                'signature' => $signature,
                'status' => 'ativa',
                'activated_by' => $userId,
            ]);
            Database::insert('license_history', [
                'license_id' => $id,
                'action' => 'prorrogacao',
                'details' => 'Licença prorrogada manualmente por ' . $days . ' dia(s). Novo vencimento: ' . $expires . '.',
                'user_id' => $userId,
            ]);
        });
    }

    public static function status(): array
    {
        $invalid = ['valid' => false, 'type' => null, 'expires_at' => null, 'starts_at' => null, 'remaining_days' => 0, 'reason' => '', 'license' => null];
        if (self::secret() === '' || self::secret() === 'TROQUE-ESTE-SEGREDO') {
            $invalid['reason'] = 'Segredo de licenciamento não configurado.';
            return $invalid;
        }
        try {
            $lic = Database::first("SELECT * FROM licenses WHERE status = 'ativa' ORDER BY id DESC LIMIT 1");
        } catch (\Throwable $e) {
            $invalid['reason'] = 'Licença não encontrada.';
            return $invalid;
        }
        if (!$lic) {
            $invalid['reason'] = 'Nenhuma licença ativa. Ative uma chave para liberar o sistema.';
            return $invalid;
        }
        $expected = self::sign(self::canonical($lic['license_type'], $lic['install_id'], $lic['starts_at'], $lic['expires_at']));
        if (!hash_equals($expected, $lic['signature']) || !hash_equals(self::installId(), $lic['install_id'])) {
            $invalid['reason'] = 'Assinatura da licença inválida. Os dados de licenciamento foram alterados.';
            return $invalid;
        }
        $expires = $lic['expires_at'];
        $remaining = 0;
        if ($expires !== null) {
            $diff = strtotime($expires) - time();
            if ($diff <= 0) {
                try {
                    Database::update('licenses', ['status' => 'expirada'], 'id = ?', [$lic['id']]);
                    Database::insert('license_history', [
                        'license_id' => $lic['id'],
                        'action' => 'expiracao',
                        'details' => 'Licença expirada automaticamente em ' . now_db() . '.',
                    ]);
                } catch (\Throwable $e) {
                }
                $invalid['reason'] = 'Licença vencida em ' . datetimebr($expires) . '.';
                $invalid['type'] = $lic['license_type'];
                $invalid['expires_at'] = $expires;
                $invalid['starts_at'] = $lic['starts_at'];
                $invalid['license'] = $lic;
                return $invalid;
            }
            $remaining = (int)ceil($diff / 86400);
        }
        return [
            'valid' => true,
            'type' => $lic['license_type'],
            'expires_at' => $expires,
            'starts_at' => $lic['starts_at'],
            'remaining_days' => $remaining,
            'reason' => '',
            'license' => $lic,
        ];
    }

    public static function isExpiringSoon(int $days = 15): bool
    {
        $st = self::status();
        return $st['valid'] && $st['expires_at'] !== null && $st['remaining_days'] <= $days;
    }

    public static function typeLabel(?string $type): string
    {
        return self::TYPES[$type ?? ''] ?? '—';
    }
}
