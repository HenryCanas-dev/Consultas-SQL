@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Pedido</h1>

    <form action="{{ route('pedidos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Producto:</label>
            <input type="text" name="producto" class="form-control">
        </div>

        <div class="mb-3">
            <label>Cantidad:</label>
            <input type="number" name="Cantidad" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total:</label>
            <input type="number" name="total" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
            <label>Usuario:</label>
            <select name="id_usuario" class="form-control">
                @foreach($usuarios as $u)
                    <option value="{{ $u->id }}">{{ $u->nombre }}</option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-success">Guardar</button>
    </form>
</div>
@endsection
