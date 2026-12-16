<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cashier_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shift_id')->constrained()->cascadeOnDelete();
            $table->decimal('starting_cash', 10, 2)->default(0);
            $table->decimal('ending_cash_system', 10, 2)->nullable();
            $table->decimal('ending_cash_actual', 10, 2)->nullable();
            $table->decimal('difference', 10, 2)->default(0);
            
            $table->timestamp('opened_at');
            $table->timestamp('closed_at')->nullable();
            
            $table->text('notes')->nullable();
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cashier_sessions');
    }
};
