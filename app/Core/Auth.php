<?php
namespace App\Core;

class Auth
{
    private static ?array $user = null;

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::first('SELECT * FROM users WHERE email = ? LIMIT 1', [strtolower(trim($email))]);
        if (!$user || !(int)$user['active']) return false;
        if (!password_verify($password, $user['password_hash'])) return false;
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = ?', [$user['id']]);
        }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        Database::update('users', ['last_login' => now_db()], 'id = ?', [$user['id']]);
        Audit::log('login', 'auth', (int)$user['id'], 'Login realizado');
        self::$user = null;
        return true;
    }

    public static function logout(): void
    {
        if (self::check()) {
            Audit::log('logout', 'auth', self::id(), 'Logout');
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$user = null;
    }

    public static function user(): ?array
    {
        if (self::$user !== null) return self::$user;
        if (empty($_SESSION['user_id'])) return null;
        $user = Database::first('SELECT * FROM users WHERE id = ? AND active = 1', [(int)$_SESSION['user_id']]);
        if (!$user) {
            unset($_SESSION['user_id']);
            return null;
        }
        self::$user = $user;
        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $u = self::user();
        return $u ? (int)$u['id'] : null;
    }

    public static function role(): string
    {
        return self::user()['role'] ?? 'guest';
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function can(string $module): bool
    {
        $user = self::user();
        if (!$user) return false;
        if ($user['role'] === 'admin') return true;
        $custom = Database::value('SELECT COUNT(*) FROM user_modules WHERE user_id = ?', [(int)$user['id']]);
        if ((int)$custom > 0) {
            return (bool)Database::value('SELECT COUNT(*) FROM user_modules WHERE user_id = ? AND module = ?', [(int)$user['id'], $module]);
        }
        $defaults = Labels::ROLE_MODULES[$user['role']] ?? [];
        return in_array('*', $defaults, true) || in_array($module, $defaults, true);
    }

    public static function userModules(int $userId): array
    {
        return array_column(Database::all('SELECT module FROM user_modules WHERE user_id = ?', [$userId]), 'module');
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? url('admin');
            redirect('login');
        }
    }

    public static function requireModule(string $module): void
    {
        self::requireLogin();
        if (!self::can($module)) {
            http_response_code(403);
            View::render('errors/403', ['module' => $module], 'admin');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            View::render('errors/403', ['module' => 'administrador'], 'admin');
            exit;
        }
    }
}
