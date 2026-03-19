<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- USO DE BOOTSRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- USO DE BOOTSRAP Javascript -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- USO DE FontAwesome -->
    <script src="https://kit.fontawesome.com/229ca0cd03.js" crossorigin="anonymous"></script>

</head>
<body>+
    

    <div class="container p-5 my-5 border">
        <!-- USO DE yield para manejar el contenido del archivo -->
        @yield('content')

    </div>
    
</body>
</html>