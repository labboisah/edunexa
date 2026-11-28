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
        if (! Schema::hasTable('commercial_modules')) {
            Schema::create('commercial_modules', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->enum('status', ['ready', 'not_ready'])->default('not_ready');
                $table->decimal('monthly_price', 12, 2)->default(0);
                $table->decimal('setup_fee', 12, 2)->default(0);
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('commercial_module_features')) {
            Schema::create('commercial_module_features', function (Blueprint $table) {
                $table->id();
                $table->foreignId('commercial_module_id')->constrained('commercial_modules')->cascadeOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->enum('status', ['ready', 'not_ready'])->default('not_ready');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commercial_module_features');
        Schema::dropIfExists('commercial_modules');
    }
};
