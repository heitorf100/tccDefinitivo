<?php

namespace App\Http\Controllers;

use App\Models\Orcamento;
use App\Http\Requests\OrcamentoFormRequest;
use Illuminate\Http\Request;

class OrcamentoController extends Controller
{

    public function index()
    {
        $orcamentos = Orcamento::with(['cliente', 'endereco', 'itens'])->get();
        return response()->json($orcamentos, 200);
    }


    public function store(OrcamentoFormRequest $request)
    {
        $orcamento = Orcamento::create($request->validated());

        return response()->json([
            'status'  => 'sucesso',
            'message' => 'Orçamento gerado com sucesso!',
            'dados'   => $orcamento
        ], 201);
    }

    public function show($id)
    {
        $orcamento = Orcamento::with(['cliente', 'endereco', 'itens.tipologia'])->find($id);

        if (!$orcamento) {
            return response()->json(['message' => 'Orçamento não encontrado.'], 404);
        }

        return response()->json($orcamento, 200);
    }


    public function update(OrcamentoFormRequest $request, $id)
    {
        $orcamento = Orcamento::find($id);

        if (!$orcamento) {
            return response()->json(['message' => 'Orçamento não encontrado.'], 404);
        }

        $orcamento->update($request->validated());

        return response()->json([
            'status'  => 'sucesso',
            'message' => 'Orçamento atualizado com sucesso!',
            'dados'   => $orcamento
        ], 200);
    }


    public function destroy($id)
    {
        $orcamento = Orcamento::find($id);

        if (!$orcamento) {
            return response()->json(['message' => 'Orçamento não encontrado.'], 404);
        }

        $orcamento->delete();

        return response()->json([
            'status'  => 'sucesso',
            'message' => 'Orçamento excluído com sucesso!'
        ], 200);
    }
}