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
        Schema::create('lecons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('matiere_id')->constrained();
            $table->string('titre');
            $table->text('description');
            $table->decimal('prix_heure', 8, 2);
            $table->unsignedInteger('duree_minutes');
            $table->unsignedInteger('places');
            $table->dateTime('date_debut');
            $table->boolean('en_ligne')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lecons');
    }
};
