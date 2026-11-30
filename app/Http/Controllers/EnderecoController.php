<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnderecoFormRequest;
use App\Models\Endereco;

class EnderecoController extends Controller
{
    public function store(EnderecoFormRequest $request, $clienteId)
    {
        $dados = $request->validated();
        $dados['cliente_id'] = $clienteId;

        Endereco::create($dados);

        return redirect()->to("/clientes/{$clienteId}")->with('sucesso', 'Endereço cadastrado com sucesso!');
    }

    public function destroy($id)
    {
        $endereco = Endereco::findOrFail($id);
        $endereco->delete();

        return back()->with('sucesso', 'Endereço excluído com sucesso!');
    }
}