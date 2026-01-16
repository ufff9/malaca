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
        // Anda harus membungkusnya dengan Schema::table
        Schema::table('users', function (Blueprint $table) {
            $table->string('roles')->default('USER')->after('email');
            // after('email') opsional, agar posisi kolom ada di setelah email
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom jika migration di-rollback
            $table->dropColumn('roles');
        });
    }
};
