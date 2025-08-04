<!DOCTYPE html>
<html>
<head>
    <title>Formulario en Laravel</title>
</head>
<body>
    <h1>Formulario de contacto</h1>
    @if (session('exito'))
    <div style="color: green; font-weight: bold;">
        {{ session('exito') }}
    </div>
@endif

    <form action="/guardar-mensaje" method="POST">
        @csrf
        <label for="nombre">Nombre:</label>
        <input type="text" name="nombre" id="nombre" required>
        <br><br>
        <label for="mensaje">Mensaje:</label>
        <textarea name="mensaje" id="mensaje" required></textarea>
        <br><br>
        <button type="submit">Enviar</button>
    </form>
</body>
</html>

