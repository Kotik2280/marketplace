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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string("title");
            $table->string("description");
            $table->string("type");
            $table->string("status")->default("waiting");
            $table->foreignId("moder_id")->nullable()->constrained("moders");
            $table->foreignId("from_id")->constrained("users");
            $table->foreignId("to_id")->constrained("users");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
