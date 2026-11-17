<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 150);
            $table->string('subtitle', 150)->default('');
            $table->string('image');
            $table->text('intro');
            $table->text('description');
            $table->json('scope');
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 150);
            $table->string('use_text', 200);
            $table->text('body');
            $table->json('criteria');
            $table->string('image');
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('description', 300)->default('');
            $table->string('image');
            $table->string('category', 20); // water | equipment | construction
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('published')->default(true);
            $table->timestamps();
        });

        Schema::create('inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 30);
            $table->string('email', 160)->default('');
            $table->string('topic', 60);
            $table->text('message');
            $table->string('status', 20)->default('new'); // new | in_progress | done
            $table->text('note');
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->string('key', 50)->primary();
            $table->text('value');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('inquiries');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('products');
        Schema::dropIfExists('services');
    }
};
