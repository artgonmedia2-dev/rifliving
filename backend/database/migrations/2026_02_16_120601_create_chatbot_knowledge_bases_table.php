<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_knowledge_bases', function (Blueprint $table) {
            $table->id();
            $table->string('intent', 100)->index();           // e.g. 'booking.create', 'listing.search', 'greeting'
            $table->string('category', 50)->index();           // e.g. 'navigation', 'booking', 'account', 'general'
            $table->json('keywords');                           // ["réserver", "visite", "rendez-vous"]
            $table->text('question');                           // Sample question
            $table->text('answer');                             // Bot response (supports markdown)
            $table->json('role_targets')->nullable();           // ["client", "semsar"] or null = all
            $table->json('suggested_actions')->nullable();      // [{"label":"Voir annonces","url":"/listings"}]
            $table->integer('priority')->default(0);            // Higher = matched first
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('hit_count')->default(0);   // Analytics
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chatbot_knowledge_bases');
    }
};
