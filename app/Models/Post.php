<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
      // "fillable" è una lista bianca di sicurezza:
    // dice a Laravel quali campi possono essere riempiti in massa.
    // Senza questo, Laravel blocca tutto per proteggerti da attacchi.
    protected $fillable = ['user_id', 'title', 'description', 'image_path', 'image_url'];

    // Un "accessor" è una proprietà virtuale calcolata al volo.
    // Quando scrivi $post->image, Laravel chiama questa funzione.
    // Utile perché il post può avere l'immagine salvata in due modi diversi
    // (file fisico o URL esterno) — qui unifichi la logica in un posto solo.
    public function getImageAttribute(): ?string
    {
        if ($this->image_path) {
            return Storage::url($this->image_path); // costruisce l'URL pubblico del file
        }
        return $this->image_url; // restituisce il link direttamente
    }

    // Relazione: "questo post appartiene a un utente"
    // Grazie a questo puoi fare $post->user->name
    public function user()
    {
        return $this->belongsTo(User::class);
        // Questo post appartiene ad un utente
    }

    
    // Un post ha molti like
public function likes()
{
    return $this->hasMany(Like::class);
}

    // Risponde alla domanda: "ho già messo like a questo post?"
public function isLikedByUser(): bool
{
    return $this->likes()
                ->where('user_id', auth()->id())
                ->exists();
    // Cerca nella tabella likes un record con
    // post_id = questo post E user_id = utente loggato
    // exists() ritorna true se trova almeno un risultato, false se non trova niente
}

// "dammi tutti i post a cui ho messo like"

}
