<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edicion</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
    <h1>EDITAR PRODUCTO: {{ $producto->nombre }}</h1>

    <form action="{{ route('productos.update', $producto) }}" method="POST">
    <!--indicar el uso de metodo de actualizacion (PUT) -->
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $producto->nombre }}" placeholder="Nombre" class="form-control">
    <input type="number" name="cantidad" value="{{ $producto->cantidad }}" placeholder="Cantidad" class="form-control">
    <input type="text" name="categoria" value="{{ $producto->categoria }}" placeholder="Categoria" class="form-control">
    <input type="number" name="descuento" value="{{ $producto->descuento }}" placeholder="Descuento" class="form-control">
    <input type="number" name="precio" value="{{ $producto->precio }}" placeholder="Precio" class="form-control">
    <br><br>
    <button type="submit" class="btn btn-success"><i class="fa-solid fa-pen-to-square"></i> Guardar</button>
    </form>

    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('productos.index') }}">
            <button class="btn btn-danger"><i class="fa-solid fa-arrow-rotate-right"></i> Volver</button>
        </a>
    </div>

    @endsection
</body>
</html>