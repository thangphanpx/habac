<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('client', 200)->default('');
            $table->string('capacity', 200)->default('');
            $table->string('technology', 200)->default('');
            $table->string('standard', 200)->default('');
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 200);
            $table->string('category', 20); // law | standard | tech
            $table->text('excerpt');
            $table->text('body');
            $table->boolean('published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['client', 'capacity', 'technology', 'standard']);
        });
    }
};
