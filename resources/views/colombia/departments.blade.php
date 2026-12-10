<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Departamentos de Colombia - ADSO</title>
    <style>
        :root { --bg:#f6f7fb; --card:#fff; --text:#1f2937; --muted:#6b7280; --primary:#0f766e; --danger:#b91c1c; --border:#e5e7eb; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; background:var(--bg); color:var(--text); line-height:1.5; }
        .wrap { max-width: 1100px; margin: 32px auto; padding: 0 16px; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:12px; padding:24px; box-shadow:0 1px 2px rgba(0,0,0,.04); }
        h1 { margin:0 0 8px; font-size: 28px; }
        p.lead { margin:0 0 20px; color:var(--muted); }
        .meta { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:20px; color:var(--muted); font-size:14px; }
        .badge { display:inline-block; padding:4px 10px; border-radius:999px; background:#ecfeff; color:#155e75; font-size:12px; font-weight:600; }
        .alert { padding:14px 16px; border-radius:10px; background:#fef2f2; color:var(--danger); border:1px solid #fecaca; margin-bottom:16px; }
        table { width:100%; border-collapse: collapse; }
        th, td { padding:10px 12px; border-bottom:1px solid var(--border); text-align:left; vertical-align:top; }
        th { font-size:13px; color:var(--muted); text-transform:uppercase; letter-spacing:.04em; }
        tr:hover td { background:#fafafa; }
        .empty { padding:24px; text-align:center; color:var(--muted); border:1px dashed var(--border); border-radius:10px; }
        .footer { margin-top:18px; font-size:13px; color:var(--muted); }
        a { color:var(--primary); text-decoration:none; }
        a:hover { text-decoration:underline; }
        .topbar { margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="topbar"><a href="/">&larr; Volver al inicio</a></div>
        <div class="card">
            <span class="badge">Reto 1 - Consumo de API externa</span>
            <h1>Departamentos de Colombia</h1>
            <p class="lead">Información consultada desde una API pública configurada en el proyecto. Esta vista demuestra el consumo de un servicio externo usando un Service en Laravel.</p>

            <div class="meta">
                <div><strong>Fuente:</strong> API Colombia (configurada por <code>.env</code>)</div>
                <div><strong>Total mostrados:</strong> {{ is_array($departments) ? count($departments) : 0 }}</div>
            </div>

            @if(!empty($errorMessage))
                <div class="alert">
                    {{ $errorMessage }}
                </div>
            @endif

            @if(empty($errorMessage) && !empty($departments))
                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Región</th>
                                <th>Municipios</th>
                                <th>Población</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departments as $dept)
                                <tr>
                                    <td>{{ $dept['id'] ?? '-' }}</td>
                                    <td>{{ $dept['name'] ?? '-' }}</td>
                                    <td>{{ data_get($dept, 'region.name', $dept['regionId'] ?? '-') }}</td>
                                    <td>{{ $dept['municipalities'] ?? (isset($dept['cities']) ? count($dept['cities']) : '-') }}</td>
                                    <td>{{ isset($dept['population']) ? number_format((int) $dept['population'], 0, ',', '.') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif(empty($errorMessage))
                <div class="empty">No se encontraron departamentos para mostrar.</div>
            @endif

            <div class="footer">
                Nota: si la API externa no responde, la aplicación muestra un mensaje controlado sin romper la página.
            </div>
        </div>
    </div>
</body>
</html>
