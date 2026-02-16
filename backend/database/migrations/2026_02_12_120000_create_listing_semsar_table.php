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
        Schema::create('listing_semsar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained('listings')->onDelete('cascade');
            $table->foreignId('semsar_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('assigned_at')->useCurrent();
            $table->boolean('is_primary')->default(false); // Semsar principal pour cette annonce
            $table->timestamps();
            
            // Un semsar ne peut être assigné qu'une seule fois à une annonce
            $table->unique(['listing_id', 'semsar_id']);
            
            // Index pour améliorer les performances
            $table->index('listing_id');
            $table->index('semsar_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listing_semsar');
    }
};
