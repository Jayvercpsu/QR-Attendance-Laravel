<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained()->cascadeOnDelete();
            $table->date('attendance_date');
            $table->dateTime('scanned_at');
            $table->timestamps();

            $table->unique(['person_id', 'attendance_date']);
            $table->index(['attendance_date', 'person_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
