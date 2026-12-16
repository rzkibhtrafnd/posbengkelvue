<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\Vehicle;
use App\Services\TransactionService;
use App\Support\PaginationOptions;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $transactionService
    ) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Transaction::class);

        $filters = $request->only(['search', 'date', 'per_page']);
        $cashierId = $request->user()?->role === UserRole::KASIR
            ? $request->user()->id
            : null;
        $transactions = $this->transactionService->getFilteredTransactions(
            $request->only(['search', 'date']),
            PaginationOptions::perPage($request),
            $cashierId,
        );

        return Inertia::render('Transactions/Index', compact('transactions', 'filters'));
    }

    public function create(Request $request): Response|RedirectResponse
    {
        $this->authorize('create', Transaction::class);

        $cashierSession = null;
        if ($request->user()->role === UserRole::KASIR) {
            $cashierSession = $this->transactionService->getActiveCashierSession($request->user());

            if ($cashierSession === null) {
                return redirect()
                    ->route('kasir.cashier-sessions.create')
                    ->with('error', 'Buka sesi kasir sebelum memproses transaksi.');
            }
        }

        $products = Product::with('category')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $vehicles = Vehicle::with('customer')->orderBy('plate_number')->get();
        $mechanics = Mechanic::orderBy('name')->get();
        $banks = Setting::query()->first(['banks'])?->banks ?? [];

        return Inertia::render('Transactions/Create', compact(
            'products',
            'categories',
            'vehicles',
            'mechanics',
            'banks',
            'cashierSession',
        ));
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $this->authorize('create', Transaction::class);

        try {
            $transaction = $this->transactionService->createTransaction($request->validated());

            $isAdmin = $request->user()?->role === UserRole::ADMIN;
            $showRoute = $isAdmin
                ? route('admin.transactions.show', $transaction->id)
                : route('kasir.transactions.show', $transaction->id);

            return redirect()->to($showRoute)->with('success', 'Transaksi berhasil diproses.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Request $request, Transaction $transaction): Response
    {
        $this->authorize('view', $transaction);

        $transaction = $this->transactionService->getTransactionDetails($transaction);

        return Inertia::render('Transactions/Show', compact('transaction'));
    }

    public function edit(Transaction $transaction): Response
    {
        $this->authorize('update', $transaction);

        $products = Product::with('category')->orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $vehicles = Vehicle::with('customer')->orderBy('plate_number')->get();
        $mechanics = Mechanic::orderBy('name')->get();
        $banks = Setting::query()->first(['banks'])?->banks ?? [];

        $transaction->load('items.product');
        $initialCart = $transaction->items->map(function ($item) {
            return [
                'id' => $item->product_id,
                'name' => $item->product_name,
                'selling_price' => (float) $item->selling_price,
                'qty' => $item->qty,
                'type' => $item->product_type->value,
                'maxStock' => (int) ($item->product?->stock ?? 0) + $item->qty,
            ];
        })->values();

        return Inertia::render('Transactions/Create', compact(
            'products',
            'categories',
            'vehicles',
            'mechanics',
            'banks',
            'transaction',
            'initialCart'
        ));
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->authorize('update', $transaction);

        try {
            $this->transactionService->updateTransaction($transaction, $request->validated());

            return redirect()
                ->route('admin.transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil diperbarui.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->authorize('delete', $transaction);

        $this->transactionService->deleteTransaction($transaction);

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    public function invoice(Request $request, Transaction $transaction): Response
    {
        $this->authorize('view', $transaction);

        $transaction = $this->transactionService->getTransactionDetails($transaction);
        $setting = Setting::query()->first(['name', 'email', 'phone', 'address', 'banks']);
        $workshop = [
            'name' => $setting?->name,
            'email' => $setting?->email,
            'phone' => $setting?->phone,
            'address' => $setting?->address,
            'banks' => $setting?->banks ?? [],
        ];

        return Inertia::render('Transactions/Invoice', compact('transaction', 'workshop'));
    }
}
