@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">Editar Chamado #{{ $ticket->id }}</div>
    <div class="card-body">
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Título do Problema</label>
                <input type="text" name="titulo" class="form-control" value="{{ $ticket->titulo }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Prioridade</label>
                    <select name="prioridade" class="form-select">
                        <option value="Baixa" {{ $ticket->prioridade == 'Baixa' ? 'selected' : '' }}>Baixa</option>
                        <option value="Média" {{ $ticket->prioridade == 'Média' ? 'selected' : '' }}>Média</option>
                        <option value="Alta" {{ $ticket->prioridade == 'Alta' ? 'selected' : '' }}>Alta</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="Aberto" {{ $ticket->status == 'Aberto' ? 'selected' : '' }}>Aberto</option>
                        <option value="Em Andamento" {{ $ticket->status == 'Em Andamento' ? 'selected' : '' }}>Em Andamento</option>
                        <option value="Resolvido" {{ $ticket->status == 'Resolvido' ? 'selected' : '' }}>Resolvido</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label>Descrição Detalhada</label>
                <textarea name="descricao" class="form-control" rows="4" required>{{ $ticket->descricao }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Atualizar</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection