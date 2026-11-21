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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId("from_user_id")->nullable()->constrained("users")->onDelete("set null");
            $table->foreignId("to_user_id")->nullable()->constrained("users")->onDelete("set null");
            $table->foreignId("product_id")->nullable()->constrained("products")->onDelete("set null");
            $table->foreignId("pick_up_point_id")->nullable()->constrained("pick_up_points")->onDelete("set null");
            $table->foreignId("delivier_id")->nullable()->constrained("deliviers")->onDelete("set null");
            $table->string("status")->default("for sale");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
