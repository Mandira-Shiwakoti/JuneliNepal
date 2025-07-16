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
        Schema::table('sites', function (Blueprint $table) {
            $table->text('address')->nullable();
            $table->string('fb_link', 255)->nullable()->after('address');
            $table->string('insta_link', 255)->nullable()->after('fb_link');
            $table->string('twitter_link', 255)->nullable()->after('insta_link');
            $table->string('tiktok_link', 255)->nullable()->after('twitter_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'fb_link',
                'insta_link',
                'twitter_link',
                'tiktok_link'
            ]);
        });
    }
};
