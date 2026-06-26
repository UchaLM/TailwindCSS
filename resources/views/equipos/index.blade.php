<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Laboratorio</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white">
    <div class="max-w-5xl mx-auto p-4 md:p-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800">💻 Gestión de Equipos de Laboratorio</h1>
        
        <h3 class="text-xl font-semibold mb-4 text-gray-700">Inventario Actual</h3>
        
        <!-- Estructura base recomendada para el contenedor principal -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6 bg-gray-50">
            {{-- El bucle @forelse de los equipos debe ejecutarse aquí dentro --}}
            @forelse($equipos as $equipo)
                <div class="bg-white rounded-xl shadow-md border border-gray-100 transition hover:shadow-lg overflow-hidden">
                    <img src="{{ $equipo->imagen_url ?? 'https://via.placeholder.com/600x400?text=Hardware' }}" alt="Imagen de {{ $equipo->nombre }}" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <h4 class="text-lg font-bold text-gray-800">{{ $equipo->nombre }}</h4>
                            <span class="bg-blue-50 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $equipo->aula ?? 'Aula' }}</span>
                        </div>
                        <p class="text-sm text-gray-500 mb-3">Patrimonio: {{ $equipo->numero_serie }}</p>
                        <p class="text-sm text-gray-600">{{ $equipo->descripcion }}</p>
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center text-gray-500 italic p-6">
                    No hay equipos registrados en el sistema.
                </div>
            @endforelse
        </div>

        <hr class="my-8 border-gray-200">

        <h3 class="text-xl font-semibold mb-4 text-gray-700">Registrar Nuevo Hardware</h3>
        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="nombre" class="block font-semibold mb-1 text-gray-700">Nombre o Tipo (ej: Monitor, Teclado):</label>
                <input type="text" id="nombre" name="nombre" required maxlength="80" placeholder="Ej: Monitor LED 24" class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
            </div>
            <div class="mb-4">
                <label for="numero_serie" class="block font-semibold mb-1 text-gray-700">Número de Serie Escolar:</label>
                <input type="text" id="numero_serie" name="numero_serie" required placeholder="Ej: ABC-12345" class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">
            </div>
            <div class="mb-4">
                <label for="descripcion" class="block font-semibold mb-1 text-gray-700">Observaciones de Hardware:</label>
                <textarea id="descripcion" name="descripcion" rows="3" placeholder="Detalles del estado o especificaciones..." class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"></textarea>
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition">Guardar en Base de Datos</button>
        </form>
    </div>
</body>
</html>
