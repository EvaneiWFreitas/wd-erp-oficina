<?php
namespace App\Controllers;

use App\Core\AdminController;
use App\Core\Auth;
use App\Core\License;
use App\Services\BackupService;
use App\Services\DashboardService;

class DashboardController extends AdminController
{
    protected string $module = 'dashboard';

    public function index(): void
    {
        if (Auth::isAdmin()) {
            BackupService::maybeAuto(Auth::id());
        }
        $this->view('dashboard/index', [
            'pageTitle' => 'Dashboard',
            'stats' => DashboardService::stats(),
            'monthly' => DashboardService::monthlyRevenue(),
            'osStatus' => DashboardService::osByStatus(),
            'topServices' => DashboardService::topServices(),
            'topMechanics' => DashboardService::topMechanics(),
            'recent' => DashboardService::recentOrders(),
            'license' => License::status(),
        ]);
    }
}
