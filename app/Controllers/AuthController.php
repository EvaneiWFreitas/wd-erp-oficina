<?php
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\License;

class AuthController extends Controller
{
    protected string $layout = 'auth';

    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('admin');
        }
        $this->view('auth/login', ['pageTitle' => 'Entrar'], 'auth');
    }

    public function login(): void
    {
        $this->requirePost();
        $email = trim((string)$this->post('email', ''));
        $password = (string)$this->post('password', '');
        if ($email === '' || $password === '') {
            keep_old(['email' => $email]);
            flash('danger', 'Informe e-mail e senha.');
            redirect('login');
        }
        if (!Auth::attempt($email, $password)) {
            sleep(1);
            keep_old(['email' => $email]);
            flash('danger', 'E-mail ou senha inválidos, ou usuário inativo.');
            redirect('login');
        }
        clear_old();
        $status = License::status();
        if (!$status['valid']) {
            flash('warning', 'Licença inválida. Ative o sistema para continuar.');
            redirect('licenca');
        }
        $intended = $_SESSION['_intended'] ?? null;
        unset($_SESSION['_intended']);
        flash('success', 'Bem-vindo(a), ' . Auth::user()['name'] . '!');
        redirect($intended && str_contains($intended, '/admin') ? ltrim(parse_url($intended, PHP_URL_PATH) ?? '', '/') : 'admin');
    }

    public function logout(): void
    {
        $this->requirePost();
        Auth::logout();
        flash('success', 'Sessão encerrada com segurança.');
        redirect('login');
    }
}
