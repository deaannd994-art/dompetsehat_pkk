<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('income');
            $table->unsignedBigInteger('needs');
            $table->unsignedBigInteger('debt');
            $table->bigInteger('remain');
            $table->unsignedSmallInteger('needs_pct');
            $table->unsignedSmallInteger('debt_pct');
            $table->unsignedSmallInteger('remain_pct');
            $table->unsignedTinyInteger('score');
            $table->string('status', 20);
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_checks');
    }
};
