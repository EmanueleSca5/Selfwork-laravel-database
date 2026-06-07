<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function addPost(){
        return view("add-post");
    }

     // Questo metodo risponde a POST /posts
    // Viene chiamato quando l'utente clicca "Submit"
    public function store(Request $request)
    {
        // --- VALIDAZIONE ---
        // Prima di fare qualsiasi cosa, controlla che i dati siano corretti.
        // Se un campo non passa la validazione, Laravel torna automaticamente
        // al form con i messaggi di errore. Non arriva mai al codice sotto.
        $request->validate([
            'title'       => 'required|string|max:255',
            // "required" = obbligatorio
            // "string"   = deve essere testo
            // "max:255"  = massimo 255 caratteri

            'description' => 'nullable|string',
            // "nullable" = può essere vuoto

            'image_file'  => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            // "image"    = deve essere un'immagine
            // "mimes"    = solo questi formati
            // "max:5120" = max 5MB (5120 kilobyte)

            'image_url'   => 'nullable|url',
            // "url" = deve essere un URL valido (https://...)
        ]);

        // --- GESTIONE IMMAGINE ---
        $imagePath = null;
        $imageUrl  = null;

        if ($request->hasFile('image_file')) {
            // L'utente ha caricato un file fisico

            $file = $request->file('image_file');
            // Genera un nome unico con UUID per evitare conflitti
            // (es. "a3f9c2d1-....jpg" invece di "foto.jpg")
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();

            // Salva il file in storage/app/public/images/
            // Il disco 'public' è accessibile dal browser
            $imagePath = $file->storeAs('images', $filename, 'public');

        } elseif ($request->filled('image_url')) {
            // L'utente ha inserito un URL — non c'è niente da salvare su disco,
            // teniamo solo il link
            $imageUrl = $request->input('image_url');
        }

        // --- SALVATAGGIO ---
        // Post::create() fa una INSERT nel database in una riga sola.
        // auth()->id() restituisce l'id dell'utente attualmente loggato.
        Post::create([
            'user_id'     => auth()->id(),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'image_path'  => $imagePath,
            'image_url'   => $imageUrl,
        ]);

        // --- REDIRECT ---
        // Dopo il salvataggio non restituiamo una view direttamente,
        // ma reindirizziamo l'utente. Questo evita il problema del
        // "sei sicuro di voler rinviare il modulo?" se si ricarica la pagina.
        return redirect()->route('home')->with('success', 'Post creato!');
    }
}
