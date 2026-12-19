<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_links', function (Blueprint $table): void {
            $table->id();
            $table->string('platform', 60)->index();
            $table->string('label', 100);
            $table->string('handle', 120)->nullable();
            $table->string('url', 500);
            $table->string('icon', 60)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order'], 'social_links_active_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_links');
    }
};
