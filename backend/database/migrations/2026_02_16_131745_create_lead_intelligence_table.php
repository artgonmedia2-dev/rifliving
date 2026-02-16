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
        Schema::create('lead_intelligence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('score')->default(0);
            $table->enum('classification', ['cold', 'warm', 'hot'])->default('cold');
            $table->json('intent_signals')->nullable(); // JSON object of behavior signals
            $table->timestamp('last_scoring_update')->nullable();
            $table->timestamps();

            $table->index('score');
            $table->index('classification');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_intelligence');
    }
};
