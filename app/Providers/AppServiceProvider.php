<?php

namespace App\Providers;

use App\Models\CashierSession;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Models\Vehicle;
use App\Observers\ActivityLogObserver;
use App\Policies\CashierSessionPolicy;
use App\Policies\TransactionPolicy;
use App\Policies\VehiclePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
        Model::preventLazyLoading(! app()->isProduction());
        Gate::policy(Transaction::class, TransactionPolicy::class);
        Gate::policy(Vehicle::class, VehiclePolicy::class);
        Gate::policy(CashierSession::class, CashierSessionPolicy::class);

        foreach ([
            User::class,
            Category::class,
            Customer::class,
            Mechanic::class,
            Product::class,
            Setting::class,
            Transaction::class,
            TransactionItem::class,
            Vehicle::class,
        ] as $model) {
            $model::observe(ActivityLogObserver::class);
        }
    }
}
