<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrar Chocolates - Distribuidora Simon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Delius&display=swap" rel="stylesheet">
    <style>
        :root { --white:#FFFFFF; --bg:#FFFCF8; --beige:#F6EFE7; --beige-2:#EDE3D6; --beige-3:#E3D5C3; --brown:#5C3A21; --brown-2:#7A4E2E; --text:#3E2A1C; --muted:#7A6A5C; --danger:#8B3A2E; --danger-bg:#FBF1EF; --danger-border:#EBCDC8; --ok-bg:#F3F8F1; --ok-border:#D6E5CF; --ok:#4E6A3D; }
        *{box-sizing:border-box;} body{margin:0;font-family:'Delius',cursive;background:var(--bg);color:var(--text);line-height:1.6;}
        a{color:inherit;text-decoration:none;} .container{width:min(1180px,calc(100% - 48px));margin:0 auto;}
        .site-header{background:var(--white);border-bottom:1px solid var(--beige-3);} .nav-bar{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:18px 0;flex-wrap:wrap;}
        .brand{display:flex;align-items:center;gap:14px;} .brand-mark{width:46px;height:46px;border-radius:14px;background:var(--beige);border:1px solid var(--beige-3);color:var(--brown);display:flex;align-items:center;justify-content:center;font-size:22px;}
        .brand-name{font-size:22px;color:var(--brown);letter-spacing:1.5px;margin:0;line-height:1.1;} .brand-tag{margin:2px 0 0;font-size:13px;color:var(--muted);}
        .nav-links{display:flex;gap:14px;align-items:center;flex-wrap:wrap;}
        .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 18px;border-radius:999px;border:1px solid var(--brown);font-family:'Delius',cursive;font-size:14px;cursor:pointer;background:transparent;color:var(--brown);}
        .btn:hover{background:var(--beige);} .btn-primary{background:var(--brown);color:#fff;} .btn-primary:hover{background:var(--brown-2);}
        .btn-danger{border-color:#A14A3C;color:#A14A3C;background:#fff;} .btn-danger:hover{background:var(--danger-bg);}
        .main{padding:36px 0 56px;} h1{margin:0 0 8px;font-size:36px;color:var(--brown);} .lead{margin:0 0 24px;color:var(--muted);}
        .alert{padding:12px 14px;border-radius:12px;margin-bottom:18px;font-size:14px;} .alert-ok{background:var(--ok-bg);border:1px solid var(--ok-border);color:var(--ok);} .alert-err{background:var(--danger-bg);border:1px solid var(--danger-border);color:var(--danger);}
        .card{background:var(--white);border:1px solid var(--beige-3);border-radius:20px;padding:20px;box-shadow:0 6px 20px rgba(92,58,33,0.06);overflow-x:auto;}
        table{width:100%;border-collapse:collapse;min-width:860px;} th,td{padding:12px 10px;border-bottom:1px solid var(--beige-2);text-align:left;vertical-align:middle;font-size:14px;}
        th{color:var(--brown);font-size:13px;} .muted{color:var(--muted);} .actions{display:flex;gap:8px;flex-wrap:wrap;}
        .badge{display:inline-block;padding:5px 10px;border-radius:999px;background:var(--beige);border:1px solid var(--beige-3);font-size:12px;color:var(--brown);}
        .footer{padding:20px 0 30px;color:#8A7A6A;font-size:13px;} .footer-inner{border-top:1px solid var(--beige-3);padding-top:18px;display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;}
        .inline{display:inline;} .logout-form{margin:0;display:inline-flex;}
        /* modal */
        .modal{position:fixed;inset:0;background:rgba(62,42,28,0.35);display:none;align-items:center;justify-content:center;padding:20px;z-index:50;}
        .modal.show{display:flex;} .modal-card{background:#fff;border:1px solid var(--beige-3);border-radius:20px;max-width:520px;width:100%;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,0.12);}
        .modal-card h2{margin:0 0 10px;color:var(--brown);font-size:26px;} .modal-card p{margin:0 0 18px;color:var(--muted);} .modal-actions{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;}
        @media (max-width:700px){.container{width:min(1180px,calc(100% - 32px));} h1{font-size:30px;} .modal-actions .btn{width:100%;}}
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
            <nav class="nav-links">
                <a class="btn" href="{{ route('catalogo') }}">Ver catálogo</a>
                <span class="muted">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="logout-form">
                    @csrf
                    <button type="submit" class="btn">Cerrar sesión</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="main">
        <div class="container">
            <h1>Inventario de chocolates</h1>
            <p class="lead">Administra los productos del catálogo. Puedes editar la cantidad disponible o eliminar un producto de forma definitiva.</p>

            @if (session('status'))
                <div class="alert alert-ok">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-err">{{ session('error') }}</div>
            @endif

            <div class="card">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Disponible</th>
                            <th>Imagen</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($chocolates as $chocolate)
                            <tr>
                                <td>{{ $chocolate->id }}</td>
                                <td>{{ $chocolate->nombre }}</td>
                                <td><span class="badge">{{ $chocolate->tipo }}</span></td>
                                <td>${{ number_format((float) $chocolate->precio, 0, ',', '.') }}</td>
                                <td>{{ $chocolate->cantidad_disponible }}</td>
                                <td>{{ $chocolate->disponible ? 'Sí' : 'No' }}</td>
                                <td class="muted">{{ $chocolate->imagen ?: '[FaltaImagen]' }}</td>
                                <td>
                                    <div class="actions">
                                        <a class="btn" href="{{ route('admin.chocolates.edit', $chocolate) }}">Editar / Stock</a>
                                        <button
                                            type="button"
                                            class="btn btn-danger js-delete"
                                            data-action="{{ route('admin.chocolates.destroy', $chocolate) }}"
                                            data-name="{{ $chocolate->nombre }}"
                                        >Eliminar</button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="muted">No hay chocolates registrados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px;">
                {{ $chocolates->links() }}
            </div>
        </div>
    </main>

    <div class="modal" id="deleteModal" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="deleteTitle">
            <h2 id="deleteTitle">Confirmar eliminación</h2>
            <p id="deleteMessage">¿Estás seguro de que deseas eliminar este producto? Esta acción es permanente y no se puede deshacer.</p>
            <form id="deleteForm" method="POST" action="">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn" id="cancelDelete">Cancelar</button>
                    <button type="submit" class="btn btn-danger">Eliminar definitivamente</button>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} Distribuidora Simon.</span>
            <span>Gestión de inventario</span>
        </div>
    </footer>

    <script>
        (function () {
            const modal = document.getElementById('deleteModal');
            const form = document.getElementById('deleteForm');
            const msg = document.getElementById('deleteMessage');
            const cancel = document.getElementById('cancelDelete');
            function closeModal() { modal.classList.remove('show'); modal.setAttribute('aria-hidden', 'true'); form.action = ''; }
            document.querySelectorAll('.js-delete').forEach(btn => {
                btn.addEventListener('click', function () {
                    const name = this.dataset.name || 'este producto';
                    form.action = this.dataset.action;
                    msg.textContent = '¿Estás seguro de que deseas eliminar "' + name + '"? Esta acción es permanente y eliminará el producto definitivamente de la base de datos.';
                    modal.classList.add('show');
                    modal.setAttribute('aria-hidden', 'false');
                });
            });
            cancel.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) { if (e.target === modal) closeModal(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeModal(); });
        })();
    </script>
</body>
</html>
