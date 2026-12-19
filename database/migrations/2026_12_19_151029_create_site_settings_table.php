<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 60)->index();
            $table->string('key', 120);
            $table->longText('value')->nullable();
            $table->timestamps();

            $table->unique(['group', 'key'], 'site_settings_group_key_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
