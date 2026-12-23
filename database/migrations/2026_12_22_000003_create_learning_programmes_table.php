<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_programmes', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        DB::table('learning_programmes')->insert([
            ['name' => 'Islamiyya', 'description' => 'Islamic knowledge and studies.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Western', 'description' => 'General academic and western education.', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vocational', 'description' => 'Practical and occupational skills.', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('subjects', function (Blueprint $table) {
            $table->foreignId('programme_id')->nullable()->after('name')->constrained('learning_programmes')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropConstrainedForeignId('programme_id');
        });
        Schema::dropIfExists('learning_programmes');
    }
};
