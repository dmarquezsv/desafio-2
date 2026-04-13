<!DOCTYPE html>
<html>

<head>
    <title>Lista de Personas</title>
</head>

<body>
    <h1>Personas</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('personas.create') }}">Nueva Persona</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Email</th>
                <th>Edad</th>
                <th>Foto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($personas as $persona)
                <tr>
                    <td>{{ $persona['id'] }}</td>
                    <td>{{ $persona['names'] }}</td>
                    <td>{{ $persona['lastnames'] }}</td>
                    <td>{{ $persona['email'] }}</td>
                    <td>{{ $persona['years'] }}</td>
                    <td>
                        @if (!empty($persona['phote']))
                            <img src="{{ asset('storage/' . $persona['phote']) }}" width="80">
                        @else
                            Sin imagen
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('personas.edit', $persona['id']) }}">Editar</a>

                        <form action="{{ route('personas.destroy', $persona['id']) }}" method="POST"
                            style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Deseas eliminar esta persona?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
