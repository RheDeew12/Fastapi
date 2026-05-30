<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>{{ $profile['_nama'] ?? 'Portofolio Personal' }} - {{ $profile['_gelar'] ?? 'Resume' }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}" />

    <!-- Font Awesome 6 -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">

    <!-- AOS Animations -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Base Styles -->
    <link href="{{ asset('frontend') }}/css/styles.css" rel="stylesheet" />

    <style>
        /* ==============================================
           ROOT VARIABLES
        ============================================== */
        :root {
            --primary: #6366f1;
            --primary-light: #818cf8;
            --primary-dark: #4f46e5;
            --accent-purple: #a855f7;
            --accent-cyan: #22d3ee;
            --bg-body: #0a0e1a;
            --bg-sidebar: #0d1117;
            --bg-card: #111827;
            --bg-card-hover: #1a2235;
            --text-white: #f1f5f9;
            --text-muted: #94a3b8;
            --text-dim: #64748b;
            --border-subtle: rgba(255, 255, 255, 0.06);
            --border-glow: rgba(99, 102, 241, 0.3);
            --sidebar-width: 280px;
            --gradient-primary: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --gradient-card: linear-gradient(145deg, #161e31 0%, #0d1322 100%);
            --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            --shadow-glow: 0 10px 30px -5px rgba(99, 102, 241, 0.3);
        }

        /* ==============================================
           GLOBAL BASE
        ============================================== */
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            color: var(--text-muted);
            background-color: var(--bg-body);
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            color: var(--text-white) !important;
            font-weight: 800;
            letter-spacing: -0.03em !important;
        }

        a { text-decoration: none; }
        ::selection { background: var(--primary); color: white; }


        /* ==============================================
           SIDEBAR NAVIGATION
        ============================================== */
        #sideNav {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2.5rem 0 2rem;
            z-index: 1050;
            overflow-y: auto;
        }

        #sideNav .navbar-brand { margin-bottom: 2rem; display: block; }

        #sideNav .img-profile {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border: 4px solid rgba(99, 102, 241, 0.2);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        #sideNav .img-profile:hover {
            transform: scale(1.05) rotate(2deg);
            border-color: var(--primary);
            box-shadow: var(--shadow-glow);
        }

        #sideNav .navbar-nav { width: 100%; flex-direction: column; padding: 0 0.5rem; }

        #sideNav .nav-link {
            font-family: 'Inter', sans-serif;
            font-weight: 500;
            font-size: 0.88rem;
            padding: 0.7rem 1.5rem;
            color: var(--text-dim);
            border-left: 3px solid transparent;
            border-radius: 0 10px 10px 0;
            margin: 2px 0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
        }

        #sideNav .nav-link:hover {
            color: var(--text-white);
            background: rgba(99, 102, 241, 0.06);
            padding-left: 1.8rem;
        }

        #sideNav .nav-link.active {
            color: var(--text-white) !important;
            background: rgba(99, 102, 241, 0.1);
            border-left-color: var(--primary);
            font-weight: 600;
            padding-left: 1.8rem;
        }

        /* ==============================================
           MAIN CONTENT OFFSET
        ============================================== */
        .main-content {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
        }

        /* ==============================================
           SECTIONS
        ============================================== */
        .resume-section {
            padding: 6rem 3.5rem;
            border-bottom: 1px solid var(--border-subtle);
        }

        .resume-section#about {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 4rem 3.5rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }


        /* ==============================================
           HERO SECTION
        ============================================== */
        .hero-badge {
            display: inline-block;
            background: rgba(99, 102, 241, 0.1);
            color: var(--primary-light);
            font-weight: 600;
            font-size: 0.82rem;
            letter-spacing: 0.06em;
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            border: 1px solid rgba(99, 102, 241, 0.15);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-size: clamp(2.8rem, 5.5vw, 5rem);
            line-height: 1.05;
            margin-bottom: 1rem;
        }

        .hero-subtitle {
            color: var(--text-dim) !important;
            font-size: 1.15rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .hero-description {
            line-height: 1.85;
            font-size: 1.05rem;
            max-width: 620px;
            margin-bottom: 2.5rem;
        }
        .hero-description p { margin-bottom: 0.75rem; }

        /* Hero Image Card */
        .hero-image-card {
            position: relative;
            width: 300px;
            height: 370px;
            background: var(--gradient-card);
            border: 1px solid var(--border-subtle);
            border-radius: 24px;
            padding: 10px;
            box-shadow: var(--shadow-lg);
            transform: rotate(3deg);
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .hero-image-card:hover {
            transform: rotate(0deg) scale(1.03);
            border-color: var(--primary);
            box-shadow: 0 30px 60px -10px rgba(99, 102, 241, 0.2);
        }

        .hero-image-card img {
            width: 100%; height: 100%;
            object-fit: cover;
            border-radius: 18px;
            background: #1a2235;
        }

        .hero-exp-badge {
            position: absolute;
            bottom: 20px; left: -25px;
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            padding: 0.7rem 1.2rem;
            border-radius: 14px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .hero-exp-badge .number {
            font-size: 1.5rem; font-weight: 800;
            color: var(--text-white);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .hero-exp-badge .label {
            font-size: 0.7rem; line-height: 1.3;
            color: var(--text-dim); font-weight: 500;
        }

        .status-dot {
            width: 8px; height: 8px;
            background: #22c55e; border-radius: 50%;
            display: inline-block; margin-right: 6px;
            animation: pulse-dot 2s infinite;
        }
        @keyframes pulse-dot { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }


        /* ==============================================
           BUTTONS
        ============================================== */
        .btn-primary-glow {
            background: var(--gradient-primary);
            color: white; font-weight: 600; font-size: 0.9rem;
            padding: 0.8rem 1.8rem; border-radius: 12px; border: none;
            display: inline-flex; align-items: center; gap: 0.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px -5px rgba(99, 102, 241, 0.4);
        }
        .btn-primary-glow:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px -5px rgba(99, 102, 241, 0.5);
            color: white;
        }

        .btn-ghost {
            background: transparent; color: var(--text-white);
            font-weight: 600; font-size: 0.9rem;
            padding: 0.8rem 1.8rem; border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            display: inline-flex; align-items: center; gap: 0.5rem;
            transition: all 0.3s ease;
        }
        .btn-ghost:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px); color: white;
        }

        /* ==============================================
           SOCIAL ICONS
        ============================================== */
        .social-icons { display: flex; gap: 0.75rem; }
        .social-icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border-subtle);
            display: inline-flex; align-items: center; justify-content: center;
            color: var(--text-dim); font-size: 1.1rem;
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            background: var(--primary); color: white;
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: var(--shadow-glow);
        }

        /* ==============================================
           GLASS PANEL
        ============================================== */
        .glass-panel {
            background: var(--bg-card);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            padding: 2rem 2.5rem;
        }
        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border-subtle);
        }
        .info-row:last-child { border-bottom: none; }
        .info-row .label { color: var(--text-dim); font-size: 0.9rem; }
        .info-row .value { color: var(--text-white); font-weight: 500; font-size: 0.9rem; }


        /* ==============================================
           TIMELINE
        ============================================== */
        .timeline {
            position: relative; padding-left: 2.5rem;
            border-left: 2px solid rgba(99, 102, 241, 0.15);
            margin-left: 0.5rem;
        }
        .timeline-entry { position: relative; margin-bottom: 3rem; }
        .timeline-entry:last-child { margin-bottom: 0; }
        .timeline-entry::before {
            content: ''; position: absolute;
            left: calc(-2.5rem - 7px); top: 6px;
            width: 12px; height: 12px; border-radius: 50%;
            background: var(--bg-body); border: 3px solid var(--primary);
            transition: all 0.3s ease; z-index: 1;
        }
        .timeline-entry:hover::before {
            background: var(--primary);
            transform: scale(1.4);
            box-shadow: 0 0 0 6px rgba(99, 102, 241, 0.15);
        }
        .timeline-date {
            display: inline-block; font-size: 0.78rem; font-weight: 600;
            color: var(--accent-purple);
            background: rgba(168, 85, 247, 0.1);
            padding: 0.3rem 0.8rem; border-radius: 6px;
        }
        .timeline-title { font-size: 1.25rem !important; font-weight: 700 !important; margin-bottom: 0.25rem; }
        .timeline-subtitle { color: var(--text-dim); font-size: 0.95rem; font-weight: 500; margin-bottom: 0.5rem; }
        .timeline-body { color: var(--text-muted); line-height: 1.75; font-size: 0.92rem; }

        /* ==============================================
           PROJECT CARDS
        ============================================== */
        .project-card {
            background: var(--bg-card); border: 1px solid var(--border-subtle);
            border-radius: 20px; overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            height: 100%; display: flex; flex-direction: column;
        }
        .project-card:hover {
            transform: translateY(-8px);
            border-color: var(--border-glow);
            box-shadow: 0 30px 60px -15px rgba(0, 0, 0, 0.5);
        }
        .project-card .card-thumb {
            width: 100%; height: 200px; object-fit: cover;
            border-bottom: 1px solid var(--border-subtle);
        }
        .project-card .card-body { padding: 1.5rem; display: flex; flex-direction: column; flex-grow: 1; }
        .project-card .card-title { font-size: 1.1rem !important; font-weight: 700 !important; margin-bottom: 0.5rem; }
        .project-card .card-text { font-size: 0.85rem; color: var(--text-dim); line-height: 1.7; flex-grow: 1; }

        .badge-tool {
            display: inline-block; font-size: 0.72rem; font-weight: 600;
            background: rgba(99, 102, 241, 0.08); color: var(--primary-light);
            border: 1px solid rgba(99, 102, 241, 0.15);
            padding: 0.3rem 0.65rem; border-radius: 6px;
        }
        .btn-card {
            font-size: 0.8rem; font-weight: 600; padding: 0.45rem 1rem;
            border-radius: 8px; display: inline-flex; align-items: center;
            gap: 0.4rem; transition: all 0.2s ease;
        }
        .btn-card-primary { background: var(--gradient-primary); color: white; border: none; }
        .btn-card-primary:hover { color: white; transform: scale(1.03); }
        .btn-card-ghost { background: transparent; color: var(--text-muted); border: 1px solid var(--border-subtle); }
        .btn-card-ghost:hover { color: var(--text-white); border-color: rgba(255,255,255,0.2); transform: scale(1.03); }


        /* ==============================================
           TECH / INTEREST GRID
        ============================================== */
        .tech-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; }
        .tech-item {
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid var(--border-subtle); border-radius: 14px;
            padding: 1.25rem 1rem; text-align: center; transition: all 0.3s ease;
        }
        .tech-item:hover {
            border-color: var(--primary);
            background: rgba(99, 102, 241, 0.04);
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(99, 102, 241, 0.06);
        }
        .tech-item i { font-size: 1.5rem; color: var(--primary-light); margin-bottom: 0.5rem; display: block; }
        .tech-item span { font-size: 0.8rem; font-weight: 500; color: var(--text-white); }

        /* ==============================================
           CERTIFICATIONS
        ============================================== */
        .cert-item { display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem 0; border-bottom: 1px solid var(--border-subtle); }
        .cert-item:last-child { border-bottom: none; }
        .cert-icon {
            width: 40px; height: 40px; background: rgba(234, 179, 8, 0.1);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            color: #eab308; font-size: 1rem; flex-shrink: 0;
        }
        .cert-title { font-size: 1.05rem; font-weight: 700; color: var(--text-white); margin-bottom: 0.2rem; }
        .cert-issuer { font-size: 0.85rem; color: var(--text-dim); margin-bottom: 0.4rem; }
        .cert-meta { font-size: 0.8rem; color: var(--text-dim); display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; }
        .cert-meta a { color: var(--primary-light); font-weight: 500; transition: color 0.2s; }
        .cert-meta a:hover { color: var(--primary); }

        /* ==============================================
           RESPONSIVE
        ============================================== */
        @media (max-width: 991.98px) {
            #sideNav {
                position: fixed; top: 0; left: 0; width: 100%; height: auto;
                flex-direction: row; flex-wrap: wrap;
                padding: 0.75rem 1.25rem; border-right: none;
                border-bottom: 1px solid var(--border-subtle);
            }
            #sideNav .navbar-brand { margin-bottom: 0; }
            #sideNav .d-none.d-lg-block { display: none !important; }
            #sideNav .navbar-nav { flex-direction: column; padding: 0.5rem 0; }
            #sideNav .nav-link { border-left: none; border-radius: 8px; padding: 0.6rem 1rem; }
            #sideNav .nav-link.active { border-left: none; background: rgba(99, 102, 241, 0.12); }
            .main-content { margin-left: 0; width: 100%; padding-top: 72px; }
            .resume-section { padding: 4rem 1.5rem; }
            .resume-section#about { min-height: auto; padding: 5rem 1.5rem 3rem; }
            .hero-title { font-size: 2.5rem !important; }
            .hero-image-card { width: 230px !important; height: 280px !important; transform: rotate(0deg); }
            .hero-exp-badge { left: 5px; bottom: 10px; }
        }
        @media (max-width: 575.98px) {
            .resume-section { padding: 3rem 1rem; }
            .hero-title { font-size: 2rem !important; }
            .hero-image-card { width: 200px !important; height: 250px !important; }
            .glass-panel { padding: 1.25rem !important; }
            .info-row { flex-direction: column; align-items: flex-start; gap: 0.25rem; }
            .tech-grid { grid-template-columns: repeat(2, 1fr); }
        }

        /* Scrollbar & Scroll Offset */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--bg-body); }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }
        section[id] { scroll-margin-top: 20px; }
        @media (max-width: 991.98px) { section[id] { scroll-margin-top: 80px; } }
    </style>
