<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedBigInteger('source_id')->nullable()->unique()->after('id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('source_row')->nullable()->unique()->after('id');
            $table->string('sku', 100)->nullable()->change();
            $table->string('slug')->nullable()->change();
            $table->unsignedBigInteger('price_rial')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['source_row']);
            $table->dropColumn('source_row');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropUnique(['source_id']);
            $table->dropColumn('source_id');
        });
    }
};
