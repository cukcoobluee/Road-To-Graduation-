
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->enum('category', [
                'Action Card',
                'Item Card',
                'Mission Card',
                'Character Card'
            ]);

            $table->string('name');
            $table->string('faculty')->nullable();
            $table->string('buff')->nullable();
            $table->text('effect')->nullable();
            $table->text('task')->nullable();
            $table->integer('price')->nullable();
            $table->enum('reward_type', ['PP', 'Koin'])->nullable();
            $table->integer('reward_amount')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
