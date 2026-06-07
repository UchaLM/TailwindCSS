<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Laboratorio</title>
    <style>
        body { font-family: sans-serif; max-width: 800px; margin: 2rem auto; padding: 0 1rem; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 2rem; }
        th, td { padding: 0.5rem; text-align: left; border-bottom: 1px solid #ddd; }
        form { background: #f4f4f4; padding: 1rem; border-radius: 5px; }
        .field { margin-bottom: 1rem; }
        label { display: block; font-weight: bold; }
        input, textarea { width: 100%; padding: 0.5rem; border: 1px solid #ccc; border-radius: 3px; }
        button { background: #007bff; color: white; padding: 0.5rem 1rem; border: none; border-radius: 3px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .empty-msg { color: #666; font-style: italic; }
    </style>
</head>
<body>
    <h1>💻 Gestión de Equipos de Laboratorio</h1>
    
    <h3>Inventario Actual</h3>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Nº de Serie</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->nombre }}</td>
                    <td>{{ $equipo->numero_serie }}</td>
                    <td>{{ $equipo->descripcion }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="empty-msg">No hay equipos registrados en el sistema.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <h3>Registrar Nuevo Hardware</h3>
    <form action="{{ route('equipos.store') }}" method="POST">
        @csrf
        <div class="field">
            <label for="nombre">Nombre o Tipo (ej: Monitor, Teclado):</label>
            <input type="text" id="nombre" name="nombre" required maxlength="80" placeholder="Ej: Monitor LED 24">
        </div>
        <div class="field">
            <label for="numero_serie">Número de Serie Escolar:</label>
            <input type="text" id="numero_serie" name="numero_serie" required placeholder="Ej: ABC-12345">
        </div>
        <div class="field">
            <label for="descripcion">Observaciones de Hardware:</label>
            <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles del estado o especificaciones..."></textarea>
        </div>
        <button type="submit">Guardar en Base de Datos</button>
    </form>
</body>
</html>
