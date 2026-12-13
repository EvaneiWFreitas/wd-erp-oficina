<?php
namespace App\Core;

class AdminController extends Controller
{
    protected string $module = 'dashboard';

    public function __construct()
    {
        Auth::requireLogin();
        $status = License::status();
        if (!$status['valid']) {
            redirect('licenca');
        }
        if (!Auth::can($this->module)) {
            http_response_code(403);
            View::render('errors/403', ['module' => $this->module], 'admin');
            exit;
        }
    }
}
