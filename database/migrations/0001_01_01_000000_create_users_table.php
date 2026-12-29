<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pkk_group_id')->nullable()->constrained('pkk_groups')->nullOnDelete();
            $table->string('name', 100);
            $table->string('phone', 20)->unique();
            $table->string('phone_display', 25);
            $table->string('pin');
            $table->string('role', 20)->default('member');
            $table->unsignedBigInteger('weekly_target')->default(100000);
            $table->timestamp('agreed_at')->nullable();
            $table->timestamp('shared_wa_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['pkk_group_id', 'role']);
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
