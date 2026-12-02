<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;

class ChamadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $chamados =  Chamado::orderBy('id', 'desc')->get();
        return view('chamados.index', compact('chamados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('chamados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $dadosValidados = $request->validate([
            'titulo' =>'required|string|min:5|max:255',
            'laboratorio' =>'required|string|min:3|max:255',
            'prioridade'=>'required|string|max:255',
            'status' =>'nullable|string|max:255',
        ]);
        Chamado::create($dadosValidados);

        return redirect()->route('chamados.index') -> with('sucesso', 'Chamado registrado com sucesso!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Chamado $chamado)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Chamado $chamado)
    {
        return view('chamados.edit', compact('chamado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Chamado $chamado)
    {
        $dadosValidados = $request->validate([

            'titulo' =>'required|string|min:5|max:255',
            'laboratorio' =>'required|string|min:3|max:255',
            'prioridade'=>'required|string|max:255',
            'status' =>'nullable|string|max:255',

        ]);

        $chamado->update($dadosValidados);

        return redirect()->route('chamados.index') -> with ('sucesso', 'Chamado atualizado com sucesso!');
        


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Chamado $chamado)
    {
        $chamado-> delete();
        return redirect()-> route('chamados.index') -> with('sucesso', "Chamado excluído com sucesso!");
    }
}
