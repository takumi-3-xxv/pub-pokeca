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
            $table->float('ImgAspectRatio')->nullable()->after('ImgHash');
            $table->integer('ImgHeight')->nullable()->after('ImgHash');
            $table->integer('ImgWidth')->nullable()->after('ImgHash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            //
            $table->dropColumn('ImgAspectRatio');
            $table->dropColumn('ImgHeight');
            $table->dropColumn('ImgWidth');
        });
    }
};
