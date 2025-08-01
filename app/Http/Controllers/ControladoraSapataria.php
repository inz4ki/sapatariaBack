<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class ControladoraSapataria extends Controller
{
    public function showAll()
    {
        $todosPedidos = Pedido::orderBy('id', 'desc')->get();
        return $todosPedidos;
    }

    public function store(Request $request)
    {
        date_default_timezone_set("Brazil/East");

        $addPedido = new Pedido();
        $addPedido->nomeCliente = $request->nomeCliente;
        $addPedido->telefoneCliente = $request->telefoneCliente;
        $addPedido->sinal = $request->sinal;
        $addPedido->valorTotal = $request->valorTotal;
        $addPedido->descricao = $request->descricao;
        $addPedido->dataEntrega = $request->dataEntrega;
        $addPedido->dataEmissao = now()->toDateString();
        $addPedido->pagamentoSinal = $request->pagamentoSinal;
        $addPedido->status = "Aberto";
        $addPedido->save();

        return response()->json('Pedido Cadastrado com Sucesso!');
    }

    public function show($id)
    {
        $pedido = Pedido::findOrFail($id);
        return response()->json($pedido);
    }

    public function atualizar(Request $request, $id)
    {

        // Busca o pedido
        $pedido = Pedido::findOrFail($id);

        // Atualiza os campos
        $pedido->nomeCliente = $request->nomeCliente;
        $pedido->telefoneCliente = $request->telefoneCliente;
        $pedido->dataEmissao = $request->dataEmissao;
        $pedido->dataEntrega = $request->dataEntrega;
        $pedido->sinal = $request->sinal;
        $pedido->valorTotal = $request->valorTotal;
        $pedido->status = $request->status;
        $pedido->descricao = $request->descricao;

        // Salva no banco
        $pedido->save();

        return response()->json(['mensagem' => 'Pedido atualizado com sucesso!']);
    }
    public function mudarStatus(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);

        $pedido->status = $request->status;
        $pedido->pagamentoRestante = $request->formaPagamentoFinal;
        $pedido->save();

        return response()->json([
            'message' => "Status do pedido alterado para {$pedido->status}.",
            'pedido' => $pedido
        ]);
    }

    public function fechamento(Request $request)
    {
        // Recebe os parâmetros da requisição
        $dataInicio = $request->input('dataInicio');
        $dataFim = $request->input('dataFim');
        $tipoData = $request->input('tipoData');
    
        // Verifica se a data de início e tipo de data foram informados
        if (!$dataInicio || !$tipoData) {
            return response()->json(['erro' => 'Informe a data de início e o tipo de data'], 400);
        }
    
        // Define qual campo será usado com base no tipo de data
        $campoData = $tipoData === 'entrega' ? 'dataEntrega' : 'dataEmissao';
    
        // Filtra os pedidos com base na data de início
        $pedidos = !$dataFim
            ? Pedido::whereDate($campoData, '=', $dataInicio)->get()
            : Pedido::whereBetween($campoData, [$dataInicio, $dataFim])->get();
    
        // Totais brutos
        $totalSinal = $pedidos->sum('sinal');
        $totalPago = $pedidos->sum('valorTotal');
    
        // --- Pagamentos Sinais ---
        $pagamentosSinal = $pedidos
            ->map(function ($pedido) {
                $pedido->pagamentoSinal = $pedido->pagamentoSinal ?? 'Pagamento Pendente';
                return $pedido;
            })
            ->groupBy('pagamentoSinal')
            ->map(function ($group) {
                return $group->sum('sinal');
            })
            ->filter(function ($valor) {
                return $valor > 0; // REMOVE valores 0
            });
    
        // --- Pagamentos Restantes ---
        $pagamentosRestante = $pedidos
            ->map(function ($pedido) {
                $pedido->pagamentoRestante = $pedido->pagamentoRestante ?? 'Pagamento Pendente';
                return $pedido;
            })
            ->groupBy('pagamentoRestante')
            ->map(function ($group) {
                return $group->sum('valorTotal');
            })
            ->filter(function ($valor) {
                return $valor > 0; // REMOVE valores 0
            });
    
        // --- Pagamentos Totais (Sinais + Restantes) ---
        $pagamentosTotal = collect();
    
        // Junta os dois agrupamentos e soma os valores das chaves iguais
        foreach ($pagamentosSinal as $tipo => $valor) {
            $pagamentosTotal[$tipo] = $valor;
        }
    
        foreach ($pagamentosRestante as $tipo => $valor) {
            if ($pagamentosTotal->has($tipo)) {
                $pagamentosTotal[$tipo] += $valor;
            } else {
                $pagamentosTotal[$tipo] = $valor;
            }
        }
    
        // Retorna os dados
        return response()->json([
            'pedidos' => $pedidos,
            'valorSinal' => $totalSinal,
            'valorTotal' => $totalPago,
            'pagamentosPorTipo' => [
                'sinais' => $pagamentosSinal,
                'restantes' => $pagamentosRestante,
                'total' => $pagamentosTotal
            ]
        ]);
    }
}
