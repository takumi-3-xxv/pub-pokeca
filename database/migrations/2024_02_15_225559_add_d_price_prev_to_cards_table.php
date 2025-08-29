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
        Schema::table('cards', function (Blueprint $table) {
            //
            $table->integer('d_price_prev_month')->default(0)->after('price_prev_month');
            $table->integer('d_price_prev_week')->default(0)->after('price_prev_month');
            $table->integer('d_price_prev_day')->default(0)->after('price_prev_month');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            //
            $table->dropColumn('d_price_prev_month');
            $table->dropColumn('d_price_prev_week');
            $table->dropColumn('d_price_prev_day');
        });
    }
};
