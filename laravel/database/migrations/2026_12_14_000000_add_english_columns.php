<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Bản tiếng Anh của nội dung nhập trong quản trị. Cột trống thì trang tiếng Anh dùng bản tiếng Việt. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable();
            $table->string('subtitle_en', 200)->nullable();
            $table->text('intro_en')->nullable();
            $table->text('description_en')->nullable();
            $table->json('scope_en')->nullable();
        });
        Schema::table('products', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable();
            $table->string('use_text_en', 200)->nullable();
            $table->text('body_en')->nullable();
            $table->json('criteria_en')->nullable();
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable();
            $table->string('description_en', 300)->nullable();
            $table->string('capacity_en', 200)->nullable();
            $table->string('technology_en', 200)->nullable();
            $table->string('standard_en', 200)->nullable();
        });
        Schema::table('posts', function (Blueprint $table) {
            $table->string('title_en', 200)->nullable();
            $table->text('excerpt_en')->nullable();
            $table->text('body_en')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', fn (Blueprint $table) => $table->dropColumn(['title_en', 'subtitle_en', 'intro_en', 'description_en', 'scope_en']));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['title_en', 'use_text_en', 'body_en', 'criteria_en']));
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn(['title_en', 'description_en', 'capacity_en', 'technology_en', 'standard_en']));
        Schema::table('posts', fn (Blueprint $table) => $table->dropColumn(['title_en', 'excerpt_en', 'body_en']));
    }
};
