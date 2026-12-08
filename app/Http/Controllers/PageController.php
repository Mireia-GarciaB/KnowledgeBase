<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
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
        // Mostra el formulari per crear una pàgina nova.
        return view('pages.create');
    }

    /**
     * Desa una pàgina nova a la base de dades.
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
            ->with('status', 'Pàgina creada.');
    }

    /**
     * Mostra la pàgina amb les seves revisions.
     */
    public function show(Page $page)
    {
        // Carrega les revisions d'una sola vegada per evitar consultes addicionals.
        $page->load('revisions');

        return view('pages.show', compact('page'));
    }

    /**
     * Mostra el formulari d'edició de la pàgina.
     */
    public function edit(Page $page)
    {
        // Passa la pàgina resolta per la ruta a la vista d'edició.
        return view('pages.edit', compact('page'));
    }

    /**
     * Actualitza la pàgina després de validar les dades rebudes.
     */
    public function update(Request $request, Page $page)
    {
        // Valida el títol i el cos, excloent la pàgina actual de la comprobació per no repetir el títol.
        
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150',
                Rule::unique('pages', 'title')->ignore($page->getKey())],
            'body' => 'required|string',
            
        ]);
        $page->update($data);

        return redirect()
            ->route('pages.show', $page)
            ->with('status', 'Pàgina actualitzada correctament.');
    }

    /**
     * Elimina la pàgina especificada de la base de dades.
     */
    public function destroy(Page $page)
    {
        $page->delete();
//Retorna al llistat de pàgines després d'eliminar la pàgina.
        return redirect()->route('pages.index') 
            ->with('status', 'Pàgina eliminada.');
    }
}
