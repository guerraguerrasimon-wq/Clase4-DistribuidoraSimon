<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar chocolate - Distribuidora Simon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Delius&display=swap" rel="stylesheet">
    <style>
        :root { --white:#FFFFFF; --bg:#FFFCF8; --beige:#F6EFE7; --beige-2:#EDE3D6; --beige-3:#E3D5C3; --brown:#5C3A21; --brown-2:#7A4E2E; --text:#3E2A1C; --muted:#7A6A5C; --danger:#8B3A2E; }
        *{box-sizing:border-box;} body{margin:0;font-family:'Delius',cursive;background:var(--bg);color:var(--text);line-height:1.6;}
        a{color:inherit;text-decoration:none;} .container{width:min(900px,calc(100% - 48px));margin:0 auto;}
        .site-header{background:var(--white);border-bottom:1px solid var(--beige-3);} .nav-bar{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:18px 0;flex-wrap:wrap;}
        .brand{display:flex;align-items:center;gap:14px;} .brand-mark{width:46px;height:46px;border-radius:14px;background:var(--beige);border:1px solid var(--beige-3);color:var(--brown);display:flex;align-items:center;justify-content:center;font-size:22px;}
        .brand-name{font-size:22px;color:var(--brown);letter-spacing:1.5px;margin:0;line-height:1.1;} .brand-tag{margin:2px 0 0;font-size:13px;color:var(--muted);}
        .main{padding:36px 0 56px;} h1{margin:0 0 8px;font-size:34px;color:var(--brown);} .lead{margin:0 0 24px;color:var(--muted);}
        .card{background:var(--white);border:1px solid var(--beige-3);border-radius:20px;padding:28px;box-shadow:0 6px 20px rgba(92,58,33,0.06);}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:16px;} .field{margin-bottom:16px;} .field.full{grid-column:1 / -1;}
        label{display:block;margin-bottom:8px;color:var(--brown);font-size:15px;}
        input[type="text"],input[type="number"],select,textarea{width:100%;padding:13px 14px;border-radius:12px;border:1px solid #D9CABB;background:#FFFDFC;color:var(--text);font-family:'Delius',cursive;font-size:15px;}
        textarea{min-height:110px;resize:vertical;} input:focus,select:focus,textarea:focus{outline:none;border-color:#B89478;box-shadow:0 0 0 4px rgba(92,58,33,0.06);}
        .error{margin-top:6px;color:var(--danger);font-size:13px;} .hint{font-size:13px;color:var(--muted);margin-top:6px;}
        .actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:10px;}
        .btn{display:inline-flex;align-items:center;justify-content:center;padding:12px 20px;border-radius:999px;border:1px solid var(--brown);font-family:'Delius',cursive;font-size:15px;cursor:pointer;background:transparent;color:var(--brown);}
        .btn-primary{background:var(--brown);color:#fff;} .btn-primary:hover{background:var(--brown-2);} .btn:hover{background:var(--beige);}
        .check{display:flex;align-items:center;gap:10px;color:var(--muted);} .check input{width:18px;height:18px;accent-color:#5C3A21;}
        @media (max-width:700px){.container{width:min(900px,calc(100% - 32px));}.grid{grid-template-columns:1fr;} .field.full{grid-column:auto;}}
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="{{ route('catalogo') }}">
                <div class="brand-mark">&#9670;</div>
                <div>
                    <p class="brand-name">DISTRIBUIDORA SIMON</p>
                    <p class="brand-tag">Panel de administración</p>
                </div>
            </a>
            <a class="btn" href="{{ route('admin.chocolates.index') }}">Volver al listado</a>
        </div>
    </header>
    <main class="main">
        <div class="container">
            <h1>Editar chocolate</h1>
            <p class="lead">Actualiza la información del producto. Para poner stock en cero, establece la cantidad disponible en 0 (esto no elimina el producto).</p>

            <div class="card">
                <form method="POST" action="{{ route('admin.chocolates.update', $chocolate) }}">
                    @csrf
                    @method('PUT')
                    <div class="grid">
                        <div class="field full">
                            <label for="nombre">Nombre</label>
                            <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $chocolate->nombre) }}" required maxlength="255">
                            @error('nombre')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field full">
                            <label for="descripcion">Descripción</label>
                            <textarea id="descripcion" name="descripcion">{{ old('descripcion', $chocolate->descripcion) }}</textarea>
                            @error('descripcion')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="tipo">Tipo</label>
                            <select id="tipo" name="tipo" required>
                                @foreach (['negro' => 'Negro', 'blanco' => 'Blanco', 'con_leche' => 'Con leche'] as $val => $label)
                                    <option value="{{ $val }}" @selected(old('tipo', $chocolate->tipo) === $val)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('tipo')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="precio">Precio (COP)</label>
                            <input id="precio" name="precio" type="number" step="0.01" min="0.01" value="{{ old('precio', $chocolate->precio) }}" required>
                            @error('precio')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="porcentaje_cacao">Porcentaje de cacao</label>
                            <input id="porcentaje_cacao" name="porcentaje_cacao" type="number" min="0" max="100" value="{{ old('porcentaje_cacao', $chocolate->porcentaje_cacao) }}">
                            <p class="hint">Déjalo vacío si no aplica (ej. chocolate blanco).</p>
                            @error('porcentaje_cacao')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field">
                            <label for="cantidad_disponible">Cantidad disponible (stock)</label>
                            <input id="cantidad_disponible" name="cantidad_disponible" type="number" min="0" step="1" value="{{ old('cantidad_disponible', $chocolate->cantidad_disponible) }}" required>
                            <p class="hint">Puedes poner 0 para indicar sin stock (el producto sigue existiendo).</p>
                            @error('cantidad_disponible')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field full">
                            <label for="imagen">Imagen (ruta futura)</label>
                            <input id="imagen" name="imagen" type="text" value="{{ old('imagen', $chocolate->imagen) }}" maxlength="255" placeholder="images/chocolates/mi-foto.jpg">
                            <p class="hint">Deja vacío si no hay imagen (en la API se mostrará [FaltaImagen]). No uses [FaltaImagen] como ruta real.</p>
                            @error('imagen')<p class="error">{{ $message }}</p>@enderror
                        </div>
                        <div class="field full">
                            <label class="check" for="disponible">
                                <input type="hidden" name="disponible" value="0">
                                <input id="disponible" name="disponible" type="checkbox" value="1" @checked(old('disponible', $chocolate->disponible))>
                                <span>Producto disponible en catálogo</span>
                            </label>
                            @error('disponible')<p class="error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Guardar cambios</button>
                        <a class="btn" href="{{ route('admin.chocolates.index') }}">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
