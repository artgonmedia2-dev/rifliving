<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semsar_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semsar_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('listing_id')->nullable()->constrained()->onDelete('set null');
            
            $table->integer('rating')->unsigned(); // 1-5
            $table->text('comment')->nullable();
            $table->boolean('is_approved')->default(false); // Modération admin
            
            $table->timestamps();
            
            // Un client ne peut noter un semsar qu'une fois par listing
            $table->unique(['semsar_id', 'client_id', 'listing_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('semsar_reviews');
    }
};
