<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminDashboardRequest;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __construct(
        protected DashboardService $dashboardService
    ) {}

    public function admin(AdminDashboardRequest $request): Response
    {
        $filters = $request->validated();
        $dateFrom = $filters['date_from'] ?? null;
        $dateTo = $filters['date_to'] ?? null;
        $dashboard = $this->dashboardService->getAdminDashboard($dateFrom, $dateTo);

        return Inertia::render('Admin/Dashboard', [
            'dashboard' => $dashboard,
            'filters' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }

    public function cashier(Request $request): Response
    {
        $dashboard = $this->dashboardService->getCashierDashboard($request->user()->id);

        return Inertia::render('Kasir/Dashboard', compact('dashboard'));
    }
}
