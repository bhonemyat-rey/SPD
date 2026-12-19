<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 180)->unique();
            $table->string('category', 100)->index();
            $table->string('short_description', 500);
            $table->text('description');
            $table->text('problem')->nullable();
            $table->text('purpose')->nullable();
            $table->text('contribution')->nullable();
            $table->string('year', 20)->nullable();
            $table->string('role', 160)->nullable();
            $table->json('technologies');
            $table->json('features');
            $table->string('thumbnail_path', 500)->nullable();
            $table->string('live_url', 500)->nullable();
            $table->string('github_url', 500)->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('published')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['published', 'featured', 'sort_order'], 'projects_pub_feat_order_idx');
            $table->index(['published', 'category', 'sort_order'], 'projects_pub_cat_order_idx');
            $table->index(['sort_order', 'created_at'], 'projects_order_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
