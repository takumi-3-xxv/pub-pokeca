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
        Schema::table('users', function (Blueprint $table) {
            //
            $table->text('email_old')->nullable()->after('email');
            $table->DateTime('succeeded_at')->nullable()->after('remember_token');
            $table->DateTime('failed_at')->nullable()->after('remember_token');
            $table->integer('fail_count')->default(0)->after('remember_token');
            $table->DateTime('deleted_at')->nullable()->after('updated_at');
            $table->boolean('guest')->default(0)->after('password');
            $table->string('nickname')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
            $table->dropColumn('email_old');
            $table->dropColumn('succeeded_at');
            $table->dropColumn('failed_at');
            $table->dropColumn('fail_count');
            $table->dropColumn('deleted_at');
            $table->dropColumn('guest');
            $table->dropColumn('nickname');
        });
    }
};
