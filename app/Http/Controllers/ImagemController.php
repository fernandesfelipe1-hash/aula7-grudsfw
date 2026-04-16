<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Imagem;

class ImagemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $imagens = Imagem::all();
        return view('imagens.index', compact('imagens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('imagens.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required'
        ]);
        $documento = new Imagem();
        $documento->save($validated);
        return redirect()->route('imagens.index');
        return view('imagens.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('imagens.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('imagens.edit');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        return view('imagens.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $documento = new Imagem();
        $documento->delete();
            return redirect()
            ->route('imagens.index');
    }
}
