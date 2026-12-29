<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ojk_entities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 140);
            $table->string('normalized_name', 140)->index();
            $table->string('category', 40);
            $table->string('status', 30);
            $table->text('description');
            $table->boolean('is_verified_demo')->default(false);
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ojk_entities');
    }
};
