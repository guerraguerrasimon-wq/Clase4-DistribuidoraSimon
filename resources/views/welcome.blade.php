<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Distribuidora Simon - CatÃƒÆ’Ã‚Â¡logo de Chocolates</title>
    <meta name="description" content="Distribuidora Simon - Chocolates seleccionados con calidad y sabor. CatÃƒÆ’Ã‚Â¡logo de chocolate negro, blanco y con leche.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Delius&display=swap" rel="stylesheet">
    <style>
        :root {
            --white: #FFFFFF;
            --bg: #FFFCF8;
            --beige: #F6EFE7;
            --beige-2: #EDE3D6;
            --beige-3: #E3D5C3;
            --brown: #5C3A21;
            --brown-2: #7A4E2E;
            --brown-soft: #8B5E3C;
            --text: #3E2A1C;
            --muted: #7A6A5C;
            --radius: 16px;
            --shadow: 0 6px 20px rgba(92, 58, 33, 0.08);
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Delius', cursive;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1180px, calc(100% - 48px)); margin: 0 auto; }

        /* Header */
        .site-header {
            background: var(--white);
            border-bottom: 1px solid var(--beige-3);
            position: sticky;
            top: 0;
            z-index: 20;
        }
        .nav-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 18px 0;
            flex-wrap: wrap;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .brand-mark {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--beige);
            border: 1px solid var(--beige-3);
            color: var(--brown);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 22px;
            color: var(--brown);
            letter-spacing: 1.5px;
            line-height: 1.1;
            margin: 0;
        }
        .brand-tag {
            margin: 2px 0 0;
            font-size: 13px;
            color: var(--muted);
            letter-spacing: 0.5px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 10px 20px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: var(--brown);
            font-size: 15px;
            padding: 8px 4px;
            border-bottom: 2px solid transparent;
            transition: border-color .2s ease, color .2s ease;
        }
        .nav-links a:hover {
            border-color: var(--beige-3);
            color: var(--brown-2);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 999px;
            border: 1px solid var(--brown);
            font-family: 'Delius', cursive;
            font-size: 15px;
            cursor: pointer;
            transition: transform .15s ease, background .2s ease, color .2s ease;
            white-space: nowrap;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: var(--brown);
            color: var(--white);
        }
        .btn-primary:hover { background: var(--brown-2); }
        .btn-outline {
            background: transparent;
            color: var(--brown);
        }
        .btn-outline:hover { background: var(--beige); }
        .user-label {
            color: var(--muted);
            font-size: 14px;
            padding: 8px 4px;
        }
        .logout-form { margin: 0; display: inline-flex; }

        /* Hero */
        .hero {
            padding: 56px 0 28px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 32px;
            align-items: center;
        }
        .eyebrow {
            display: inline-block;
            background: var(--beige);
            color: var(--brown);
            border: 1px solid var(--beige-3);
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 14px;
            margin-bottom: 18px;
        }
        .hero h1 {
            font-size: clamp(34px, 5vw, 54px);
            line-height: 1.15;
            color: var(--brown);
            margin: 0 0 18px;
        }
        .hero p.lead {
            font-size: 18px;
            color: var(--muted);
            margin: 0 0 28px;
            max-width: 640px;
        }
        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            align-items: center;
        }
        .hero-card {
            background: var(--beige);
            border: 1px solid var(--beige-3);
            border-radius: 24px;
            padding: 32px;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: var(--shadow);
        }
        .hero-card .big {
            font-size: 28px;
            color: var(--brown);
            margin: 0 0 12px;
            line-height: 1.3;
        }
        .hero-card p {
            margin: 0;
            color: var(--muted);
            font-size: 16px;
        }
        .hero-stats {
            display: flex;
            gap: 18px;
            margin-top: 26px;
            flex-wrap: wrap;
        }
        .stat {
            background: var(--white);
            border: 1px solid var(--beige-3);
            border-radius: 14px;
            padding: 12px 18px;
            min-width: 120px;
        }
        .stat strong {
            display: block;
            color: var(--brown);
            font-size: 20px;
        }
        .stat span { color: var(--muted); font-size: 13px; }

        /* Section */
        .section { padding: 40px 0; }
        .section-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .section-header h2 {
            margin: 0 0 8px;
            font-size: clamp(28px, 4vw, 40px);
            color: var(--brown);
        }
        .section-header p {
            margin: 0;
            color: var(--muted);
            max-width: 640px;
            font-size: 16px;
        }
        .section-note {
            color: var(--brown-soft);
            font-size: 14px;
            background: var(--beige);
            border: 1px solid var(--beige-3);
            padding: 10px 16px;
            border-radius: 12px;
        }

        /* Catalog grid */
        .catalog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 28px;
        }
        .product-card {
            background: var(--white);
            border: 1px solid var(--beige-3);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            transition: transform .18s ease;
        }
        .product-card:hover { transform: translateY(-3px); }
        .product-image {
            background: var(--beige);
            border-bottom: 1px solid var(--beige-3);
            aspect-ratio: 4 / 3.6;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
        }
        .image-placeholder {
            width: 100%;
            height: 100%;
            border: 2px dashed #D8C8B4;
            border-radius: 14px;
            background: #FBF6F0;
            color: #8A6A52;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center;
            padding: 20px;
            min-height: 220px;
        }
        .image-placeholder .placeholder-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: var(--beige-2);
            border: 1px solid #DCCDBA;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: var(--brown-soft);
        }
        .image-placeholder .placeholder-text {
            font-size: 22px;
            color: var(--brown);
            letter-spacing: 0.5px;
        }
        .image-placeholder .placeholder-hint {
            font-size: 13px;
            color: var(--muted);
        }
        .product-body {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
        }
        .product-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .product-name {
            margin: 0;
            font-size: 26px;
            color: var(--brown);
            line-height: 1.2;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            background: var(--beige);
            color: var(--brown);
            border: 1px solid var(--beige-3);
            white-space: nowrap;
            flex-shrink: 0;
        }
        .badge.available {
            background: #F3EADF;
        }
        .product-desc {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
            min-height: 48px;
        }
        .product-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 14px;
            padding-top: 6px;
        }
        .meta-item span {
            display: block;
            font-size: 12px;
            color: #8A7A6A;
            margin-bottom: 2px;
        }
        .meta-item strong {
            color: var(--brown);
            font-size: 16px;
            font-weight: normal;
        }
        .product-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--beige-2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .price {
            font-size: 24px;
            color: var(--brown);
        }
        .price small {
            font-size: 13px;
            color: var(--muted);
        }

        /* About */
        .about {
            background: var(--beige);
            border-top: 1px solid var(--beige-3);
            border-bottom: 1px solid var(--beige-3);
        }
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 32px;
            align-items: start;
        }
        .about h2 {
            margin: 0 0 14px;
            font-size: clamp(28px, 4vw, 38px);
            color: var(--brown);
        }
        .about p { color: var(--muted); margin: 0 0 14px; font-size: 16px; }
        .about-features {
            display: grid;
            gap: 14px;
        }
        .feature {
            background: var(--white);
            border: 1px solid var(--beige-3);
            border-radius: 14px;
            padding: 18px 20px;
        }
        .feature h3 {
            margin: 0 0 6px;
            color: var(--brown);
            font-size: 18px;
        }
        .feature p { margin: 0; color: var(--muted); font-size: 14px; }

        /* Footer */
        .site-footer {
            padding: 36px 0 28px;
            background: var(--white);
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr 0.8fr;
            gap: 28px;
            align-items: start;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--beige-3);
        }
        .footer-brand .brand-name { font-size: 20px; margin-bottom: 10px; display: block; }
        .footer-brand p { margin: 0; color: var(--muted); font-size: 14px; max-width: 340px; }
        .footer-col h4 {
            margin: 0 0 12px;
            color: var(--brown);
            font-size: 16px;
        }
        .footer-col ul { list-style: none; padding: 0; margin: 0; display: grid; gap: 8px; }
        .footer-col li, .footer-col a { color: var(--muted); font-size: 14px; }
        .footer-col a:hover { color: var(--brown); }
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding-top: 20px;
            flex-wrap: wrap;
            color: #8A7A6A;
            font-size: 13px;
        }

        /* Responsive */
        @media (max-width: 980px) {
            .hero-grid { grid-template-columns: 1fr; }
            .catalog-grid { grid-template-columns: repeat(2, 1fr); }
            .about-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 680px) {
            .container { width: min(1180px, calc(100% - 32px)); }
            .nav-bar { flex-direction: column; align-items: flex-start; }
            .nav-links { width: 100%; }
            .hero { padding-top: 36px; }
            .catalog-grid { grid-template-columns: 1fr; }
            .product-meta { grid-template-columns: 1fr 1fr; }
            .footer-grid { grid-template-columns: 1fr; }
            .btn { width: 100%; }
            .hero-actions { flex-direction: column; align-items: stretch; }
        }
        @media (max-width: 420px) {
            .product-meta { grid-template-columns: 1fr; }
            .product-top { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="container nav-bar">
            <a class="brand" href="{{ url('/') }}" aria-label="Distribuidora Simon inicio">
                <div class="brand-mark" aria-hidden="true">&#9670;</div>
                <div>
                    <p class="brand-name">DISTRIBUIDORA SIMON</p>
                    <p class="brand-tag">Chocolates seleccionados con calidad</p>
                </div>
            </a>
                        <nav class="nav-links" aria-label="NavegaciÃƒÂ³n principal">
                <a href="#inicio">Inicio</a>
                <a href="#catalogo">CatÃƒÂ¡logo</a>
                <a href="#nosotros">Nosotros</a>
                @if (Route::has('login'))
                    @auth
                        @can('admin')
                            <a class="btn btn-outline" href="{{ route('admin.chocolates.index') }}">Inventario</a>
                        @endcan
                        <span class="user-label" title="{{ Auth::user()->email }}">Hola, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="btn btn-outline">Cerrar sesiÃƒÂ³n</button>
                        </form>
                    @else
                        <a class="btn btn-outline" href="{{ route('login') }}">Ingresar</a>
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    <main id="inicio">
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <span class="eyebrow">Distribuidora de chocolates</span>
                    <h1>El sabor que distingue a Distribuidora Simon</h1>
                    <p class="lead">Ofrecemos una selecciÃƒÆ’Ã‚Â³n de chocolates pensada para quienes valoran la calidad, la textura y el buen sabor. Descubre Nuestro catÃ¡logo con opciones clÃƒÆ’Ã‚Â¡sicas para cada gusto.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#catalogo">Ver catÃƒÆ’Ã‚Â¡logo</a>
                        <a class="btn btn-outline" href="#nosotros">Conocer mÃƒÆ’Ã‚Â¡s</a>
                    </div>
                    <div class="hero-stats">
                        <div class="stat">
                            <strong>3</strong>
                            <span>Variedades</span>
                        </div>
                        <div class="stat">
                            <strong>Calidad</strong>
                            <span>SelecciÃ³n cuidada</span>
                        </div>
                        <div class="stat">
                            <strong>ADSO</strong>
                            <span>Proyecto Laravel</span>
                        </div>
                    </div>
                </div>
                <div class="hero-card">
                    <p class="big">Chocolate con carÃ¡cter, presentaciÃ³n y confianza.</p>
                    <p>En Distribuidora Simon reunimos sabores tradicionales en una experiencia simple, elegante y cercana. Nuestro catÃ¡logo estÃƒÆ’Ã‚Â¡ listo para crecer contigo.</p>
                </div>
            </div>
        </section>

        <section class="section" id="catalogo" aria-labelledby="catalogo-titulo">
            <div class="container">
                <div class="section-header">
                    <div>
                        <h2 id="catalogo-titulo">Nuestro catÃ¡logo</h2>
                        <p>Conoce nuestras tres variedades iniciales. Cada tarjeta estÃ¡ lista para incluir su imagen real cuando estÃ© disponible.</p>
                    </div>
                    <div class="section-note">ImÃ¡genes pendientes: [FaltaImagen]</div>
                </div>

                <div class="catalog-grid">
                                        @forelse ($chocolates as $chocolate)
                        <article class="product-card">
                            <div class="product-image">
                                <div class="image-placeholder" role="img" aria-label="Falta imagen de {{ $chocolate->nombre }}">
                                    <div class="placeholder-icon">&#9634;</div>
                                    <div class="placeholder-text">[FaltaImagen]</div>
                                    <div class="placeholder-hint">Espacio reservado para foto del producto</div>
                                </div>
                            </div>
                            <div class="product-body">
                                <div class="product-top">
                                    <h3 class="product-name">{{ $chocolate->nombre }}</h3>
                                    <span class="badge">{{ ucfirst(str_replace('_', ' ', $chocolate->tipo)) }}</span>
                                </div>
                                <p class="product-desc">{{ $chocolate->descripcion }}</p>
                                <div class="product-meta">
                                    <div class="meta-item">
                                        <span>Tipo</span>
                                        <strong>{{ ucfirst(str_replace('_', ' ', $chocolate->tipo)) }}</strong>
                                    </div>
                                    <div class="meta-item">
                                        <span>% Cacao</span>
                                        <strong>{{ $chocolate->porcentaje_cacao !== null ? $chocolate->porcentaje_cacao.'%' : 'No aplica' }}</strong>
                                    </div>
                                    <div class="meta-item">
                                        <span>Cantidad disponible</span>
                                        <strong>{{ $chocolate->cantidad_disponible }} unidades</strong>
                                    </div>
                                    <div class="meta-item">
                                        <span>Disponibilidad</span>
                                        <strong>{{ $chocolate->disponible ? 'Disponible' : 'No disponible' }}</strong>
                                    </div>
                                </div>
                                <div class="product-footer">
                                    <div class="price">${{ number_format((float) $chocolate->precio, 0, ',', '.') }} <small>COP</small></div>
                                    <span class="badge {{ $chocolate->disponible ? 'available' : '' }}">{{ $chocolate->disponible ? 'En catálogo' : 'Agotado' }}</span>
                                </div>
                            </div>
                        </article>
                    @empty
                        <p style="color:#7A6A5C;">No hay chocolates disponibles en este momento.</p>
                    @endforelse                </div>
            </div>
        </section>

        <section class="section about" id="nosotros" aria-labelledby="nosotros-titulo">
            <div class="container about-grid">
                <div>
                    <h2 id="nosotros-titulo">Sobre Distribuidora Simon</h2>
                    <p>Somos una distribuidora enfocada en ofrecer chocolates de calidad, con una selecciÃ³n pensada para diferentes preferencias y momentos. Trabajamos con una imagen clara, confiable y cercana.</p>
                    <p>Nuestro catÃ¡logo reÃƒÆ’Ã‚Âºne variedades clÃƒÆ’Ã‚Â¡sicas que combinan sabor, presentaciÃƒÆ’Ã‚Â³n y una experiencia sencilla para nuestros clientes.</p>
                    <a class="btn btn-primary" href="#catalogo">Explorar productos</a>
                </div>
                <div class="about-features">
                    <div class="feature">
                        <h3>SelecciÃ³n cuidada</h3>
                        <p>Elegimos productos con buen sabor, textura y presentaciÃƒÆ’Ã‚Â³n para Nuestro catÃ¡logo.</p>
                    </div>
                    <div class="feature">
                        <h3>Identidad confiable</h3>
                        <p>Distribuidora Simon representa cercanÃƒÆ’Ã‚Â­a, orden y compromiso con la calidad.</p>
                    </div>
                    <div class="feature">
                        <h3>CatÃƒÆ’Ã‚Â¡logo en crecimiento</h3>
                        <p>La plataforma estÃƒÆ’Ã‚Â¡ preparada para ampliar productos e incorporar imÃƒÆ’Ã‚Â¡genes reales.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <span class="brand-name">DISTRIBUIDORA SIMON</span>
                    <p>Chocolates seleccionados con una presentaciÃƒÆ’Ã‚Â³n elegante y una experiencia simple para nuestros clientes.</p>
                </div>
                <div class="footer-col">
                    <h4>NavegaciÃƒÆ’Ã‚Â³n</h4>
                    <ul>
                        <li><a href="#inicio">Inicio</a></li>
                        <li><a href="#catalogo">CatÃƒÆ’Ã‚Â¡logo</a></li>
                        <li><a href="#nosotros">Nosotros</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>CatÃƒÆ’Ã‚Â¡logo</h4>
                    <ul>
                        <li>Chocolate negro</li>
                        <li>Chocolate blanco</li>
                        <li>Chocolate con leche</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <span>&copy; {{ date('Y') }} Distribuidora Simon. Todos los derechos reservados.</span>
                <span>Proyecto ADSO - Laravel</span>
            </div>
        </div>
    </footer>
</body>
</html>
