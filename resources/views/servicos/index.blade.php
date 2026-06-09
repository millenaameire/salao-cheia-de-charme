<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<x-app-layout>
    <div class="container py-4">
        <h1 class="mb-4">
             Dashboard - Salão Cheia de Charme
        </h1>

        <a href="{{ route('servicos.create') }}" class="btn btn-primary mb-3">Adicionar Serviço</a>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered">
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>

            @foreach($servicos as $servico)
                <tr>
                    <td>{{ $servico->nome }}</td>
                    <td>{{ $servico->descricao }}</td>
                    <td>R$ {{ number_format($servico->preco, 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('servicos.edit', $servico) }}" class="btn btn-warning btn-sm">Editar</a>

                        <form action="{{ route('servicos.destroy', $servico) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Excluir</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</x-app-layout>