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
        Schema::create('Capabilities', function (Blueprint $table) {
            $table->id();
            $table->string('cap_title');
            $table->string('cap_img');
            $table->string('cap_img_alt');
            $table->string('cap_desc');
            $table->string('cap_point_title');
            $table->string('cap_point1');
            $table->string('cap_point2');
            $table->string('cap_point3');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
