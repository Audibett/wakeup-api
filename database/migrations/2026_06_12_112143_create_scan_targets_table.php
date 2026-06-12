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
        Schema::create('scan_targets', function (Blueprint $table) {
    $table->id();
    $table->foreignId('alarm_id')->constrained()->onDelete('cascade');
    $table->string('label');         // e.g. "Toothbrush"
    $table->string('code');          // the QR/barcode value to match
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scan_targets');
    }
};
