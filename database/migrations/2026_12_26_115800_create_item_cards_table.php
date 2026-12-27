<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('effect');
            $table->unsignedInteger('price');
            $table->unsignedTinyInteger('stars');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_cards');
    }
};