</head>


<body id="page-top">

    <!-- SIDEBAR NAVIGATION -->
    <nav id="sideNav" class="navbar navbar-expand-lg navbar-dark">
        <a class="navbar-brand" href="#page-top">
            <span class="d-block d-lg-none fw-bold" style="color: var(--text-white);">{{ $profile['_nama'] ?? 'Portofolio' }}</span>
            <span class="d-none d-lg-block">
                @if(isset($profile['_foto']) && file_exists(public_path('admin/images/profile/' . $profile['_foto'])))
                    <img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="{{ asset('admin/images/profile/' . $profile['_foto']) }}" alt="Avatar" />
                @else
                    <img class="img-fluid img-profile rounded-circle mx-auto mb-2" src="{{ asset('assets/img/profile.jpg') }}" alt="Default" />
                @endif
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse w-100" id="navbarResponsive">
            <ul class="navbar-nav w-100 flex-column mt-3">
                <li class="nav-item"><a class="nav-link" href="#about"><i class="fa fa-user me-2 small"></i>About</a></li>
                <li class="nav-item"><a class="nav-link" href="#experience"><i class="fa fa-briefcase me-2 small"></i>Experience</a></li>
                <li class="nav-item"><a class="nav-link" href="#education"><i class="fa fa-graduation-cap me-2 small"></i>Education</a></li>
                <li class="nav-item"><a class="nav-link" href="#projects"><i class="fa fa-code me-2 small"></i>Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="#interests"><i class="fa fa-shapes me-2 small"></i>Interests</a></li>
                <li class="nav-item"><a class="nav-link" href="#certifications"><i class="fa fa-certificate me-2 small"></i>Certifications</a></li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-content">

        <!-- SECTION: ABOUT / HERO -->
        <section class="resume-section" id="about">
            <div class="w-100">
                <div class="row align-items-center g-5">

                    <!-- Left: Text Content -->
                    <div class="col-lg-7" data-aos="fade-right" data-aos-duration="800">
                        @php
                            $nama_lengkap = $profile['_nama'] ?? 'Clarence Taylor';
                            $arr_nama = explode(' ', $nama_lengkap);
                            $nama_belakang = array_pop($arr_nama);
                            $nama_depan = implode(' ', $arr_nama);
                        @endphp

                        <div class="hero-badge">
                            <i class="fa fa-rocket me-1"></i> {{ $profile['_gelar'] ?? 'Full Stack Developer' }}
                        </div>

                        <h1 class="hero-title">
                            {{ $nama_depan }} <span style="background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $nama_belakang }}</span>
                        </h1>

                        <p class="hero-subtitle">{{ $profile['_gelar'] ?? 'Software Engineer' }}</p>

                        <div class="hero-description">
                            @if($about_content)
                                {!! $about_content->isi !!}
                            @else
                                <p>I build modern, responsive, and scalable web applications with clean architecture. Passionate about crafting excellent user experiences and writing maintainable code.</p>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-3 mb-4">
                            <a href="#projects" class="btn-primary-glow">View My Work <i class="fa fa-arrow-right small"></i></a>
                            <a href="mailto:{{ $profile['_email'] ?? 'name@email.com' }}" class="btn-ghost"><i class="fa fa-envelope small"></i> Contact Me</a>
                        </div>

                        <div class="social-icons">
                            @if(isset($profile['_linkedin'])) <a class="social-icon" href="{{ $profile['_linkedin'] }}" target="_blank"><i class="fab fa-linkedin-in"></i></a> @endif
                            @if(isset($profile['_github'])) <a class="social-icon" href="{{ $profile['_github'] }}" target="_blank"><i class="fab fa-github"></i></a> @endif
                        </div>
                    </div>

                    <!-- Right: Image Card -->
                    <div class="col-lg-5 d-flex justify-content-center" data-aos="fade-left" data-aos-duration="800">
                        <div class="hero-image-card">
                            @if(isset($profile['_foto']) && file_exists(public_path('admin/images/profile/' . $profile['_foto'])))
                                <img src="{{ asset('admin/images/profile/' . $profile['_foto']) }}" alt="Profile" />
                            @else
                                <img src="{{ asset('assets/img/profile.jpg') }}" alt="Default" />
                            @endif
                            <div class="hero-exp-badge">
                                <span class="number">1+</span>
                                <span class="label">Years<br>Experience</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Personal Overview -->
                <div class="row mt-5 pt-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-12">
                        <div class="glass-panel">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="label"><i class="fa fa-envelope me-2 small" style="color: var(--primary-light);"></i>Email</span>
                                        <span class="value">{{ $profile['_email'] ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="label"><i class="fa fa-map-marker-alt me-2 small" style="color: var(--primary-light);"></i>Location</span>
                                        <span class="value">{{ $profile['_alamat'] ?? '-' }}</span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="label"><i class="fa fa-circle-check me-2 small" style="color: #22c55e;"></i>Status</span>
                                        <span class="value"><span class="status-dot"></span>Available for Work</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- SECTION: EXPERIENCE -->
        <section class="resume-section" id="experience">
            <div class="resume-section-content">
                <h2 class="section-title" data-aos="fade-right"><i class="fa fa-briefcase me-2" style="color: var(--primary-light);"></i>Work Experience</h2>
                <div class="timeline">
                    @forelse($experience as $exp)
                        <div class="timeline-entry" data-aos="fade-up">
                            <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                                <div>
                                    <h3 class="timeline-title">{{ $exp->judul }}</h3>
                                    <p class="timeline-subtitle mb-1">{{ $exp->info1 }}</p>
                                </div>
                                <div class="mt-1 mt-md-0">
                                    <span class="timeline-date">
                                        {{ \Carbon\Carbon::parse($exp->tgl_mulai)->isoFormat('MMM Y') }} –
                                        {{ $exp->tgl_akhir ? \Carbon\Carbon::parse($exp->tgl_akhir)->isoFormat('MMM Y') : 'Present' }}
                                    </span>
                                </div>
                            </div>
                            <div class="timeline-body">{!! $exp->isi !!}</div>
                        </div>
                    @empty
                        <p style="color: var(--text-dim);">Belum ada riwayat pengalaman kerja.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION: EDUCATION -->
        <section class="resume-section" id="education">
            <div class="resume-section-content">
                <h2 class="section-title" data-aos="fade-right"><i class="fa fa-graduation-cap me-2" style="color: var(--primary-light);"></i>Education</h2>
                <div class="timeline">
                    @forelse($education as $edu)
                        <div class="timeline-entry" data-aos="fade-up">
                            <div class="d-flex flex-column flex-md-row justify-content-between mb-2">
                                <div>
                                    <h3 class="timeline-title">{{ $edu->info1 }}</h3>
                                    <p class="timeline-subtitle mb-1">{{ $edu->judul }}</p>
                                </div>
                                <div class="mt-1 mt-md-0">
                                    <span class="timeline-date">
                                        {{ \Carbon\Carbon::parse($edu->tgl_mulai)->isoFormat('Y') }} –
                                        {{ $edu->tgl_akhir ? \Carbon\Carbon::parse($edu->tgl_akhir)->isoFormat('Y') : 'Masa Studi' }}
                                    </span>
                                </div>
                            </div>
                            @if($edu->info2)
                                <p style="color: var(--text-dim); font-size: 0.88rem; margin-bottom: 0.5rem;"><i class="fa fa-university me-1"></i> {{ $edu->info2 }}</p>
                            @endif
                            @if($edu->info3)
                                <span class="badge-tool mb-2 d-inline-block">GPA: {{ $edu->info3 }}</span>
                            @endif
                            <div class="timeline-body">{!! $edu->isi !!}</div>
                        </div>
                    @empty
                        <p style="color: var(--text-dim);">Belum ada riwayat pendidikan.</p>
                    @endforelse
                </div>
            </div>
        </section>


        <!-- SECTION: PROJECTS -->
        <section class="resume-section" id="projects">
            <div class="resume-section-content">
                <h2 class="section-title" data-aos="fade-right"><i class="fa fa-code me-2" style="color: var(--primary-light);"></i>Featured Projects</h2>
                <div class="row g-4">
                    @forelse($projects as $project)
                        <div class="col-md-6" data-aos="fade-up">
                            <div class="project-card">
                                @if($project->image)
                                    <img src="{{ asset('admin/images/projects/' . $project->image) }}" class="card-thumb" alt="{{ $project->title }}">
                                @endif
                                <div class="card-body">
                                    <h4 class="card-title">{{ $project->title }}</h4>
                                    <p class="card-text mb-3">{!! strip_tags($project->description) !!}</p>
                                    @if($project->tools)
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            @foreach(explode(',', $project->tools) as $tool)
                                                <span class="badge-tool">{{ trim($tool) }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="d-flex flex-wrap gap-2 mt-auto">
                                        @if($project->link_github)
                                            <a href="{{ $project->link_github }}" target="_blank" class="btn-card btn-card-ghost"><i class="fab fa-github"></i> Repository</a>
                                        @endif
                                        @if($project->link_live)
                                            <a href="{{ $project->link_live }}" target="_blank" class="btn-card btn-card-primary"><i class="fa fa-external-link-alt"></i> Live Demo</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12"><p style="color: var(--text-dim);">Belum ada karya proyek yang diunggah.</p></div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION: INTERESTS -->
        <section class="resume-section" id="interests">
            <div class="resume-section-content" data-aos="fade-up">
                <h2 class="section-title"><i class="fa fa-shapes me-2" style="color: var(--primary-light);"></i>Technologies & Interests</h2>
                <div class="mb-4" style="max-width: 700px; line-height: 1.85; font-size: 1rem;">
                    @if($interest_content)
                        {!! $interest_content->isi !!}
                    @else
                        <p>Apart from core software craftsmanship, I focus heavily on full-stack architecture, clean code practices, and robust automation ecosystems.</p>
                    @endif
                </div>
                @if($interests_tags)
                    <div class="tech-grid">
                        @foreach(explode(',', $interests_tags) as $tag)
                            <div class="tech-item">
                                <i class="fa fa-cube"></i>
                                <span>{{ trim($tag) }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>


        <!-- SECTION: CERTIFICATIONS -->
        <section class="resume-section" id="certifications">
            <div class="resume-section-content">
                <h2 class="section-title" data-aos="fade-right"><i class="fa fa-certificate me-2" style="color: var(--primary-light);"></i>Certifications & Awards</h2>

                @if($award_content)
                    <div class="mb-4" style="line-height: 1.85; font-size: 1rem; max-width: 700px;" data-aos="fade-up">{!! $award_content->isi !!}</div>
                @endif

                <div>
                    @forelse($certifications as $cert)
                        <div class="cert-item" data-aos="fade-up">
                            <div class="cert-icon"><i class="fas fa-trophy"></i></div>
                            <div>
                                <div class="cert-title">{{ $cert->name }}</div>
                                <div class="cert-issuer">Issued by {{ $cert->issuing_org }}</div>
                                <div class="cert-meta">
                                    <span><i class="far fa-calendar-alt me-1"></i>{{ \Carbon\Carbon::parse($cert->issued_date)->isoFormat('MMMM Y') }}</span>
                                    @if($cert->credential_id)
                                        <span>|</span>
                                        <span>ID: <code style="background: rgba(255,255,255,0.05); padding: 0.1rem 0.4rem; border-radius: 4px; color: var(--text-white); font-size: 0.78rem;">{{ $cert->credential_id }}</code></span>
                                    @endif
                                    @if($cert->credential_url)
                                        <span>|</span>
                                        <a href="{{ $cert->credential_url }}" target="_blank">Verify <i class="fa fa-external-link-alt" style="font-size: 9px;"></i></a>
                                    @endif
                                    @if($cert->file_cert)
                                        <span>|</span>
                                        <a href="{{ asset('admin/images/certifications/' . $cert->file_cert) }}" target="_blank" style="color: #22c55e;">View PDF <i class="fa fa-file-pdf" style="font-size: 9px;"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p style="color: var(--text-dim);">Belum ada data sertifikasi terdaftar.</p>
                    @endforelse
                </div>
            </div>
        </section>

    </div><!-- end .main-content -->

    <!-- SCRIPTS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('frontend') }}/js/scripts.js"></script>
    <script>
        AOS.init({ once: true, mirror: false, duration: 600 });

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                const collapse = document.querySelector('#navbarResponsive');
                if (collapse && collapse.classList.contains('show')) new bootstrap.Collapse(collapse).hide();
            });
        });

        // Active nav on scroll
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('#sideNav .nav-link');
        function updateNav() {
            let current = '';
            sections.forEach(s => { if (window.scrollY >= s.offsetTop - 120) current = s.id; });
            navLinks.forEach(l => {
                l.classList.remove('active');
                if (l.getAttribute('href') === '#' + current) l.classList.add('active');
            });
        }
        window.addEventListener('scroll', updateNav);
        window.addEventListener('load', updateNav);
    </script>
</body>
</html>
