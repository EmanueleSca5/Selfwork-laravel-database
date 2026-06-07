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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
        //       ↑ collega ogni post a un utente
        //       constrained() = deve esistere quell'utente nella tabella users
        //       onDelete('cascade') = se cancelli l'utente, cancella anche i suoi post

            $table->string('title');           // testo breve (max 255 caratteri)
            $table->text('description')->nullable();  // testo lungo, può essere vuoto
            $table->string('image_path')->nullable(); // percorso file caricato (es. images/uuid.jpg)
            $table->string('image_url')->nullable();  // link esterno (es. https://...)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
