<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Hardware</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin-bottom: 30px; }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #34495e; }
        input, select, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        button { background-color: #3498db; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; }
        button:hover { background-color: #2980b9; }
        .alert { background-color: #e74c3c; color: white; padding: 15px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        .alert a { color: white; text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); font-size: 14px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #edf2f7; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f8fafc; }
        .status { padding: 4px 8px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .disponible { background-color: #2ecc71; color: white; }
        .mantenimiento { background-color: #f1c40f; color: #333; }
    </style>
</head>
<body>
    <a href="/" class="btn-back">⬅️ Volver al Menú Principal</a>
    
    <div class="card">
        <h2>💻 Registrar Equipo (Hardware)</h2>
        
        @if($ubicaciones->isEmpty())
            <div class="alert">
                ⚠️ ¡ERROR DE CONFIGURACIÓN! No puedes registrar equipos porque no existe ninguna ubicación creada. 
                <a href="{{ route('ubicaciones.index') }}">Haz clic aquí para crear tu primera área.</a>
            </div>
        @else
            <form action="{{ route('equipos.store') }}" method="POST">
                @csrf
                <label>Tipo de Equipo:</label>
                <select name="tipo_equipo" required>
                    <option value="CPU">CPU</option>
                    <option value="Laptop">Laptop</option>
                    <option value="Monitor">Monitor</option>
                    <option value="Impresora">Impresora</option>
                </select>

                <label>Número de Serie (Único):</label>
                <input type="text" name="num_serie" required>

                <label>Marca:</label>
                <input type="text" name="marca" required>

                <label>Modelo:</label>
                <input type="text" name="modelo" required>

                <label>Características Técnicas:</label>
                <textarea name="caracteristicas" rows="2" placeholder="Ej. 16GB RAM, 512GB SSD, Core i5" required></textarea>

                <label>Estado Inicial:</label>
                <select name="estado" required>
                    <option value="Disponible">Disponible</option>
                    <option value="En uso">En uso</option>
                    <option value="En mantenimiento">En mantenimiento</option>
                    <option value="Dado de baja">Dado de baja</option>
                </select>

                <label>📍 Asignar a Ubicación (Área):</label>
                <select name="ubicacion_id" required>
                    @foreach($ubicaciones as $ubicacion)
                        <option value="{{ $ubicacion->id_ubicacion }}">{{ $ubicacion->nombre_area }}</option>
                    @endforeach
                </select>

                <button type="submit">Guardar Equipo</button>
            </form>
        @endif
    </div>

    <h2>Equipos en Inventario</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>S/N</th>
                <th>Marca/Modelo</th>
                <th>Ubicación Actual</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipos as $equipo)
            <tr>
                <td>{{ $equipo->id_equipo }}</td>
                <td>{{ $equipo->tipo_equipo }}</td>
                <td><code>{{ $equipo->num_serie }}</code></td>
                <td>{{ $equipo->marca }} {{ $equipo->modelo }}</td>
                <td><strong>{{ $equipo->ubicacion->nombre_area ?? 'Sin asignar' }}</strong></td>
                <td><span class="status {{ $equipo->estado == 'Disponible' ? 'disponible' : 'mantenimiento' }}">{{ $equipo->estado }}</span></td>
                <td>
                    <form action="{{ route('equipos.destroy', $equipo->id_equipo) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este equipo?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background-color: #e74c3c; padding: 5px 10px; width: auto; font-size: 12px;">🗑️ Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>