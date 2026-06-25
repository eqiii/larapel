<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lcd_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained('devices')->cascadeOnDelete();
            $table->string('line1', 16)->default('');           // baris 1 LCD (max 16 char)
            $table->string('line2', 16)->default('');           // baris 2 LCD (max 16 char)
            $table->string('topic');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lcd_messages');
    }
};
