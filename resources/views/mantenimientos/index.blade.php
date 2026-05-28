<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bitácora de Mantenimientos</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin-bottom: 30px; }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #34495e; }
        input, select, textarea { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        button { background-color: #e67e22; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; }
        button:hover { background-color: #d35400; }
        .alert { background-color: #7f8c8d; color: white; padding: 15px; border-radius: 4px; margin-bottom: 15px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); font-size: 14px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #edf2f7; }
        th { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>
    <a href="/" class="btn-back">⬅️ Volver al Menú Principal</a>
    
    <div class="card">
        <h2>🛠️ Registrar Reporte de Mantenimiento</h2>
        
        @if($equipos->isEmpty())
            <div class="alert">
                ℹ️ No hay equipos registrados para darles mantenimiento técnico todavía.
            </div>
        @else
            <form action="{{ route('mantenimientos.store') }}" method="POST">
                @csrf
                <label>💻 Seleccionar Equipo Afectado:</label>
                <select name="id_equipo" required> [cite: 76]
                    @foreach($equipos as $equipo)
                        <option value="{{ $equipo->id_equipo }}">{{ $equipo->tipo_equipo }} - {{ $equipo->marca }} (S/N: {{ $equipo->num_serie }})</option> [cite: 59, 60, 61, 62]
                    @endforeach
                </select>

                <label>Tipo de Servicio:</label>
                <select name="tipo_mantenimiento" required> 
                    <option value="Preventivo">Preventivo</option>
                    <option value="Correctivo">Correctivo</option>
                </select>

                <label>Descripción del Problema/Falla:</label>
                <textarea name="descripcion_falla" rows="2" placeholder="Describa los síntomas del equipo..." required></textarea> 

                <label>Acciones Realizadas:</label>
                <textarea name="acciones_realizadas" rows="2" placeholder="Ej. Limpieza general, cambio de pasta térmica, formateo..." required></textarea> 

                <label>Fecha de Servicio:</label>
                <input type="date" name="fecha_mantenimiento" value="{{ date('Y-m-d') }}" required> 

                <button type="submit">Guardar Reporte</button>
            </form>
        @endif
    </div>

    <h2>Historial Técnico (Bitácora)</h2>
    <table>
        <thead>
            <tr>
                <th>ID Reporte</th>
                <th>Equipo</th>
                <th>Tipo</th>
                <th>Falla detectada</th>
                <th>Solución aplicada</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mantenimientos as $mantenimiento)
            <tr>
                <td>{{ $mantenimiento->id_mantenimiento }}</td> 
                <td>{{ $mantenimiento->equipo->tipo_equipo ?? 'Desconocido' }} (S/N: {{ $mantenimiento->equipo->num_serie ?? 'N/A' }})</td> 
                <td><strong>{{ $mantenimiento->tipo_mantenimiento }}</strong></td> 
                <td>{{ $mantenimiento->descripcion_falla }}</td> 
                <td>{{ $mantenimiento->acciones_realizadas }}</td> 
                <td>{{ $mantenimiento->fecha_mantenimiento }}</td> 
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>