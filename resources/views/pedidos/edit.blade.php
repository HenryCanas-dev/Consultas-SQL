@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Pedido</h1>

    <form action="{{ route('pedidos.update', $pedido->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Producto:</label>
            <input type="text" name="producto" value="{{ $pedido->producto }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Cantidad:</label>
            <input type="number" name="cantidad" value="{{ $pedido->cantidad }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Total:</label>
            <input type="number" step="0.01" name="total" value="{{ $pedido->total }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Usuario:</label>
            <select name="id_usuario" class="form-control">
                @foreach($usuarios as $u)
                    <option value="{{ $u->id }}" {{ $pedido->id_usuario == $u->id ? 'selected' : '' }}>
                        {{ $u->nombre }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary">Actualizar</button>
    </form>
</div>
@endsection
