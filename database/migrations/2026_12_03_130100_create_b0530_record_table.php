<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0530_record', function (Blueprint $table) {
            $table->id();
            $table->string('field_code');
            $table->string('crop_name');
            $table->text('field_note')->nullable();
            $table->string('reference_code');
            $table->date('opened_on')->nullable();
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0530_record');
    }
};
