<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\CashierSession;
use App\Models\Shift;
use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ShiftAndCashierSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_shifts_and_cannot_delete_a_shift_used_by_a_session(): void
    {
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $shift = Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.shifts.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('Admin/Shifts/Index'));

        $this->actingAs($admin)
            ->put(route('admin.shifts.update', $shift), [
                'name' => 'Shift Siang',
                'start_time' => '09:00',
                'end_time' => '17:00',
            ])
            ->assertRedirect(route('admin.shifts.index'));

        $cashier = User::factory()->create(['role' => UserRole::KASIR]);
        CashierSession::create([
            'user_id' => $cashier->id,
            'shift_id' => $shift->id,
            'starting_cash' => 100000,
            'opened_at' => now(),
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.shifts.destroy', $shift))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('shifts', ['id' => $shift->id, 'name' => 'Shift Siang']);
    }

    public function test_cashier_can_only_see_their_sessions_and_cannot_manage_them(): void
    {
        $cashier = User::factory()->create(['role' => UserRole::KASIR]);
        $otherCashier = User::factory()->create(['role' => UserRole::KASIR]);
        $shift = Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);
        $ownSession = CashierSession::create([
            'user_id' => $cashier->id,
            'shift_id' => $shift->id,
            'starting_cash' => 100000,
            'opened_at' => now(),
            'status' => 'open',
        ]);
        CashierSession::create([
            'user_id' => $otherCashier->id,
            'shift_id' => $shift->id,
            'starting_cash' => 100000,
            'opened_at' => now(),
            'status' => 'open',
        ]);

        $this->actingAs($cashier)
            ->get(route('kasir.cashier-sessions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CashierSessions/Index')
                ->where('isAdmin', false)
                ->has('sessions.data', 1)
                ->where('sessions.data.0.id', $ownSession->id)
            );

        $this->actingAs($cashier)
            ->get(route('admin.cashier-sessions.index'))
            ->assertForbidden();

        $this->actingAs($otherCashier)
            ->put(route('kasir.cashier-sessions.update', $ownSession), [
                'ending_cash_actual' => 100000,
            ])
            ->assertForbidden();
    }

    public function test_cashier_can_open_and_close_their_session_with_the_expected_cash_calculated(): void
    {
        $this->travelTo(now()->setDate(2026, 1, 5)->setTime(9, 0));
        $admin = User::factory()->create(['role' => UserRole::ADMIN]);
        $cashier = User::factory()->create(['role' => UserRole::KASIR]);
        $shift = Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00',
            'end_time' => '16:00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.cashier-sessions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CashierSessions/Index')
                ->where('isAdmin', true)
                ->where('hasOpenSession', false)
            );
        $this->actingAs($admin)
            ->get('/admin/cashier-sessions/create')
            ->assertNotFound();

        $this->actingAs($cashier)
            ->get(route('kasir.transactions.create'))
            ->assertRedirect(route('kasir.cashier-sessions.create'));

        $this->actingAs($cashier)
            ->post(route('kasir.cashier-sessions.store'), [
                'shift_id' => $shift->id,
                'starting_cash' => 100000,
            ])
            ->assertRedirect(route('kasir.transactions.create'));

        $session = CashierSession::query()->firstOrFail();
        $this->assertSame('open', $session->status);

        $this->actingAs($cashier)
            ->post(route('kasir.cashier-sessions.store'), [
                'shift_id' => $shift->id,
                'starting_cash' => 100000,
            ])
            ->assertSessionHasErrors('shift_id');

        $linkedTransaction = app(TransactionService::class)->createTransaction([
            'subtotal' => 20000,
            'grand_total' => 20000,
            'pay_amount' => 20000,
            'change_amount' => 0,
            'payment_method' => 'cash',
            'items' => [],
        ]);
        $this->assertSame($session->id, $linkedTransaction->cashier_session_id);

        Transaction::create([
            'invoice_number' => 'INV-SESSION-CASH',
            'transaction_date' => '2026-01-05 12:00:00',
            'user_id' => $cashier->id,
            'cashier_session_id' => $session->id,
            'customer_name' => 'Pelanggan',
            'cashier_name' => $cashier->name,
            'grand_total' => 50000,
            'payment_method' => 'cash',
            'status' => 'completed',
        ]);
        Transaction::create([
            'invoice_number' => 'INV-SESSION-QRIS',
            'transaction_date' => '2026-01-05 12:30:00',
            'user_id' => $cashier->id,
            'cashier_session_id' => $session->id,
            'customer_name' => 'Pelanggan',
            'cashier_name' => $cashier->name,
            'grand_total' => 80000,
            'payment_method' => 'qris',
            'status' => 'completed',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.cashier-sessions.show', $session))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('CashierSessions/Show')
                ->where('session.id', $session->id)
                ->where('session.user.name', $cashier->name)
                ->has('transactions.data', 3)
            );

        $this->actingAs($cashier)
            ->get(route('admin.cashier-sessions.show', $session))
            ->assertForbidden();

        $this->travelTo(now()->setTime(15, 0));

        $this->actingAs($cashier)
            ->put(route('kasir.cashier-sessions.update', $session), [
                'ending_cash_actual' => 169000,
            ])
            ->assertRedirect(route('kasir.cashier-sessions.index'));

        $this->assertDatabaseHas('cashier_sessions', [
            'id' => $session->id,
            'ending_cash_system' => 170000,
            'ending_cash_actual' => 169000,
            'difference' => -1000,
            'status' => 'closed',
        ]);
    }
}
