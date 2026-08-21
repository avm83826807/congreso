<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ponentes</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body>

    <div class="container mt-5">

        <h1 class="mb-4">Listado de ponentes</h1>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-striped">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>Biografía</th>
                    <th>Acción</th>
                </tr>
            </thead>

            <tbody>
                @foreach($ponentes as $p)
                    <tr>
                        <td>{{ $p->nombre }}</td>
                        <td>{{ $p->especialidad }}</td>
                        <td>{{ $p->biografia }}</td>

                        <td>
                            <form
                                action="{{ route('ponentes.destroy', $p->id) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar a este ponente?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="btn btn-sm btn-danger">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr class="my-4">

        <!-- Formulario para crear ponente -->
        <form action="{{ route('ponentes.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-4">
                    <input
                        type="text"
                        name="nombre"
                        class="form-control"
                        placeholder="Nombre"
                        required>
                </div>

                <div class="col-md-4">
                    <input
                        type="text"
                        name="especialidad"
                        class="form-control"
                        placeholder="Especialidad">
                </div>

                <div class="col-md-4">
                    <input
                        type="text"
                        name="biografia"
                        class="form-control"
                        placeholder="Biografía">
                </div>

                <div class="col-12">
                    <button
                        type="submit"
                        class="btn btn-primary">
                        Agregar ponente
                    </button>
                </div>

            </div>
        </form>

    </div>

</body>
</html>