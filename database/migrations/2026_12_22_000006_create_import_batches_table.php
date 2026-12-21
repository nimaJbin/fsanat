<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_batches', function (Blueprint $table): void {
            $table->id();
            $table->string('categories_file', 255);
            $table->string('inventory_file', 255);
            $table->string('status', 16)->default(\App\Models\ImportBatch::STATUS_PENDING)->index();
            $table->unsignedInteger('categories_count')->default(0);
            $table->unsignedInteger('products_count')->default(0);
            $table->json('preview')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_batches');
    }
};
