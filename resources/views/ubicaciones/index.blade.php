<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Ubicaciones</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px; color: #333; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3498db; font-weight: bold; }
        .card { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin-bottom: 30px; }
        h2 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #ecf0f1; padding-bottom: 10px; }
        label { font-weight: bold; display: block; margin-bottom: 5px; color: #34495e; }
        input { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #bdc3c7; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #2ecc71; color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; width: 100%; }
        button:hover { background-color: #27ae60; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #edf2f7; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f8fafc; }
    </style>
</head>
<body>
    <a href="/" class="btn-back">⬅️ Volver al Menú Principal</a>
    
    <div class="card">
        <h2>📍 Registrar Ubicación (Área)</h2>
        <form action="{{ route('ubicaciones.store') }}" method="POST">
            @csrf
            <label>Nombre del Área:</label>
            <input type="text" name="nombre_area" placeholder="Ej. Sala A, Laboratorio de Redes" required>
            
            <label>Capacidad Máxima de Equipos:</label>
            <input type="number" name="capacidad" placeholder="Ej. 25" required> 
            
            <button type="submit">Guardar Ubicación</button>
        </form>
    </div>

    <h2>Áreas Registradas</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Área</th>
                <th>Capacidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ubicaciones as $ubicacion)
            <tr>
                <td>{{ $ubicacion->id_ubicacion }}</td> 
                <td><strong>{{ $ubicacion->nombre_area }}</strong></td> 
                <td>{{ $ubicacion->capacidad }} equipos</td> 
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>