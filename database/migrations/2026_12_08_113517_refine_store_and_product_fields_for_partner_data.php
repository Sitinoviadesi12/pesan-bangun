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
        Schema::table('stores', function (Blueprint $table): void {
            $table->string('whatsapp_number', 30)->nullable()->change();
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->string('image_path')->nullable()->after('icon');
        });

        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedBigInteger('price')->nullable()->change();
            $table->string('stock_status', 30)->nullable()->default(null)->change();
            $table->boolean('is_reference_image')->default(false)->after('image_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('is_reference_image');
        });

        Schema::table('categories', function (Blueprint $table): void {
            $table->dropColumn('image_path');
        });
    }
};
