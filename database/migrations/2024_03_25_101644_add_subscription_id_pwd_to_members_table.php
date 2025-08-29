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
        Schema::table('members', function (Blueprint $table) {
            //
            $table->text('subscription_pwd')->nullable()->after('regist_key');
            $table->string('subscription_id')->nullable()->unique()->after('regist_key');
//            $table->string('subscription_id')->unique()->after('regist_key');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            //
//            $table->dropColumn('subscription_id');
            $table->dropColumn('subsc_id');
            $table->dropColumn('subscription_pwd');
        });
    }
};
