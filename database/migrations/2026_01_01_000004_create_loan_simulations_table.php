<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_simulations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('amount');
            $table->unsignedTinyInteger('months');
            $table->string('loan_type', 20);
            $table->unsignedBigInteger('admin_cut');
            $table->unsignedBigInteger('interest_total');
            $table->unsignedBigInteger('net_received');
            $table->unsignedBigInteger('total_repay');
            $table->unsignedBigInteger('evaporated_amount');
            $table->unsignedInteger('evaporated_pct');
            $table->unsignedBigInteger('monthly_pay');
            $table->unsignedInteger('rice_kg');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('loan_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_simulations');
    }
};
