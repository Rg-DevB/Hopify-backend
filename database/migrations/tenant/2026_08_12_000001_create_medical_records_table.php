<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->foreignUuid('patient_uuid')->constrained('patients', 'uuid')->cascadeOnDelete();
            $table->string('record_type', 30)->default('consultation');
            $table->text('diagnosis')->nullable();
            $table->text('observations')->nullable();
            $table->text('treatment')->nullable();
            $table->date('appointment_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_uuid', 'appointment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
