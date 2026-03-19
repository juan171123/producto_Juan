<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insertar</title>
</head>
<body>

     @extends('layouts.app')

    @section('content')

    <h1>Insertar Producto</h1>

    <form action="{{route('productos.store')}}" method="POST">
        <!-- indicar token de seguridad de laravel -->
        @csrf

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
            <i class="fa-solid fa-wine-bottle"></i>
            </span>
            <input type="text" name="nombre" placeholder="Nombre de Producto" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
            <i class="fa-solid fa-puzzle-piece"></i>
            </span>
            <input type="number" name="cantidad" placeholder="Cantidad" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
            <i class="fa-solid fa-layer-group"></i>
            </span>
            <input type="text" name="categoria" placeholder="Categoria" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
            <i class="fa-solid fa-percent"></i>
            </span>
            <input type="number" name="descuento" placeholder="Descuento" class="form-control">
        </div>

        <div class="input-group mb-3">
            <span class="input-group-text" id="basic-addon1">
            <i class="fa-solid fa-dollar-sign"></i>
            </span>
            <input type="number" name="precio" placeholder="Precio" class="form-control">
        </div>

            <button class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i></button>
        </div>
 

    </form>

    @endsection
    
</body>

</html>