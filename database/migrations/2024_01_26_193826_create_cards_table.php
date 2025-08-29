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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('pack_id')
            ->nullable()
            ->constrained()
            ->onUpdate("cascade")
            ->nullOnDelete();
            $table->foreignId('rarity_id')
            ->nullable()
            ->constrained()
            ->onUpdate("cascade")
            ->nullOnDelete();
            $table->foreignId('model_number_id')
            ->nullable()
            ->constrained()
            ->onUpdate("cascade")
            ->nullOnDelete();
            $table->integer('price');
            $table->integer('price_7days')->nullable();
            $table->integer('price_14days')->nullable();
            $table->integer('price_30days')->nullable();
            $table->text('ImgURL')->nullable();
            $table->string('ImgFile')->nullable();
            $table->text('alt')->unique();
            $table->text('ImgIconHash')->nullable();
            $table->text('ImgHash')->nullable();
            $table->dateTime('created_at');
            $table->dateTime('updated_at');
            $table->dateTime('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
    }
};
