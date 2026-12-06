<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Page;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
public function index(Request $request)
{
    // Llegeix el paràmetre "q" de la URL; per exemple, ?q=Laravel.
    $q = $request->query('q');

    // Inicia una consulta de pàgines.
    $pages = Page::query()
        // Si s'ha introduït una cerca, busca el text al títol o al cos de la pàgina.
        ->when($q, function ($query) use ($q) {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'LIKE', "%{$q}%")
                  ->orWhere('body', 'LIKE', "%{$q}%");
            });
        })
        // Ordena els resultats alfabèticament pel títol i els obté de la base de dades.
        ->orderBy('title')
        ->get();

    // Mostra la vista pages.index amb les pàgines i el terme de cerca.
    return view('pages.index', compact('pages', 'q'));
}

public function create()
    {
        return view('pages.create'); //només mostra la vista de creació de pàgines
    }

    /**
     * Store a newly created resource in storage.
     */

public function store(Request $request)
{
    // Valida les dades rebudes del formulari.
    $data = $request->validate([
        'title' => [
            'required',
            'string',
            'max:150',
            Rule::unique('pages', 'title'),
        ],
        'body' => 'required|string',
    ]);

    // Crea una pàgina nova amb les dades validades.
    $page = Page::create($data);

    // Desa el contingut actual com una revisió de la pàgina.
    $page->revisions()->create(['body' => $page->body]);

    // Actualitza la pàgina amb les dades validades.
    $page->update($data);

    // Redirigeix a la pàgina creada i mostra un missatge d'estat.
    return redirect()
        ->route('pages.show', $page)
        ->with('status', 'Pàgina actualitzada.');
}

    /**
     * Display the specified resource.
     */
public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy(string $id)
    {
        //
    }

}