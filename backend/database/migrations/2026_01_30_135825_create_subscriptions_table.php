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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('plan_type', ['gratuit', 'premium', 'pro'])->default('gratuit');
            $table->enum('user_role', ['proprietaire', 'semsar']); // Type d'utilisateur
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->decimal('price', 10, 2)->nullable(); // Prix payé
            $table->string('payment_method')->nullable(); // 'cash', 'card', 'bank_transfer', etc.
            $table->string('payment_reference')->nullable(); // Référence de paiement
            $table->timestamp('payment_date')->nullable();
            $table->text('notes')->nullable(); // Notes administratives
            $table->timestamps();
            
            $table->index(['user_id', 'status']);
            $table->index(['user_role', 'plan_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
