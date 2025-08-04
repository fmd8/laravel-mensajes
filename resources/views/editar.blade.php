<!DOCTYPE html>
<html>
<head>
    <title>Editar mensaje</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f1f1;
            padding: 20px;
        }
        form {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
            max-width: 500px;
        }
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            border: none;
            background: #28a745;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

    <h1>Editar mensaje</h1>

    <form action="/editar/{{ $mensaje->id }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" name="nombre" value="{{ $mensaje->nombre }}" required>

        <label>Mensaje:</label>
        <textarea name="mensaje" required>{{ $mensaje->mensaje }}</textarea>

        <button type="submit">Guardar cambios</button>
    </form>

    <a href="/mensajes">← Volver a mensajes</a>

</body>
</html>
