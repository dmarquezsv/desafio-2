<!DOCTYPE html>
<html>
<head>
    <title>Editar Persona</title>
</head>
<body>
    <h1>Editar Persona</h1>

    @if($errors->any())
        <div style="color:red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('personas.update', $persona['id']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nombres:</label>
        <input type="text" name="nombres" value="{{ $persona['names'] }}"><br><br>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" value="{{ $persona['lastnames'] }}"><br><br>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $persona['email'] }}"><br><br>

        <label>Edad:</label>
        <input type="number" name="edad" value="{{ $persona['years'] }}"><br><br>

        <label>Imagen actual:</label><br>
        @if(!empty($persona['phote']))
            <img src="{{ asset('storage/' . $persona['phote']) }}" width="100"><br><br>
        @else
            <p>Sin imagen</p>
        @endif

        <label>Nueva foto:</label>
        <input type="file" name="phote"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <a href="{{ route('personas.index') }}">Volver</a>
</body>
</html>