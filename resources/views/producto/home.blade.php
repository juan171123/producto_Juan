<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    <h1>CATALOGO DE PRODUCTOS</h1>
    <!-- div para ahustar la forma en la que se ven los libros en toda la pantalla -->
    <div style="display:flex; flex-wrap; gap:20px;">

        @foreach($libros as $libro)
            <!-- div para acomodar el tamaño de los libros -->
            <div style="width:200px">
                <!-- nombre producto -->
                 <h3>
                    {{ $libro['volumeInfo']['title'] ?? 'Sin titulo' }}
                 </h3>
                 <!-- Autores de libro-->
                  <p>
                    {{ $libro ['volumeInfo']['autors'][0] ?? 'Sin autor'}}
                  </p>
                 <!--Imagen del producto -->
                 @if(isset($libro['volumeInfo']['imageLinks']['thumbnail']))
                    <img src="{{ $libro ['volumeInfo']['imageLinks']['thumbnail'] }}" alt="no hay">
                 @endif

            </div>


        @endforeach

    </div>
    
</body>
</html>