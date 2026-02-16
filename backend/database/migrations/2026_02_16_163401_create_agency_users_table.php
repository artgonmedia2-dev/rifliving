<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agency_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('agency_id')->constrained()->onDelete('cascade');
            $table->enum('agency_role', ['owner', 'manager', 'agent', 'assistant'])->default('agent');
            $table->enum('status', ['active', 'pending', 'suspended'])->default('pending');
            $table->timestamps();

            $table->unique(['user_id', 'agency_id']);
            $table->index('agency_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agency_users');
    }
};
