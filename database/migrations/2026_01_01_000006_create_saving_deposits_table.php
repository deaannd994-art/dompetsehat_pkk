<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saving_deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pkk_group_id')->constrained('pkk_groups')->cascadeOnDelete();
            $table->unsignedTinyInteger('week_number');
            $table->unsignedBigInteger('amount');
            $table->date('deposited_at');
            $table->string('note', 120)->nullable();
            $table->timestamps();

            $table->index(['pkk_group_id', 'deposited_at']);
            $table->index(['user_id', 'week_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saving_deposits');
    }
};
