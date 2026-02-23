<html lang="es">
    <head>
        <title>@yield("title", "Inicio")</title>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @vite(
        [
        'resources/sass/app.scss',
        'resources/js/app.js'
        ])
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col">
                    <nav class="navbar navbar-expand-lg bg-body-tertiary">
                        <div class="container-fluid">
                            <a class="navbar-brand" href="#">El Pato Negro</a>
                            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                                <span class="navbar-toggler-icon"></span>
                            </button>
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                                    <li class="nav-item">
                                        <a class="nav-link active" aria-current="page" href="#">Home</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("clientes.index")}}">Clientes</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("costos-indirectos.index")}}">Costos Indirectos</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("materias-primas.index")}}">Materias Primas</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("manos-obra.index")}}">Manos Obra</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("productos.index")}}">Productos</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("presupuestos.index")}}">Presupuestos</a>
                                    </li>
                                    <li class="nav-item">                                        
                                        <a class="nav-link" href="{{route("parametros.index")}}">Parámetros</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>


            <div class="row">
                <div class="col">
                    <main>
                        @yield("contenido")
                    </main>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <footer>
                        @section("footer")
                        <p>Copyright UCSE 2025</p>
                        @show
                    </footer>
                </div>
            </div>



        </div>

    </body>
</html>