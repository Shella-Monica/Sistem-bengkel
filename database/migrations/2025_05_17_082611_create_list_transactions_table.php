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
        Schema::create('list_transactions', function (Blueprint $table) {
            $table->id();
            $table->integer('transaction_id');
            $table->string('type', '10');
            $table->integer('item_id');
            $table->integer('service_id');
            $table->integer('qty');
            $table->integer('capital_price');
            $table->integer('selling_price');
            $table->integer('user_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('list_transactions');
    }
};
