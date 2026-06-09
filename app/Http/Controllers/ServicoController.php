<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    private function verificarAdmin()
    {
        if (auth()->user()->is_admin != 1) {
            return redirect('/')->with('error', 'Acesso permitido apenas para administradores.');
        }

        return null;
    }

    public function index()
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        $servicos = Servico::all();
        return view('servicos.index', compact('servicos'));
    }

    public function create()
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        return view('servicos.create');
    }

    public function store(Request $request)
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        $request->validate([
            'nome' => 'required',
            'descricao' => 'required',
            'preco' => 'required|numeric',
        ]);

        Servico::create($request->all());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço cadastrado com sucesso!');
    }

    public function edit(Servico $servico)
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        return view('servicos.edit', compact('servico'));
    }

    public function update(Request $request, Servico $servico)
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        $request->validate([
            'nome' => 'required',
            'descricao' => 'required',
            'preco' => 'required|numeric',
        ]);

        $servico->update($request->all());

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço atualizado com sucesso!');
    }

    public function destroy(Servico $servico)
    {
        if ($redirect = $this->verificarAdmin()) {
            return $redirect;
        }

        $servico->delete();

        return redirect()->route('servicos.index')
            ->with('success', 'Serviço excluído com sucesso!');
    }
}