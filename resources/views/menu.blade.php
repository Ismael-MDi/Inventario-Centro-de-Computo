<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario Centro de Cómputo</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; color: white; padding: 15px; text-align: center; font-size: 20px; font-weight: bold; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; text-align: center; }
        h1 { color: #2c3e50; margin-bottom: 30px; }
        .menu-grid { display: block; margin-top: 20px; }
        .menu-card { background: white; padding: 25px; margin: 15px auto; width: 80%; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-decoration: none; color: #2c3e50; font-size: 18px; font-weight: bold; display: block; transition: 0.3s; border-left: 5px solid #3498db; }
        .menu-card:hover { transform: translateY(-3px); box-shadow: 0 6px 12px rgba(0,0,0,0.15); background-color: #ecf0f1; }
        .footer { margin-top: 50px; font-size: 12px; color: #7f8c8d; }
    </style>
</head>
<body>
    <div class="navbar">Centro de Cómputo - Panel de Control</div>
    <div class="container">
        <h1>Sistema de Inventario y Soporte</h1>
        <div class="menu-grid">
            <a href="{{ route('ubicaciones.index') }}" class="menu-card">📍 Gestionar Ubicaciones (Áreas del Centro)</a> 
            <a href="{{ route('equipos.index') }}" class="menu-card">💻 Registrar y Listar Equipos (Hardware)</a> 
            <a href="{{ route('mantenimientos.index') }}" class="menu-card">🛠️ Bitácora de Mantenimientos (Servicios)</a> 
        </div>
        <div class="footer">Examen Tema III - Ingeniería en Informática</div> 
    </div>
</body>
</html>