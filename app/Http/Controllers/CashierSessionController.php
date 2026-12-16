<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\CashierSessionIndexRequest;
use App\Http\Requests\CashierSessionRequest;
use App\Models\CashierSession;
use App\Services\CashierSessionService;
use App\Support\PaginationOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CashierSessionController extends Controller
{
    public function __construct(
        protected CashierSessionService $cashierSessionService
    ) {}

    public function index(CashierSessionIndexRequest $request): Response
    {
        $this->authorize('viewAny', CashierSession::class);
        $user = $request->user();
        $isAdmin = $user->role === UserRole::ADMIN;
        $filters = $request->safe()->only('search', 'status');

        return Inertia::render('CashierSessions/Index', [
            'sessions' => $this->cashierSessionService->getFilteredSessions(
                $filters,
                (int) ($request->validated('per_page') ?? PaginationOptions::PER_PAGE[0]),
                $isAdmin ? null : $user->id,
            ),
            'filters' => $request->safe()->only('search', 'status', 'per_page'),
            'isAdmin' => $isAdmin,
            'hasOpenSession' => ! $isAdmin && $this->cashierSessionService->hasOpenSession($user->id),
        ]);
    }

    public function show(Request $request, CashierSession $cashierSession): Response
    {
        $this->authorize('view', $cashierSession);
        $perPage = PaginationOptions::PER_PAGE[0];
        $requestedPerPage = filter_var($request->query('per_page'), FILTER_VALIDATE_INT);
        if (in_array($requestedPerPage, PaginationOptions::PER_PAGE, true)) {
            $perPage = $requestedPerPage;
        }

        return Inertia::render('CashierSessions/Show', [
            ...$this->cashierSessionService->getSessionDetails(
                $cashierSession,
                $perPage,
            ),
            'filters' => $request->only('per_page'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', CashierSession::class);

        return Inertia::render('CashierSessions/Create', $this->cashierSessionService->getFormOptions());
    }

    public function store(CashierSessionRequest $request): RedirectResponse
    {
        $this->authorize('create', CashierSession::class);
        $this->cashierSessionService->openSession($request->validated(), $request->user());

        return redirect()->route('kasir.transactions.create')->with('success', 'Sesi kasir berhasil dibuka.');
    }

    public function edit(Request $request, CashierSession $cashierSession): Response
    {
        $this->authorize('update', $cashierSession);

        return Inertia::render('CashierSessions/Edit', [
            'session' => $this->cashierSessionService->getOpenSessionForClosing($cashierSession, $request->user()->id),
        ]);
    }

    public function update(CashierSessionRequest $request, CashierSession $cashierSession): RedirectResponse
    {
        $this->authorize('update', $cashierSession);
        $this->cashierSessionService->closeSession($cashierSession, $request->validated(), $request->user()->id);

        return redirect()->route('kasir.cashier-sessions.index')->with('success', 'Sesi kasir berhasil ditutup.');
    }
}
