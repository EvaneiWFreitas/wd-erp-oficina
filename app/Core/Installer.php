<?php
namespace App\Core;

use PDO;

class Installer
{
    public static function connect(array $db, bool $withDatabase = true): PDO
    {
        $dsn = "mysql:host={$db['host']};port={$db['port']}" . ($withDatabase ? ";dbname={$db['name']}" : '') . ';charset=utf8mb4';
        return new PDO($dsn, $db['user'], $db['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function runSchema(PDO $pdo, string $name): void
    {
        $sql = file_get_contents(ROOT_PATH . '/database/schema.sql');
        if ($sql === false) throw new \RuntimeException('Arquivo database/schema.sql não encontrado.');
        $sql = preg_replace('/^--.*$/m', '', $sql);
        $sql = str_replace('wd_erp_oficina', $name, $sql);
        foreach (preg_split('/;\s*\n/', $sql) as $statement) {
            $statement = trim($statement);
            if ($statement !== '' && $statement !== ';') {
                $pdo->exec($statement);
            }
        }
    }

    public static function writeConfig(array $db, string $secret): void
    {
        $cfg = [
            'app' => [
                'name' => 'W&D ERP Oficina Mecânica',
                'timezone' => 'America/Sao_Paulo',
                'debug' => false,
                'per_page' => 15,
            ],
            'db' => [
                'host' => $db['host'],
                'port' => (int)$db['port'],
                'name' => $db['name'],
                'user' => $db['user'],
                'pass' => $db['pass'],
            ],
            'license' => [
                'secret' => $secret,
                'trial_days' => 30,
            ],
            'uploads' => [
                'max_mb' => 8,
                'dir' => ROOT_PATH . '/uploads',
            ],
        ];
        $content = "<?php\n// Configuração gerada pelo instalador em " . date('d/m/Y H:i') . "\nreturn " . var_export($cfg, true) . ";\n";
        if (file_put_contents(ROOT_PATH . '/config/config.php', $content, LOCK_EX) === false) {
            throw new \RuntimeException('Não foi possível gravar config/config.php. Verifique permissões.');
        }
    }

    public static function install(array $db, array $admin, array $shop): array
    {
        $server = self::connect($db, false);
        $server->exec("CREATE DATABASE IF NOT EXISTS `" . str_replace('`', '', $db['name']) . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo = self::connect($db, true);
        self::runSchema($pdo, $db['name']);

        $secret = bin2hex(random_bytes(32));

        $installId = 'WD-' . strtoupper(substr(hash('sha256', php_uname('n') . '|' . ROOT_PATH . '|' . random_bytes(16)), 0, 16));
        $now = date('Y-m-d H:i:s');
        $trialDays = 30;
        $expires = date('Y-m-d H:i:s', strtotime('+' . $trialDays . ' days'));
        $signature = hash_hmac('sha256', 'trial|' . $installId . '|' . $now . '|' . $expires, $secret);

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role, active, created_at) VALUES (?,?,?,?,1,NOW())');
        $stmt->execute([$admin['name'], strtolower($admin['email']), password_hash($admin['password'], PASSWORD_DEFAULT), 'admin']);
        $adminId = (int)$pdo->lastInsertId();

        $settings = [
            'install_id' => $installId,
            'installed_at' => $now,
            'app_name' => $shop['name'] ?: 'W&D ERP Oficina Mecânica',
            'shop_name' => $shop['name'] ?: 'W&D Oficina Mecânica',
            'shop_cnpj' => '',
            'shop_phone' => '',
            'shop_whatsapp' => '',
            'shop_email' => '',
            'shop_address' => '',
            'shop_city' => '',
            'shop_state' => '',
            'shop_zip' => '',
            'shop_hours' => "Segunda a Sexta: 08:00 às 18:00\nSábado: 08:00 às 12:00",
            'shop_about' => 'Somos a W&D Oficina Mecânica: cuidamos de automóveis e motocicletas com equipe técnica qualificada, equipamentos modernos de diagnóstico e peças de procedência. Explicamos cada problema com clareza, aprovamos o orçamento junto com você e entregamos no prazo combinado.',
            'shop_mission' => 'Oferecer manutenção e reparos de automóveis e motocicletas com qualidade técnica, transparência e agilidade, garantindo a segurança e a tranquilidade de cada cliente.',
            'shop_values' => 'Transparência no orçamento, qualidade em cada serviço, segurança em primeiro lugar, respeito ao cliente e compromisso com o prazo.',
            'site_banner_title' => 'Seu carro ou moto em boas mãos',
            'site_banner_subtitle' => 'Manutenção de automóveis e motocicletas com diagnóstico preciso, peças de qualidade e atendimento transparente.',
            'site_hero_image' => '',
            'logo_path' => '',
            'print_footer' => 'Obrigado pela confiança! W&D Oficina Mecânica',
            'financial_default_due_days' => '30',
            'license_warning_days' => '15',
            'backup_auto' => '0',
            'backup_retention' => '30',
            'appointment_capacity' => '4',
            'appointment_slots' => json_encode(['08:00', '09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00']),
            'small_stock_alert' => '1',
            'facebook' => '',
            'instagram' => '',
            'site_gallery_enabled' => '1',
            'testimonials_enabled' => '1',
            'checklist_items' => json_encode([
                'Pintura', 'Lataria', 'Vidros', 'Retrovisores', 'Pneus', 'Rodas', 'Faróis',
                'Lanternas', 'Painel', 'Bancos', 'Acessórios', 'Ferramentas', 'Documentos',
            ]),
        ];
        $ins = $pdo->prepare('INSERT INTO settings (skey, svalue) VALUES (?,?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)');
        foreach ($settings as $k => $v) $ins->execute([$k, $v]);

        $insLic = $pdo->prepare('INSERT INTO licenses (license_type, install_id, key_hash, starts_at, expires_at, signature, status, activated_by) VALUES (?,?,?,?,?,?,?,?)');
        $insLic->execute(['trial', $installId, hash('sha256', 'TRIAL-' . $installId), $now, $expires, $signature, 'ativa', $adminId]);
        $licId = (int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO license_history (license_id, action, details, user_id) VALUES (?,?,?,?)')
            ->execute([$licId, 'instalacao', 'Período de avaliação de ' . $trialDays . ' dias iniciado.', $adminId]);

        $categories = [
            ['Serviços prestados', 'receita'],
            ['Vendas de peças', 'receita'],
            ['Outras receitas', 'receita'],
            ['Salários e comissões', 'despesa'],
            ['Fornecedores e peças', 'despesa'],
            ['Aluguel', 'despesa'],
            ['Água e energia', 'despesa'],
            ['Impostos e taxas', 'despesa'],
            ['Marketing', 'despesa'],
            ['Manutenção e equipamentos', 'despesa'],
            ['Despesas diversas', 'despesa'],
        ];
        $insCat = $pdo->prepare('INSERT INTO financial_categories (name, type) VALUES (?,?)');
        foreach ($categories as $c) $insCat->execute($c);

        $insCc = $pdo->prepare('INSERT INTO cost_centers (name) VALUES (?)');
        foreach (['Oficina', 'Administrativo', 'Comercial'] as $cc) $insCc->execute([$cc]);

        $services = [
            ['Troca de óleo', 'Manutenção preventiva', 'Troca de óleo e filtro', 120, 45],
            ['Troca de filtros', 'Manutenção preventiva', 'Filtro de ar, combustível e cabine', 90, 30],
            ['Revisão preventiva', 'Revisão', 'Revisão completa conforme manual', 320, 120],
            ['Revisão corretiva', 'Revisão', 'Correção de falhas identificadas', 350, 120],
            ['Manutenção de freios', 'Freios', 'Pastilhas, discos, lonas e fluidos', 280, 90],
            ['Suspensão', 'Suspensão', 'Amortecedores, molas e batentes', 400, 120],
            ['Direção', 'Direção', 'Alinhamento e reparos de direção', 250, 90],
            ['Embreagem', 'Transmissão', 'Troca e regulagem de embreagem', 650, 180],
            ['Câmbio', 'Transmissão', 'Manutenção de câmbio manual e automático', 800, 240],
            ['Motor', 'Motor', 'Reparos e retífica de motor', 1500, 480],
            ['Sistema elétrico', 'Elétrica', 'Diagnóstico e reparos elétricos', 180, 60],
            ['Injeção eletrônica', 'Injeção', 'Diagnóstico e limpeza de bicos', 220, 90],
            ['Ar-condicionado automotivo', 'Climatização', 'Higienização e recarga de gás', 260, 90],
            ['Alinhamento', 'Pneus e rodas', 'Alinhamento de direção', 120, 40],
            ['Balanceamento', 'Pneus e rodas', 'Balanceamento de rodas', 80, 30],
            ['Pneus', 'Pneus e rodas', 'Montagem e troca de pneus', 60, 30],
            ['Manutenção de motocicletas', 'Motocicletas', 'Revisão e manutenção geral de motos', 200, 90],
            ['Diagnóstico eletrônico', 'Diagnóstico', 'Leitura de códigos e análise de sensores', 150, 45],
            ['Serviços especializados', 'Especializados', 'Serviços sob consulta', 0, 60],
        ];
        $insSrv = $pdo->prepare('INSERT INTO services (name, category, description, price, duration_min, active) VALUES (?,?,?,?,?,1)');
        foreach ($services as $s) $insSrv->execute($s);

        $pdo->commit();

        self::writeConfig($db, $secret);

        return ['install_id' => $installId, 'expires' => $expires, 'admin_id' => $adminId];
    }
}
