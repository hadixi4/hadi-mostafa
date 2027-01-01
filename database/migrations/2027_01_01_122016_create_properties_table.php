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
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->enum('type',['house','shop','land'])->default('house');
            $table->enum('status',['available','under_rent','sold'])->default('available');
            $table->decimal('price',10,2);
            $table->string('title');
            $table->string('address');
            $table->text('description');
            $table->foreignid('user_id')->constrained('users')->cascadeondelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
