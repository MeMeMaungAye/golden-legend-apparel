<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone', 50)->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'preferred_style')) {
                $table->string('preferred_style', 100)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'size_preference')) {
                $table->string('size_preference', 50)->nullable()->after('preferred_style');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'preferred_style', 'size_preference']);
        });
    }
};