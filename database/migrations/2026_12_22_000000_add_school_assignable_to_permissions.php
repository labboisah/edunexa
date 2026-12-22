<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddSchoolAssignableToPermissions extends Migration
{
    public function up()
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->boolean('school_assignable')->default(true)->after('description');
        });

        DB::table('permissions')->where('slug', 'manage-permission-catalog')->update(['school_assignable' => false]);
    }

    public function down()
    {
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropColumn('school_assignable');
        });
    }
}
