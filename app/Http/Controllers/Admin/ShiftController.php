<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ShiftRequest;
use App\Models\Shift;
use App\Services\ShiftService;
use App\Support\PaginationOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ShiftController extends Controller
{
    public function __construct(
        protected ShiftService $shiftService
    ) {}

    public function index(Request $request): Response
    {
        $filters = $request->only('search');

        return Inertia::render('Admin/Shifts/Index', [
            'shifts' => $this->shiftService->getFilteredShifts($filters, PaginationOptions::perPage($request)),
            'filters' => $request->only('search', 'per_page'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Shifts/Create');
    }

    public function store(ShiftRequest $request): RedirectResponse
    {
        $this->shiftService->createShift($request->validated());

        return redirect()->route('admin.shifts.index')->with('success', 'Shift berhasil ditambahkan.');
    }

    public function edit(Shift $shift): Response
    {
        return Inertia::render('Admin/Shifts/Edit', compact('shift'));
    }

    public function update(ShiftRequest $request, Shift $shift): RedirectResponse
    {
        $this->shiftService->updateShift($shift, $request->validated());

        return redirect()->route('admin.shifts.index')->with('success', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $this->shiftService->deleteShift($shift);

        return redirect()->route('admin.shifts.index')->with('success', 'Shift berhasil dihapus.');
    }
}
