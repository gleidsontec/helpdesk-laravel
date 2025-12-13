@extends('layout')

@section('content')
<div class="card shadow-sm">
    <div class="card-header">Novo Chamado</div>
    <div class="card-body">
        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Título do Problema</label>
                <input type="text" name="titulo" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Prioridade</label>
                <select name="prioridade" class="form-select">
                    <option value="Baixa">Baixa</option>
                    <option value="Média">Média</option>
                    <option value="Alta">Alta</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Descrição Detalhada</label>
                <textarea name="descricao" class="form-control" rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Salvar Chamado</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection