<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<x-app-layout>
    <div class="container py-4">
        <h1>Editar Serviço</h1>

        <form action="{{ route('servicos.update', $servico) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nome</label>
                <input type="text"
                       name="nome"
                       class="form-control"
                       value="{{ $servico->nome }}"
                       required>
            </div>

            <div class="mb-3">
                <label>Descrição</label>
                <textarea name="descricao"
                          class="form-control"
                          required>{{ $servico->descricao }}</textarea>
            </div>

            <div class="mb-3">
                <label>Preço</label>
                <input type="number"
                       step="0.01"
                       name="preco"
                       class="form-control"
                       value="{{ $servico->preco }}"
                       required>
            </div>

            <button type="submit" class="btn btn-primary">
                Atualizar
            </button>

            <a href="{{ route('servicos.index') }}" class="btn btn-secondary">
                Voltar
            </a>
        </form>
    </div>
</x-app-layout>