<!DOCTYPE html>
<html>
<head>
    <title>Mensajes recibidos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .mensaje {
            background: #fff;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 10px;
            box-shadow: 0 0 5px #ccc;
        }
        .fecha {
            font-size: 0.8em;
            color: #666;
        }
        .acciones {
            margin-top: 10px;
        }
        .acciones a {
            margin-right: 10px;
            text-decoration: none;
            color: #007BFF;
        }
        .acciones a:hover {
            text-decoration: underline;
        }
        .flash {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <h1>Mensajes recibidos</h1>

    @if(session('exito'))
        <div class="flash">
            {{ session('exito') }}
        </div>
    @endif

    @if($mensajes->isEmpty())
        <p>No hay mensajes todavía.</p>
    @else
        @foreach($mensajes as $m)
            <div class="mensaje">
                <strong>{{ $m->nombre }}:</strong> {{ $m->mensaje }}
                <div class="fecha">{{ $m->created_at->format('d/m/Y H:i') }}</div>
                <div class="acciones">
                    <a href="/editar/{{ $m->id }}">Editar</a>
                    <a href="/eliminar/{{ $m->id }}" onclick="return confirm('¿Estás seguro de eliminar este mensaje?')">Eliminar</a>
                </div>
            </div>
        @endforeach
    @endif

    <br>
    <a href="/formulario">← Volver al formulario</a>

</body>
</html>
