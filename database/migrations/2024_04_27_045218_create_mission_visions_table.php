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
        Schema::create('mission_visions', function (Blueprint $table) {
            $table->id();
            $table->string('mission_title')->nullable();
            $table->text('mission_description')->nullable();
            $table->string('mission_image')->nullable();
            $table->string('mission_image_alt_tag')->nullable();
            $table->string('vission_title')->nullable();
            $table->text('vission_description')->nullable();
            $table->string('vission_image')->nullable();
            $table->string('vission_image_alt_tag')->nullable();
            $table->string('core_title')->nullable();
            $table->text('core_description')->nullable();
            $table->string('core_image')->nullable();
            $table->string('core_image_alt_tag')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mission_visions');
    }
};
