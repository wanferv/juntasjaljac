<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error de Validación</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/css/tabler.min.css" rel="stylesheet"/>
    <style>
        body {
            background-color: #f4f6fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-card {
            max-width: 400px;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: white;
            text-align: center;
            padding: 40px 20px;
        }
        .icon-error {
            color: #d63939;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-ban icon-error" width="80" height="80" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
           <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
           <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
           <path d="M5.7 5.7l12.6 12.6"></path>
        </svg>
        <h2>Error de Validación</h2>
        <p class="text-muted">{{ $mensaje ?? 'No se pudo verificar la credencial.' }}</p>
        <a href="/" class="btn btn-primary mt-3">Ir al Inicio</a>
    </div>
</body>
</html>