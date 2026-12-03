<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0530_supply', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_name');
            $table->string('sku_code');
            $table->date('next_delivery')->nullable();
            $table->boolean('preferred')->default(false);
            $table->string('contact_name');
            $table->string('warehouse_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0530_supply');
    }
};
