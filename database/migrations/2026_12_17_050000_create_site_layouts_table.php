<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->nullable();
            $table->string('header_logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('header_button_label')->nullable();
            $table->string('header_button_url')->nullable();
            $table->string('footer_logo_path')->nullable();
            $table->text('footer_paragraph')->nullable();
            $table->string('footer_parent_line')->nullable();
            $table->text('footer_contact_text')->nullable();
            $table->string('footer_button_label')->nullable();
            $table->string('footer_button_url')->nullable();
            $table->json('header_menu')->nullable();
            $table->json('footer_menu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_layouts');
    }
};
