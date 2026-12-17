<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Replaced by 2026_03_17_000003_rebuild_services_for_categories
        // when a legacy services table already existed without category_id.
        if (Schema::hasTable('services')) {
            return;
        }

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')
                ->nullable()
                ->constrained('service_categories')
                ->nullOnDelete();
            $table->string('title');
            $table->string('slug');
            $table->string('status')->default('active')->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->text('heading_lines')->nullable();
            $table->text('description')->nullable();
            $table->text('points')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('image_w')->nullable();
            $table->unsignedInteger('image_h')->nullable();
            $table->timestamps();

            $table->unique(['service_category_id', 'slug']);
            $table->index(['service_category_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
