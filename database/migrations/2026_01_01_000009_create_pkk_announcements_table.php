<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pkk_announcements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pkk_group_id')->nullable()->constrained('pkk_groups')->cascadeOnDelete();
            $table->string('emoji', 16)->default('🌸');
            $table->string('title', 160);
            $table->text('body');
            $table->string('tone', 20)->default('primary');
            $table->date('event_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['pkk_group_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pkk_announcements');
    }
};
