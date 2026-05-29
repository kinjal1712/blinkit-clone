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
        Schema::table('products', function (Blueprint $table) {
        $table->string('sku')->nullable();
        $table->string('brand')->nullable();
        $table->string('short_description')->nullable();
        $table->string('video')->nullable();
        $table->string('tags')->nullable();
        $table->boolean('status')->default(1);
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table){
        $table->dropColumn([
            'subcategory_id',
            'sku',
            'brand',
            'short_description',
            'video',
            'tags',
            'status'
        ]); 
        });
    }
};
