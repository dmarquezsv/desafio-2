<!DOCTYPE html>
<html>

<head>
    <title>Crear Persona</title>
</head>

<body>
    <h1>Crear Persona</h1>

    <form action="{{ route('personas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nombres:</label>
        <input type="text" name="nombres"><br><br>

        <label>Apellidos:</label>
        <input type="text" name="apellidos"><br><br>

        <label>Email:</label>
        <input type="email" name="email"><br><br>

        <label>Edad:</label>
        <input type="number" name="edad"><br><br>

        <label>Foto:</label>
        <input type="file" name="phote"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <a href="{{ route('personas.index') }}">Volver</a>
</body>

</html>
