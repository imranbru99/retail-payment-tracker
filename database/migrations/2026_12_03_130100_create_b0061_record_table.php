<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0061_record', function (Blueprint $table) {
            $table->id();
            $table->string('counter_name');
            $table->string('sku_code');
            $table->string('aisle_code');
            $table->text('floor_note')->nullable();
            $table->date('opened_on')->nullable();
            $table->text('condition_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0061_record');
    }
};
