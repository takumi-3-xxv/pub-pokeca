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
        Schema::create('xquotes', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('html');
            $table->foreignId("xaccount_id")
            ->nullable()
            ->constrained()
            ->onUpdate("cascade")
            ->nullOnDelete();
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
        Schema::dropIfExists('xquotes');
    }
};
