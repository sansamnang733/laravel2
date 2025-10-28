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
        Schema::create('coupons', function (Blueprint $table) {

            $table->bigIncrements('coupon_id'); // Primary Key
            $table->unsignedBigInteger('store_id')->nullable(); // Foreign Key, nullable if admin-wide
            $table->string('code')->unique();
            $table->enum('type', ['Percentage', 'FixedAmount']);
            $table->decimal('value', 10, 2);
            $table->dateTime('valid_from');
            $table->dateTime('valid_to');
            $table->timestamps();

            $table->foreign('store_id')->references('store_id')->on('stores')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
