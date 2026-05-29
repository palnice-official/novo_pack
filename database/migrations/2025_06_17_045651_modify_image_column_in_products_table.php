<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyImageColumnInProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Change 'image' column from VARCHAR(255) to TEXT
            $table->text('image')->change();
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            // Rollback: Change it back to VARCHAR(255)
            $table->string('image', 255)->change();
        });
    }
}
