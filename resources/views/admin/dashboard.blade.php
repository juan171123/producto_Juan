<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administrador</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')

        <h1>PANEL DE ADMINISTRADOR</h1>
        <br>
        <a href="{{ route('registro') }}" class="btn btn-primary mb-3">
                Registrar un nuevo usario <i class="fa-solid fa-users-gear"></i>
            </a>





    @endsection
    
</body>
</html>