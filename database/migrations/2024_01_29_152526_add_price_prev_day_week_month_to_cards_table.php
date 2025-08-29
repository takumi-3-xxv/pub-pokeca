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
            $table->DateTime('price_prev_month_at')->nullable()->after('price');
            $table->DateTime('price_prev_week_at')->nullable()->after('price');
            $table->DateTime('price_prev_day_at')->nullable()->after('price');
            $table->DateTime('price_at')->nullable()->after('price');
            $table->integer('price_prev_month')->default(0)->after('price');
            $table->integer('price_prev_week')->default(0)->after('price');
            $table->integer('price_prev_day')->default(0)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            //
            $table->dropColumn('price_prev_month_at');
            $table->dropColumn('price_prev_week_at');
            $table->dropColumn('price_prev_day_at');
            $table->dropColumn('price_at');
            $table->dropColumn('price_prev_month');
            $table->dropColumn('price_prev_week');
            $table->dropColumn('price_prev_day');
        });
    }
};
