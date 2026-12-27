<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('reward_type', ['PP', 'Koin']);
            $table->unsignedInteger('reward_amount');
            $table->text('task');
            $table->unsignedTinyInteger('stars');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_cards');
    }
};