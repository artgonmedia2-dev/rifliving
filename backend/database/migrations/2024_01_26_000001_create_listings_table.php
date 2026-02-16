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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Propriétaire/Semsar
            
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['vente', 'location']);
            $table->enum('category', ['appartement', 'maison', 'terrain', 'local_commercial']);
            
            $table->decimal('price', 12, 2);
            $table->integer('surface')->nullable(); // m2
            $table->integer('rooms')->nullable(); // Nombre de pièces
            $table->integer('bathrooms')->nullable();
            
            // Localisation
            $table->string('city')->default('Nador');
            $table->string('district')->nullable(); // Quartier
            $table->string('address')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Status
            $table->enum('status', ['disponible', 'reserve', 'vendu', 'loue'])->default('disponible');
            $table->boolean('is_featured')->default(false); // Mis en avant
            
            // Media (JSON pour simplifier le MVP, sinon table séparée)
            $table->json('photos')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
