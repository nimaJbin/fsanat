<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 100)->nullable()->change();
            $table->string('slug')->nullable()->change();
            $table->unsignedBigInteger('price_rial')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('sku', 100)->nullable(false)->change();
            $table->string('slug')->nullable(false)->change();
            $table->unsignedBigInteger('price_rial')->nullable(false)->change();
        });
    }
};
