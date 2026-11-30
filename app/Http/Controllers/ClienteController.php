<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClienteFormRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    
    public function index()
    {
       
        $clientes = Cliente::all();
        
        return view('clientes.index', compact('clientes'));
    }


    public function show($id)
    {

        $cliente = Cliente::with(['enderecos', 'contatos'])->findOrFail($id);

        return view('clientes.show', compact('cliente'));
    }


    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        
        return view('clientes.edit', compact('cliente'));
    }

    
    public function update(ClienteFormRequest $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($request->validated());

        return redirect()->to('/clientes')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

  
    public function destroy($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect()->to('/clientes')->with('sucesso', 'Cliente excluído com sucesso!');
    }

   
    public function store(ClienteFormRequest $request)
    {

        Cliente::create($request->validated());

        return redirect()->to('/clientes')->with('sucesso', 'Cliente cadastrado com sucesso!');
    }
}