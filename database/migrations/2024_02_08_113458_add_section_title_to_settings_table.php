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
        Schema::table('settings', function (Blueprint $table) {
            $table->text('feed_back_title')->nullable();
            $table->text('blog_title')->nullable();
            $table->text('product_title')->nullable();
            $table->text('category_title')->nullable();
            $table->text('contact_us_title')->nullable();
            $table->text('footer_explore')->nullable();
            $table->text('footer_contact_us')->nullable();
            $table->text('footer_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn('service_title');
            $table->dropColumn('feed_back_title');
            $table->dropColumn('material');
            $table->dropColumn('team_title');
            $table->dropColumn('gallery_title');
            $table->dropColumn('contact_us_title');
            $table->dropColumn('footer_image');
            $table->dropColumn('footer_explore');
            $table->dropColumn('footer_contact_us');
            $table->dropColumn('footer_description');
        });
    }
};
