<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->uuid('uuid')->primary();
            $table->string('tenant_id')->nullable()->index();
            $table->uuid('user_uuid')->nullable()->index(); // L'utilisateur qui a fait l'action
            $table->string('action')->index(); // ex: patient.updated
            $table->string('model_type');
            $table->uuid('model_uuid');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
