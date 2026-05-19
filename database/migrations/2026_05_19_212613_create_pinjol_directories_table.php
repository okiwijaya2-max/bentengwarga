<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjol_directories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('status', ['legal', 'ilegal']);
            $table->string('ojk_license_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjol_directories');
    }
};
