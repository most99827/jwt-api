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
        Schema::table('t_users', function (Blueprint $table) {
            $table->string('forget_pass_code')->nullable()->after('password');
            $table->timestamp('forget_pass_expires_at')->nullable()->after('forget_pass_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('t_users', function (Blueprint $table) {
            $table->dropColumn('forget_pass_code');
            $table->dropColumn('forget_pass_expires_at');
        });
    }
};
