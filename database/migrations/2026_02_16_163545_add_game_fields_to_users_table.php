<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'level')) {
                $table->integer('level')->default(0)->after('streak');
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('student')->after('level');
            }

            if (!Schema::hasColumn('users', 'subject')) {
                $table->string('subject')->default('English')->after('role');
            }

            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('subject');
            }

        });
    }


    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'xp',
                'streak',
                'level',
                'role',
                'subject',
                'is_active'
            ]);

        });
    }
};
