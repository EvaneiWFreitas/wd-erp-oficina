<?php
/**
 * W&D ERP Oficina Mecânica - Helpers globais
 */

function config(?string $key = null, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $file = ROOT_PATH . '/config/config.php';
        $cfg = is_file($file) ? require $file : [];
    }
    if ($key === null) return $cfg;
    $parts = explode('.', $key);
    $value = $cfg;
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) return $default;
        $value = $value[$part];
    }
    return $value;
}

function is_installed(): bool
{
    return is_file(ROOT_PATH . '/config/config.php');
}

function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $dir = rtrim(dirname($script), '/');
        if ($dir === '.' || $dir === '\\') $dir = '';
        if (substr($dir, -7) === '/public') $dir = substr($dir, 0, -7);
        $base = $dir;
    }
    return $base;
}

function url(string $path = ''): string
{
    return base_url() . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = ROOT_PATH . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? '?v=' . filemtime($file) : '';
    return url('assets/' . ltrim($path, '/')) . $v;
}

function e($value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . (str_starts_with($path, 'http') ? $path : url($path)));
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

function flash_now(): array
{
    $items = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $items;
}

function old(string $key, $default = '')
{
    $old = $_SESSION['_old'] ?? [];
    return $old[$key] ?? $default;
}

function keep_old(array $data): void
{
    unset($data['password'], $data['password_confirm'], $data['csrf_token']);
    $_SESSION['_old'] = $data;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

function money($value): string
{
    return 'R$ ' . number_format((float)$value, 2, ',', '.');
}

function parse_money($value): float
{
    if (is_numeric($value)) return round((float)$value, 2);
    $value = str_replace(['R$', ' ', '.'], '', (string)$value);
    $value = str_replace(',', '.', $value);
    return round((float)$value, 2);
}

function datebr(?string $date): string
{
    if (!$date || str_starts_with((string)$date, '0000')) return '—';
    $ts = strtotime($date);
    return $ts ? date('d/m/Y', $ts) : '—';
}

function datetimebr(?string $date): string
{
    if (!$date) return '—';
    $ts = strtotime($date);
    return $ts ? date('d/m/Y H:i', $ts) : '—';
}

function setting(string $key, $default = null)
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (App\Core\Database::all('SELECT skey, svalue FROM settings') as $row) {
                $cache[$row['skey']] = $row['svalue'];
            }
        } catch (Throwable $e) {
            $cache = [];
        }
    }
    return array_key_exists($key, $cache) ? $cache[$key] : $default;
}

function set_setting(string $key, $value): void
{
    App\Core\Database::run(
        'INSERT INTO settings (skey, svalue) VALUES (?, ?) ON DUPLICATE KEY UPDATE svalue = VALUES(svalue)',
        [$key, (string)$value]
    );
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function status_label(string $status): string
{
    return App\Core\Labels::status($status);
}

function status_badge(string $status): string
{
    $class = App\Core\Labels::statusClass($status);
    return '<span class="badge text-bg-' . $class . '">' . e(status_label($status)) . '</span>';
}

function role_label(string $role): string
{
    return App\Core\Labels::role($role);
}

function pagination_links(int $page, int $total, int $perPage, array $query = []): string
{
    $pages = max(1, (int)ceil($total / max(1, $perPage)));
    if ($pages <= 1) return '';
    $html = '<nav><ul class="pagination pagination-sm mb-0">';
    $mk = function ($p, $label, $active = false, $disabled = false) use ($query) {
        $query['page'] = $p;
        $href = '?' . http_build_query($query);
        return '<li class="page-item ' . ($active ? 'active' : '') . ($disabled ? ' disabled' : '') . '"><a class="page-link" href="' . e($href) . '">' . $label . '</a></li>';
    };
    $html .= $mk(max(1, $page - 1), '&laquo;', false, $page <= 1);
    $start = max(1, $page - 2);
    $end = min($pages, $page + 2);
    if ($start > 1) $html .= $mk(1, '1') . ($start > 2 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : '');
    for ($i = $start; $i <= $end; $i++) $html .= $mk($i, (string)$i, $i === $page);
    if ($end < $pages) $html .= ($end < $pages - 1 ? '<li class="page-item disabled"><span class="page-link">…</span></li>' : '') . $mk($pages, (string)$pages);
    $html .= $mk(min($pages, $page + 1), '&raquo;', false, $page >= $pages);
    return $html . '</ul></nav>';
}

function upload_file(array $file, string $folder, array $allowed = ['image/jpeg', 'image/png', 'image/webp']): ?string
{
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $max = (int)config('uploads.max_mb', 8) * 1024 * 1024;
    if ($file['size'] > $max) throw new RuntimeException('Arquivo excede o limite de ' . config('uploads.max_mb', 8) . 'MB.');
    $mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : ($file['type'] ?? '');
    if (!in_array($mime, $allowed, true)) throw new RuntimeException('Tipo de arquivo não permitido.');
    $extBase = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/vnd.microsoft.icon' => 'ico', 'image/x-icon' => 'ico', 'application/pdf' => 'pdf'];
    $ext = $extBase[$mime] ?? strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $dir = ROOT_PATH . '/uploads/' . trim($folder, '/');
    if (!is_dir($dir)) mkdir($dir, 0775, true);
    $name = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . preg_replace('/[^a-z0-9]/', '', $ext);
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        throw new RuntimeException('Falha ao gravar o arquivo enviado.');
    }
    return trim($folder, '/') . '/' . $name;
}

function medias(string $path): string
{
    return url('media?f=' . urlencode($path));
}

function favicon_tags(): string
{
    $path = (string)setting('favicon_path', '');
    if ($path !== '') {
        return '<link rel="icon" href="' . e(medias($path)) . '">'
            . '<link rel="apple-touch-icon" href="' . e(medias($path)) . '">';
    }
    return '<link rel="icon" type="image/svg+xml" href="' . e(asset('favicon.svg')) . '">'
        . '<link rel="icon" type="image/png" sizes="32x32" href="' . e(asset('favicon.png')) . '">';
}

function initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    $ini = '';
    foreach (array_slice($parts, 0, 2) as $p) $ini .= mb_strtoupper(mb_substr($p, 0, 1));
    return $ini ?: 'U';
}

function selected($a, $b): string
{
    return (string)$a === (string)$b ? 'selected' : '';
}

function checked($v): string
{
    return $v ? 'checked' : '';
}

function input_date(?string $value): string
{
    if (!$value) return '';
    $ts = strtotime($value);
    return $ts ? date('Y-m-d', $ts) : '';
}

function client_secret_key(): string
{
    return (string)config('license.secret', 'insecure');
}

function now_db(): string
{
    return date('Y-m-d H:i:s');
}

function vehicle_specs(array $v): array
{
    return array_filter([
        'Ano' => trim(($v['year_manuf'] ?: '') . ' / ' . ($v['year_model'] ?: ''), ' /'),
        'Cor' => $v['color'] ?: '',
        'Combustível' => $v['fuel'] ?: '',
        'Motorização' => $v['engine_size'] ?: '',
        'Câmbio' => $v['transmission'] ?: '',
        'Portas' => $v['doors'] ?: '',
        'Placa' => $v['plate'] ?: '',
        'RENAVAM' => $v['renavam'] ?: '',
        'Chassi' => $v['chassis'] ?: '',
        'Motor' => $v['engine_number'] ?: '',
        'Quilometragem' => !empty($v['mileage']) ? number_format((int)$v['mileage'], 0, ',', '.') . ' km' : '',
    ], fn($val) => $val !== '' && $val !== null);
}
