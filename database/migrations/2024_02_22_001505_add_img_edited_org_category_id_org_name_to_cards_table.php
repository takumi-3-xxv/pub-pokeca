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
            $table->integer('org_category_id')->nullable()->after('ImgHash');
            $table->string('org_name')->nullable()->after('ImgHash');
            $table->boolean('img_edited')->default(false)->after('ImgHash');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cards', function (Blueprint $table) {
            //
            $table->dropColumn('org_category_id');
            $table->dropColumn('org_name');
            $table->dropColumn('img_edited');
        });
    }
};
