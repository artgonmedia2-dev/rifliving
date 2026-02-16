<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Préférences de recherche (pour clients)
            $table->string('preferred_city')->nullable();
            $table->string('preferred_type')->nullable(); // vente, location
            $table->string('preferred_category')->nullable(); // appartement, maison, etc.
            $table->decimal('min_price', 12, 2)->nullable();
            $table->decimal('max_price', 12, 2)->nullable();
            $table->integer('min_surface')->nullable();
            $table->integer('max_surface')->nullable();
            $table->integer('min_rooms')->nullable();
            $table->integer('max_rooms')->nullable();
            
            // Notifications
            $table->boolean('email_notifications')->default(true);
            $table->boolean('sms_notifications')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
