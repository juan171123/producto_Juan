@if(session('success'))

    <div id="alert" class="alert alert-success alert-dismissible d-flex align-items-center fade show">
        <i class="fa-solid fa-circle-check"></i>    
        <strong class="mx-2">¡Éxito!</strong>{{ session('success') }}
        <button type="buton" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <script>
        setTimeout(function(){
            //declarar variable para obtener el elemento de alerta
            let alerta = document.getElementById('alert')

            //validar si la alerta existe
            if(alerta){
                //quitar la clase show de listado de clases en el elemento
                alerta.classList.remove('show');
                //agregar animacion
                alerta.classList.add('fade');
                //eliminar el elemento del documento(DOM)
                setTimeout(() => alerta.remove(), 500);
            }
        }, 3000)
    </script>

@endif




