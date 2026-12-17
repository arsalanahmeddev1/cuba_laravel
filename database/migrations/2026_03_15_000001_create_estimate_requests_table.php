<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estimate_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->timestamp('created_at')->useCurrent();
            $table->string('full_name', 120);
            $table->string('email', 255);
            $table->string('phone', 40)->nullable();
            $table->string('service', 80);
            $table->string('project_location', 200)->nullable();
            $table->string('preferred_contact', 20)->default('email');
            $table->text('description');

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estimate_requests');
    }
};
