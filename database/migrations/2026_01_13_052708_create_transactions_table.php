<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('transactions')) {
            Schema::create('transactions', function (Blueprint $table) {
                $table->id();
                // Menggunakan integer biasa lebih aman saat proses development yang sering error
                $table->integer('travel_packages_id');
                $table->integer('users_id');
                $table->integer('additional_visa')->default(0);
                $table->integer('transaction_total');
                $table->string('transaction_status'); // IN_CART, PENDING, SUCCESS, CANCEL
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
