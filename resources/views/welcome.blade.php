<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MovieHub - Stream Movies & TV Series Online</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary: #e50914;
            --secondary: #f5a623;
            --dark: #0f0f0f;
            --darker: #000000;
            --gray: #757575;
            --light-gray: #b3b3b3;
            --white: #ffffff;
            --card-bg: #1a1a1a;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--dark); color: var(--white); overflow-x: hidden; line-height: 1.6; }
        .page { display: none; }
        .page.active { display: block; }

        /* Navigation */
        .navbar { position: fixed; top: 0; width: 100%; padding: 20px 5%; display: flex; justify-content: space-between; align-items: center; z-index: 1000; transition: all 0.3s ease; background: transparent; }
        .navbar.scrolled { background: rgba(15,15,15,0.95); backdrop-filter: blur(10px); box-shadow: 0 2px 20px rgba(0,0,0,0.5); }
        .logo { font-size: 32px; font-weight: 800; color: var(--primary); text-decoration: none; letter-spacing: -1px; cursor: pointer; }
        .logo span { color: var(--white); }
        .nav-menu { display: flex; gap: 35px; list-style: none; align-items: center; }
        .nav-menu a { color: var(--white); text-decoration: none; font-weight: 500; font-size: 15px; transition: all 0.3s; cursor: pointer; position: relative; }
        .nav-menu a::after { content: ''; position: absolute; bottom: -5px; left: 0; width: 0; height: 2px; background: var(--primary); transition: width 0.3s; }
        .nav-menu a:hover::after, .nav-menu a.active::after { width: 100%; }
        .nav-menu a:hover, .nav-menu a.active { color: var(--primary); }
        .nav-actions { display: flex; gap: 20px; align-items: center; }
        .search-container { position: relative; }
        .search-input { padding: 10px 40px 10px 15px; border: 2px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); border-radius: 25px; color: var(--white); outline: none; transition: all 0.3s; width: 200px; }
        .search-input:focus { border-color: var(--primary); background: rgba(255,255,255,0.1); width: 280px; }
        .btn-login { padding: 10px 25px; background: var(--primary); border: none; border-radius: 5px; color: var(--white); font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .btn-login:hover { background: #c00813; transform: translateY(-2px); }
        .hamburger { display: none; flex-direction: column; cursor: pointer; gap: 5px; }
        .hamburger span { width: 25px; height: 3px; background: var(--white); transition: all 0.3s; border-radius: 2px; }

        /* ===================== HERO SLIDESHOW ===================== */
        .hero-slideshow {
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        /* Individual slides */
        .hero-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            display: flex;
            align-items: center;
            padding: 0 5%;
        }
        .hero-slide.active {
            opacity: 1;
            z-index: 1;
        }

        /* Slide backgrounds */
        .hero-slide::before {
            content: '';
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            transition: transform 8s ease;
            z-index: -1;
        }
        .hero-slide.active::before {
            transform: scale(1.05);
        }
        .hero-slide[data-slide="0"]::before { background-image: linear-gradient(to right, rgba(10,10,10,0.97) 38%, rgba(10,10,10,0.6) 65%, transparent 100%), url('https://image.tmdb.org/t/p/original/xJHokMbljvjADYdit5fK5VQsXEG.jpg'); }
        .hero-slide[data-slide="1"]::before { background-image: linear-gradient(to right, rgba(10,10,10,0.97) 38%, rgba(10,10,10,0.6) 65%, transparent 100%), url('https://image.tmdb.org/t/p/original/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg'); }
        .hero-slide[data-slide="2"]::before { background-image: linear-gradient(to right, rgba(10,10,10,0.97) 38%, rgba(10,10,10,0.6) 65%, transparent 100%), url('https://image.tmdb.org/t/p/original/aosm8NMQ3UyoBVpSxyimorCQykC.jpg'); }
        .hero-slide[data-slide="3"]::before { background-image: linear-gradient(to right, rgba(10,10,10,0.97) 38%, rgba(10,10,10,0.6) 65%, transparent 100%), url('https://image.tmdb.org/t/p/original/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg'); }

        /* Slide content animation */
        .hero-slide .hero-content {
            max-width: 600px;
            margin-top: 60px;
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease 0.4s, transform 0.8s ease 0.4s;
        }
        .hero-slide.active .hero-content {
            opacity: 1;
            transform: translateY(0);
        }

        .hero-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(229,9,20,0.2); border: 2px solid var(--primary); padding: 8px 20px; border-radius: 25px; font-size: 14px; font-weight: 600; margin-bottom: 20px; color: var(--primary); }
        .hero-title { font-size: 72px; font-weight: 800; margin-bottom: 20px; line-height: 1.1; background: linear-gradient(to right, var(--white), var(--light-gray)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .hero-meta { display: flex; gap: 20px; margin-bottom: 20px; font-size: 16px; flex-wrap: wrap; }
        .hero-meta span { display: flex; align-items: center; gap: 5px; color: var(--light-gray); }
        .rating-badge { background: rgba(245,166,35,0.2); padding: 5px 12px; border-radius: 15px; color: var(--secondary); font-weight: 600; }
        .hero-description { font-size: 18px; line-height: 1.8; color: var(--light-gray); margin-bottom: 35px; }
        .hero-buttons { display: flex; gap: 15px; flex-wrap: wrap; }
        .btn { padding: 16px 40px; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; display: inline-flex; align-items: center; gap: 10px; text-decoration: none; }
        .btn-primary { background: var(--primary); color: var(--white); }
        .btn-primary:hover { background: #c00813; transform: translateY(-3px); box-shadow: 0 10px 30px rgba(229,9,20,0.4); }
        .btn-secondary { background: rgba(255,255,255,0.1); color: var(--white); border: 2px solid rgba(255,255,255,0.3); }
        .btn-secondary:hover { background: rgba(255,255,255,0.2); border-color: var(--white); }

        /* Slideshow Controls */
        .slide-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            border: 2px solid rgba(255,255,255,0.25);
            color: var(--white);
            font-size: 22px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(6px);
        }
        .slide-nav-btn:hover { background: var(--primary); border-color: var(--primary); transform: translateY(-50%) scale(1.1); }
        .slide-prev { left: 3%; }
        .slide-next { right: 3%; }

        /* Slide Dots */
        .slide-dots {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            gap: 12px;
            align-items: center;
        }
        .slide-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255,255,255,0.4);
            cursor: pointer;
            transition: all 0.3s;
            border: none;
        }
        .slide-dot.active {
            background: var(--primary);
            width: 30px;
            border-radius: 5px;
        }

        /* Progress bar */
        .slide-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: var(--primary);
            width: 0%;
            z-index: 10;
            transition: none;
        }
        .slide-progress.animating {
            transition: width 6s linear;
            width: 100%;
        }

        /* Slide thumbnails strip */
        .slide-thumbs {
            position: absolute;
            right: 3%;
            bottom: 80px;
            z-index: 10;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .slide-thumb {
            width: 80px;
            height: 50px;
            border-radius: 6px;
            overflow: hidden;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
            opacity: 0.5;
        }
        .slide-thumb.active { border-color: var(--primary); opacity: 1; }
        .slide-thumb img { width: 100%; height: 100%; object-fit: cover; }

        /* Section Styles */
        .section { padding: 80px 5%; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .section-title { font-size: 32px; font-weight: 700; display: flex; align-items: center; gap: 15px; }
        .section-title::before { content: ''; width: 5px; height: 40px; background: var(--primary); border-radius: 3px; }
        .view-all-btn { color: var(--primary); text-decoration: none; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 5px; }
        .view-all-btn:hover { gap: 10px; }

        /* Movie Grid */
        .movie-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 30px; }
        .movie-card { position: relative; border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.4s cubic-bezier(0.4,0,0.2,1); background: var(--card-bg); }
        .movie-card:hover { transform: scale(1.05) translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.6); z-index: 10; }
        .poster-wrapper { position: relative; overflow: hidden; height: 330px; }
        .poster-wrapper img { width: 100%; height: 100%; object-fit: cover; display: block; transition: transform 0.4s ease; }
        .movie-card:hover .poster-wrapper img { transform: scale(1.07); }
        .quality-badge { position: absolute; top: 10px; left: 10px; background: var(--primary); padding: 5px 12px; border-radius: 5px; font-size: 12px; font-weight: 700; z-index: 2; }
        .score-badge { position: absolute; bottom: 10px; left: 10px; width: 42px; height: 42px; border-radius: 50%; background: #081c22; border: 3px solid; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; z-index: 2; }
        .score-high { border-color: #21d07a; color: #21d07a; }
        .score-mid { border-color: #d2d531; color: #d2d531; }
        .score-low { border-color: #db2360; color: #db2360; }
        .movie-info { padding: 15px 18px 18px; }
        .movie-title { font-size: 16px; font-weight: 600; margin-bottom: 6px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .movie-meta { display: flex; justify-content: space-between; align-items: center; font-size: 13px; color: var(--gray); margin-bottom: 6px; }
        .movie-rating { display: flex; align-items: center; gap: 5px; color: var(--secondary); font-weight: 600; }
        .movie-genre { font-size: 12px; color: var(--light-gray); }
        .movie-date { font-size: 13px; color: var(--gray); }
        .play-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.82); display: flex; flex-direction: column; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; gap: 15px; }
        .movie-card:hover .play-overlay { opacity: 1; }
        .play-button { width: 70px; height: 70px; border-radius: 50%; background: var(--primary); border: none; color: white; font-size: 28px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
        .play-button:hover { transform: scale(1.1); background: #c00813; }
        .quick-actions { display: flex; gap: 10px; }
        .icon-btn { width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.3); color: var(--white); font-size: 16px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: center; }
        .icon-btn:hover { background: var(--white); color: var(--dark); }

        /* Featured Banner */
        .featured-banner {
            background: linear-gradient(to right, rgba(15,15,15,0.97) 45%, rgba(15,15,15,0.5) 70%, transparent 100%),
                        url('https://image.tmdb.org/t/p/original/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg') center/cover no-repeat;
            border-radius: 20px; padding: 60px; margin-bottom: 60px; position: relative; overflow: hidden;
        }
        .featured-content { max-width: 600px; position: relative; z-index: 1; }
        .featured-tag { background: var(--secondary); color: var(--dark); padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 700; display: inline-block; margin-bottom: 20px; }
        .featured-title { font-size: 48px; font-weight: 800; margin-bottom: 15px; }
        .featured-description { font-size: 16px; color: var(--light-gray); margin-bottom: 25px; line-height: 1.8; }

        /* About Section */
        .about-content { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; align-items: center; }
        .about-image { width: 100%; height: 500px; border-radius: 20px; object-fit: cover; }
        .about-text h2 { font-size: 42px; margin-bottom: 25px; }
        .about-text p { color: var(--light-gray); line-height: 1.8; margin-bottom: 20px; font-size: 16px; }
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-top: 40px; }
        .stat-card { background: var(--card-bg); padding: 30px; border-radius: 15px; text-align: center; border: 2px solid rgba(255,255,255,0.05); transition: all 0.3s; }
        .stat-card:hover { border-color: var(--primary); transform: translateY(-5px); }
        .stat-number { font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: 10px; }
        .stat-label { color: var(--light-gray); font-size: 14px; }

        /* Contact */
        .contact-content { display: grid; grid-template-columns: 1fr 1fr; gap: 60px; }
        .contact-info { display: flex; flex-direction: column; gap: 30px; }
        .contact-info h2 { font-size: 42px; margin-bottom: 10px; }
        .contact-info p { color: var(--light-gray); font-size: 16px; line-height: 1.8; }
        .contact-item { display: flex; gap: 20px; align-items: flex-start; }
        .contact-icon { width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; flex-shrink: 0; }
        .contact-details h4 { font-size: 18px; margin-bottom: 5px; }
        .contact-details p { color: var(--light-gray); font-size: 14px; }
        .contact-form { background: var(--card-bg); padding: 40px; border-radius: 20px; border: 2px solid rgba(255,255,255,0.05); }
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 10px; font-weight: 500; color: var(--light-gray); }
        .form-group input, .form-group textarea { width: 100%; padding: 15px; background: rgba(255,255,255,0.05); border: 2px solid rgba(255,255,255,0.1); border-radius: 10px; color: var(--white); font-family: 'Poppins', sans-serif; font-size: 15px; transition: all 0.3s; }
        .form-group input:focus, .form-group textarea:focus { outline: none; border-color: var(--primary); background: rgba(255,255,255,0.1); }
        .form-group textarea { resize: vertical; min-height: 150px; }
        .submit-btn { width: 100%; padding: 16px; background: var(--primary); border: none; border-radius: 10px; color: var(--white); font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .submit-btn:hover { background: #c00813; transform: translateY(-2px); }

        /* Footer */
        .footer { background: var(--darker); padding: 80px 5% 30px; border-top: 1px solid rgba(255,255,255,0.05); }
        .footer-content { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 60px; margin-bottom: 50px; }
        .footer-about h3 { font-size: 32px; color: var(--primary); margin-bottom: 20px; }
        .footer-about p { color: var(--gray); line-height: 1.8; margin-bottom: 25px; }
        .social-links { display: flex; gap: 15px; }
        .social-link { width: 45px; height: 45px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: var(--white); text-decoration: none; transition: all 0.3s; font-size: 20px; }
        .social-link:hover { background: var(--primary); transform: translateY(-5px); }
        .footer-section h4 { font-size: 20px; margin-bottom: 25px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 15px; }
        .footer-links a { color: var(--gray); text-decoration: none; transition: all 0.3s; display: inline-block; cursor: pointer; }
        .footer-links a:hover { color: var(--white); padding-left: 5px; }
        .footer-bottom { text-align: center; padding-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); color: var(--gray); }

        /* Movies Filter Layout */
        .movies-layout { display: grid; grid-template-columns: 280px 1fr; gap: 40px; padding: 40px 5%; }
        .sidebar { background: #1a1a1a; border-radius: 16px; padding: 28px; position: sticky; top: 100px; height: fit-content; }
        .sidebar h3 { font-size: 18px; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 14px; }
        .filter-group { margin-bottom: 28px; }
        .filter-group label { display: block; font-size: 14px; font-weight: 600; color: var(--light-gray); margin-bottom: 12px; }
        .filter-group select { width: 100%; padding: 10px 14px; background: rgba(255,255,255,0.07); border: 1.5px solid rgba(255,255,255,0.12); border-radius: 8px; color: var(--white); font-family: 'Poppins', sans-serif; font-size: 14px; cursor: pointer; }
        .filter-group select:focus { outline: none; border-color: var(--primary); }
        .genre-tags { display: flex; flex-wrap: wrap; gap: 8px; }
        .genre-tag { padding: 7px 14px; border: 1.5px solid rgba(255,255,255,0.15); border-radius: 20px; font-size: 13px; cursor: pointer; transition: all 0.2s; color: var(--light-gray); }
        .genre-tag:hover, .genre-tag.active { background: var(--primary); border-color: var(--primary); color: var(--white); }

        /* Series hero */
        .series-hero {
            height: 60vh;
            background: linear-gradient(to right, rgba(10,10,10,0.97) 40%, rgba(10,10,10,0.6) 70%, transparent),
                        url('https://image.tmdb.org/t/p/original/7aNBSIzrJHqh5dAVguBkCepIr63.jpg') center/cover no-repeat;
            display: flex; align-items: center; padding: 0 5%;
        }

        /* Home sidebar section */
        .main-layout { display: flex; gap: 30px; }
        .home-sidebar { flex: 0 0 250px; background: #1a1a1a; border-radius: 16px; padding: 24px; }
        .home-sidebar h3 { color: #fff; margin-bottom: 20px; font-size: 16px; font-weight: 700; }
        .home-sidebar ul { list-style: none; padding: 0; }
        .home-sidebar ul li { margin-bottom: 4px; }
        .home-sidebar ul li a { color: #ccc; text-decoration: none; display: block; padding: 6px 10px; border-radius: 8px; transition: all 0.2s; font-size: 14px; }
        .home-sidebar ul li a:hover { background: rgba(229,9,20,0.15); color: var(--primary); }
        .content-right { flex: 1; min-width: 0; }

        @keyframes fadeInUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }

        /* Responsive */
        @media (max-width: 968px) {
            .nav-menu { position: fixed; left: -100%; top: 80px; flex-direction: column; background: rgba(15,15,15,0.98); width: 100%; text-align: center; transition: 0.3s; padding: 30px 0; gap: 20px; }
            .nav-menu.active { left: 0; }
            .hamburger { display: flex; }
            .hero-title { font-size: 42px; }
            .about-content, .contact-content, .footer-content { grid-template-columns: 1fr; }
            .movies-layout { grid-template-columns: 1fr; }
            .sidebar { position: relative; top: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .slide-thumbs { display: none; }
            .slide-nav-btn { width: 42px; height: 42px; font-size: 16px; }
            .main-layout { flex-direction: column; }
            .home-sidebar { flex: none; }
        }
        @media (max-width: 768px) {
            .hero-title { font-size: 32px; }
            .section { padding: 60px 4%; }
            .movie-grid { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 20px; }
            .featured-banner { padding: 40px 30px; }
            .featured-title { font-size: 32px; }
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar" id="navbar">
    <a class="logo" onclick="showPage('home')">Movie<span>Hub</span></a>
    <ul class="nav-menu" id="navMenu">
        <li><a onclick="showPage('home')" class="nav-link active">Home</a></li>
        <li><a onclick="showPage('movies')" class="nav-link">Movies</a></li>
        <li><a onclick="showPage('series')" class="nav-link">TV Series</a></li>
        <li><a onclick="showPage('about')" class="nav-link">About</a></li>
        <li><a onclick="showPage('contact')" class="nav-link">Contact</a></li>
    </ul>
    <div class="nav-actions">
        <div class="search-container">
            <input type="text" class="search-input" placeholder="Search movies..." id="searchInput">
        </div>
        <button class="btn-login">Sign In</button>
        <div class="hamburger" id="hamburger"><span></span><span></span><span></span></div>
    </div>
</nav>

<!-- ======================== HOME PAGE ======================== -->
<div class="page active" id="home">

    <!-- ===== HERO SLIDESHOW ===== -->
    <div class="hero-slideshow" id="heroSlideshow">

        <!-- Slide 0: The Housemaid -->
        <div class="hero-slide active" data-slide="0">
            <div class="hero-content">
                <span class="hero-badge">🔥 TRENDING NOW</span>
                <h1 class="hero-title">The Housemaid</h1>
                <div class="hero-meta">
                    <span class="rating-badge">⭐ 7.2</span>
                    <span>2025</span>
                    <span>1h 58m</span>
                    <span>Thriller, Drama</span>
                </div>
                <p class="hero-description">A mysterious woman takes a job as a housemaid in a wealthy household — but nothing in this dark, opulent world is what it seems. A tense psychological thriller that keeps you guessing until the very last frame.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary">▶ Watch Now</button>
                    <button class="btn btn-secondary">+ Add to Watchlist</button>
                </div>
            </div>
        </div>

        <!-- Slide 1: Dune Part Two -->
        <div class="hero-slide" data-slide="1">
            <div class="hero-content">
                <span class="hero-badge">🏆 AWARD WINNER</span>
                <h1 class="hero-title">Dune: Part Two</h1>
                <div class="hero-meta">
                    <span class="rating-badge">⭐ 8.2</span>
                    <span>2024</span>
                    <span>2h 46m</span>
                    <span>Sci-Fi, Adventure</span>
                </div>
                <p class="hero-description">Paul Atreides unites with Chani and the Fremen while on a path of revenge against the conspirators who destroyed his family. Facing a choice between the love of his life and the fate of the universe.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary">▶ Watch Now</button>
                    <button class="btn btn-secondary">+ Add to Watchlist</button>
                </div>
            </div>
        </div>

        <!-- Slide 2: Deadpool & Wolverine -->
        <div class="hero-slide" data-slide="2">
            <div class="hero-content">
                <span class="hero-badge">💥 BLOCKBUSTER</span>
                <h1 class="hero-title">Deadpool &amp; Wolverine</h1>
                <div class="hero-meta">
                    <span class="rating-badge">⭐ 7.9</span>
                    <span>2024</span>
                    <span>2h 07m</span>
                    <span>Action, Comedy</span>
                </div>
                <p class="hero-description">A listless Wade Wilson toils away in civilian life. His days as the morally flexible mercenary Deadpool are behind him. That is until he finds himself in a war against time to save his world before it's too late.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary">▶ Watch Now</button>
                    <button class="btn btn-secondary">+ Add to Watchlist</button>
                </div>
            </div>
        </div>

        <!-- Slide 3: Zootopia 2 -->
        <div class="hero-slide" data-slide="3">
            <div class="hero-content">
                <span class="hero-badge">🌟 NEW RELEASE</span>
                <h1 class="hero-title">Zootopia 2</h1>
                <div class="hero-meta">
                    <span class="rating-badge">⭐ 7.6</span>
                    <span>2025</span>
                    <span>1h 44m</span>
                    <span>Animation, Family</span>
                </div>
                <p class="hero-description">Judy and Nick return for a brand new adventure in the beloved city of Zootopia. When a new conspiracy threatens the harmony between predators and prey, this unlikely duo must once again save the day.</p>
                <div class="hero-buttons">
                    <button class="btn btn-primary">▶ Watch Now</button>
                    <button class="btn btn-secondary">+ Add to Watchlist</button>
                </div>
            </div>
        </div>

        <!-- Previous / Next arrows -->
        <button class="slide-nav-btn slide-prev" onclick="changeSlide(-1)" aria-label="Previous">&#8592;</button>
        <button class="slide-nav-btn slide-next" onclick="changeSlide(1)" aria-label="Next">&#8594;</button>

        <!-- Dots -->
        <div class="slide-dots" id="slideDots">
            <button class="slide-dot active" onclick="goToSlide(0)"></button>
            <button class="slide-dot" onclick="goToSlide(1)"></button>
            <button class="slide-dot" onclick="goToSlide(2)"></button>
            <button class="slide-dot" onclick="goToSlide(3)"></button>
        </div>

        <!-- Progress bar -->
        <div class="slide-progress" id="slideProgress"></div>

        <!-- Thumbnail strip (desktop) -->
        <div class="slide-thumbs" id="slideThumbs">
            <div class="slide-thumb active" onclick="goToSlide(0)"><img src="https://image.tmdb.org/t/p/w500/xJHokMbljvjADYdit5fK5VQsXEG.jpg" alt="The Housemaid"></div>
            <div class="slide-thumb" onclick="goToSlide(1)"><img src="https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg" alt="Dune Part Two"></div>
            <div class="slide-thumb" onclick="goToSlide(2)"><img src="https://image.tmdb.org/t/p/w500/aosm8NMQ3UyoBVpSxyimorCQykC.jpg" alt="Deadpool Wolverine"></div>
            <div class="slide-thumb" onclick="goToSlide(3)"><img src="https://image.tmdb.org/t/p/w500/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg" alt="Zootopia 2"></div>
        </div>
    </div>
    <!-- ===== END HERO SLIDESHOW ===== -->

    <!-- Content Section with Sidebar -->
    <section class="section" style="background: rgba(255,255,255,0.02);">
        <div class="main-layout">
            <aside class="home-sidebar">
                <h3>Categories</h3>
                <ul>
                    <li><a href="#">🔥 Trending</a></li>
                    <li><a href="#">🎭 Action</a></li>
                    <li><a href="#">🚀 Sci-Fi</a></li>
                    <li><a href="#">🍿 Animation</a></li>
                    <li><a href="#">😂 Comedy</a></li>
                    <li><a href="#">🎬 Drama</a></li>
                    <li><a href="#">👻 Horror</a></li>
                    <li><a href="#">💕 Romance</a></li>
                    <li><a href="#">🔍 Thriller</a></li>
                    <li><a href="#">🏆 Top Rated</a></li>
                    <li><a href="#">🆕 New Releases</a></li>
                    <li><a href="#">📺 TV Series</a></li>
                    <li><a href="#">🌍 International</a></li>
                    <li><a href="#">🎵 Musical</a></li>
                    <li><a href="#">📖 Documentary</a></li>
                    <li><a href="#">👨‍👩‍👧 Family</a></li>
                </ul>
            </aside>

            <div class="content-right">
                <div class="section-header">
                    <h2 class="section-title">Trending This Week</h2>
                    <a href="#" class="view-all-btn">View All →</a>
                </div>
                <div class="movie-grid" style="grid-template-columns: repeat(4, 1fr);">
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/7aNBSIzrJHqh5dAVguBkCepIr63.jpg" alt="Mercy">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-mid">68%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Mercy</h3>
                            <div class="movie-meta"><span>2026</span><span class="movie-rating">⭐ 6.8</span></div>
                            <div class="movie-genre">Action, Sci-Fi</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg" alt="Space/Time">
                            <div class="quality-badge">HD</div>
                            <div class="score-badge score-mid">60%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Space/Time</h3>
                            <div class="movie-meta"><span>2025</span><span class="movie-rating">⭐ 6.0</span></div>
                            <div class="movie-genre">Sci-Fi, Adventure</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/7aNBSIzrJHqh5dAVguBkCepIr63.jpg" alt="Greenland 2">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-mid">66%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Greenland 2</h3>
                            <div class="movie-meta"><span>2026</span><span class="movie-rating">⭐ 6.6</span></div>
                            <div class="movie-genre">Action, Thriller</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/r2J02Z2OpNTctfOSN1n1KoqHjSL.jpg" alt="The Wrecking Crew">
                            <div class="quality-badge">HD</div>
                            <div class="score-badge score-mid">69%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">The Wrecking Crew</h3>
                            <div class="movie-meta"><span>2026</span><span class="movie-rating">⭐ 6.9</span></div>
                            <div class="movie-genre">Action, Crime</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg" alt="Dune Part Two">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-high">82%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Dune: Part Two</h3>
                            <div class="movie-meta"><span>2024</span><span class="movie-rating">⭐ 8.2</span></div>
                            <div class="movie-genre">Sci-Fi, Adventure</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/aosm8NMQ3UyoBVpSxyimorCQykC.jpg" alt="Deadpool Wolverine">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-high">79%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Deadpool &amp; Wolverine</h3>
                            <div class="movie-meta"><span>2024</span><span class="movie-rating">⭐ 7.9</span></div>
                            <div class="movie-genre">Action, Comedy</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/xJHokMbljvjADYdit5fK5VQsXEG.jpg" alt="The Housemaid">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-mid">72%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">The Housemaid</h3>
                            <div class="movie-meta"><span>2025</span><span class="movie-rating">⭐ 7.2</span></div>
                            <div class="movie-genre">Thriller, Drama</div>
                        </div>
                    </div>
                    <div class="movie-card">
                        <div class="poster-wrapper">
                            <img src="https://image.tmdb.org/t/p/w500/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg" alt="Zootopia 2">
                            <div class="quality-badge">4K</div>
                            <div class="score-badge score-high">76%</div>
                        </div>
                        <div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div>
                        <div class="movie-info">
                            <h3 class="movie-title">Zootopia 2</h3>
                            <div class="movie-meta"><span>2025</span><span class="movie-rating">⭐ 7.6</span></div>
                            <div class="movie-genre">Animation, Family</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Series Banner -->
    <section class="section">
        <div class="featured-banner">
            <div class="featured-content">
                <span class="featured-tag">NEW SEASON</span>
                <h2 class="featured-title">Dark Matter Chronicles</h2>
                <p class="featured-description">Season 3 is here! Join the crew as they venture deeper into the unknown reaches of space, uncovering ancient mysteries and facing new threats that challenge everything they thought they knew.</p>
                <button class="btn btn-primary">▶ Watch Season 3</button>
            </div>
        </div>
    </section>
</div>

<!-- ======================== MOVIES PAGE ======================== -->
<div class="page" id="movies">
    <section class="hero" style="height:55vh; background: linear-gradient(to right,rgba(10,10,10,0.97) 40%,rgba(10,10,10,0.55) 70%,transparent), url('https://image.tmdb.org/t/p/original/r2J02Z2OpNTctfOSN1n1KoqHjSL.jpg') center/cover no-repeat; display:flex; align-items:center; padding:0 5%;">
        <div class="hero-content" style="max-width:600px; margin-top:60px;">
            <h1 class="hero-title" style="font-size:56px;">Discover Movies</h1>
            <p class="hero-description">Explore our vast collection across all genres — from timeless classics to the latest blockbusters.</p>
        </div>
    </section>

    <div class="movies-layout">
        <aside class="sidebar">
            <h3>🎯 Sort & Filter</h3>
            <div class="filter-group">
                <label>Sort By</label>
                <select><option>Popularity</option><option>Rating</option><option>Release Date</option><option>Title A-Z</option></select>
            </div>
            <div class="filter-group">
                <label>Show Me</label>
                <select><option>Everything</option><option>Movies I Haven't Seen</option><option>Movies I Have Seen</option></select>
            </div>
            <div class="filter-group">
                <label>Release Year</label>
                <select><option>All Years</option><option>2026</option><option>2025</option><option>2024</option><option>2023</option></select>
            </div>
            <div class="filter-group">
                <label>Genres</label>
                <div class="genre-tags">
                    <span class="genre-tag active">Action</span><span class="genre-tag active">Adventure</span>
                    <span class="genre-tag">Comedy</span><span class="genre-tag">Drama</span>
                    <span class="genre-tag">Horror</span><span class="genre-tag">Sci-Fi</span>
                    <span class="genre-tag">Thriller</span><span class="genre-tag">Romance</span>
                    <span class="genre-tag">Animation</span><span class="genre-tag">Crime</span>
                </div>
            </div>
        </aside>

        <div>
            <div class="section-header" style="margin-bottom:30px;">
                <h2 class="section-title">New Releases</h2>
                <a href="#" class="view-all-btn">View All →</a>
            </div>
            <div class="movie-grid">
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/7aNBSIzrJHqh5dAVguBkCepIr63.jpg" alt="Greenland 2" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-mid">66%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Greenland 2: Migration</h3><div class="movie-meta"><span class="movie-date">07 Jan 2026</span><span class="movie-rating">⭐ 6.6</span></div><div class="movie-genre">Action, Thriller</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/xJHokMbljvjADYdit5fK5VQsXEG.jpg" alt="The Housemaid" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-mid">72%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">The Housemaid</h3><div class="movie-meta"><span class="movie-date">18 Dec 2025</span><span class="movie-rating">⭐ 7.2</span></div><div class="movie-genre">Thriller, Drama</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/r2J02Z2OpNTctfOSN1n1KoqHjSL.jpg" alt="The Wrecking Crew" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-mid">68%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">The Wrecking Crew</h3><div class="movie-meta"><span class="movie-date">28 Jan 2026</span><span class="movie-rating">⭐ 6.8</span></div><div class="movie-genre">Action, Crime</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/4HodYYKEIsGOdinkGi2Ucz6X9i0.jpg" alt="Zootopia 2" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">76%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Zootopia 2</h3><div class="movie-meta"><span class="movie-date">26 Nov 2025</span><span class="movie-rating">⭐ 7.6</span></div><div class="movie-genre">Animation, Family</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/9cqNxx0GxF0bflZmeSMuL5tniin.jpg" alt="Moana 2" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">73%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Moana 2</h3><div class="movie-meta"><span class="movie-date">27 Nov 2024</span><span class="movie-rating">⭐ 7.3</span></div><div class="movie-genre">Animation, Adventure</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/A4qZiqdMNilIgHGWRvJiNLBQvKy.jpg" alt="Gladiator II" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-mid">67%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Gladiator II</h3><div class="movie-meta"><span class="movie-date">15 Nov 2024</span><span class="movie-rating">⭐ 6.7</span></div><div class="movie-genre">Action, Drama</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/tElnmtQ6yz1PjN1kePNl8yMSb59.jpg" alt="Kraven the Hunter" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-low">44%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Kraven the Hunter</h3><div class="movie-meta"><span class="movie-date">13 Dec 2024</span><span class="movie-rating">⭐ 4.4</span></div><div class="movie-genre">Action, Adventure</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/vZloFAK7NmvMGKE7VkF5UHaz0I.jpg" alt="The Shadow's Edge" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-mid">72%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">The Shadow's Edge</h3><div class="movie-meta"><span class="movie-date">16 Aug 2025</span><span class="movie-rating">⭐ 7.2</span></div><div class="movie-genre">Action, Thriller</div></div></div>
            </div>

            <div class="section-header" style="margin-top:60px; margin-bottom:30px;">
                <h2 class="section-title">Action & Adventure</h2>
                <a href="#" class="view-all-btn">View All →</a>
            </div>
            <div class="movie-grid">
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/oBIQDKcqNxKckjugtmzpIIOgoc4.jpg" alt="Mission Impossible 8" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">78%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Mission: Impossible 8</h3><div class="movie-meta"><span class="movie-date">2025</span><span class="movie-rating">⭐ 7.8</span></div><div class="movie-genre">Action, Spy</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/qNBAXBIQlnOThrVvA6mA2B5ggV6.jpg" alt="Inside Out 2" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-high">79%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Inside Out 2</h3><div class="movie-meta"><span class="movie-date">14 Jun 2024</span><span class="movie-rating">⭐ 7.9</span></div><div class="movie-genre">Animation, Comedy</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg" alt="Dune Part Two" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">82%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Dune: Part Two</h3><div class="movie-meta"><span class="movie-date">01 Mar 2024</span><span class="movie-rating">⭐ 8.2</span></div><div class="movie-genre">Sci-Fi, Adventure</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/gPbM0MK8CP8A174rmUwGsADNYKD.jpg" alt="Alien Romulus" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-high">73%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Alien: Romulus</h3><div class="movie-meta"><span class="movie-date">16 Aug 2024</span><span class="movie-rating">⭐ 7.3</span></div><div class="movie-genre">Horror, Sci-Fi</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/aosm8NMQ3UyoBVpSxyimorCQykC.jpg" alt="Deadpool Wolverine" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">79%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Deadpool &amp; Wolverine</h3><div class="movie-meta"><span class="movie-date">26 Jul 2024</span><span class="movie-rating">⭐ 7.9</span></div><div class="movie-genre">Action, Comedy</div></div></div>
                <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/v9acaWVVFdZT5yAU7J2QjwfhXyD.jpg" alt="Kingdom of the Planet of the Apes" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-mid">68%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Kingdom of the Planet of the Apes</h3><div class="movie-meta"><span class="movie-date">10 May 2024</span><span class="movie-rating">⭐ 6.8</span></div><div class="movie-genre">Sci-Fi, Adventure</div></div></div>
            </div>
        </div>
    </div>
</div>

<!-- ======================== TV SERIES PAGE ======================== -->
<div class="page" id="series">
    <section class="series-hero">
        <div class="hero-content" style="max-width:600px; margin-top:60px;">
            <h1 class="hero-title" style="font-size:56px;">TV Series</h1>
            <p class="hero-description">Binge-watch your favorites. From gripping dramas to hilarious comedies, we have it all.</p>
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Popular Series</h2>
            <a href="#" class="view-all-btn">View All →</a>
        </div>
        <div class="movie-grid">
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/rbcGgYn9b0M3b5gRq64f2w1Z9LI.jpg" alt="Severance" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">88%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Severance</h3><div class="movie-meta"><span>S2</span><span class="movie-rating">⭐ 8.8</span></div><div class="movie-genre">Sci-Fi, Drama</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/pB8BM7pdSp6B3DbNI8RHjdkQCJb.jpg" alt="The Last of Us" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">86%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">The Last of Us</h3><div class="movie-meta"><span>S2</span><span class="movie-rating">⭐ 8.6</span></div><div class="movie-genre">Drama, Horror</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/9faGSFi5jam6pDWGNd0p8JcJgXQ.jpg" alt="House of the Dragon" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">84%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">House of the Dragon</h3><div class="movie-meta"><span>S2</span><span class="movie-rating">⭐ 8.4</span></div><div class="movie-genre">Fantasy, Drama</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/wGFUewXPeMerCe7uJiiblENkAAM.jpg" alt="Shogun" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-high">85%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Shōgun</h3><div class="movie-meta"><span>S1</span><span class="movie-rating">⭐ 8.5</span></div><div class="movie-genre">Historical, Drama</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/ztkUQFLlC19CCMYHW9o1zWhJRNq.jpg" alt="Fallout" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">83%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Fallout</h3><div class="movie-meta"><span>S1</span><span class="movie-rating">⭐ 8.3</span></div><div class="movie-genre">Sci-Fi, Action</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/7WBPpVvQ5rXaJ9LIGiMoxEP1SEa.jpg" alt="Slow Horses" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-high">80%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Slow Horses</h3><div class="movie-meta"><span>S4</span><span class="movie-rating">⭐ 8.0</span></div><div class="movie-genre">Spy, Thriller</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/sVuGHNOnJSGzrFpYiWkMUJFkKK6.jpg" alt="The Bear" loading="lazy"><div class="quality-badge">4K</div><div class="score-badge score-high">87%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">The Bear</h3><div class="movie-meta"><span>S3</span><span class="movie-rating">⭐ 8.7</span></div><div class="movie-genre">Drama, Comedy</div></div></div>
            <div class="movie-card"><div class="poster-wrapper"><img src="https://image.tmdb.org/t/p/w500/jtnfNzqZwN4E32FGGxx1YZaBWWf.jpg" alt="Rings of Power" loading="lazy"><div class="quality-badge">HD</div><div class="score-badge score-mid">68%</div></div><div class="play-overlay"><button class="play-button">▶</button><div class="quick-actions"><button class="icon-btn">+</button><button class="icon-btn">👍</button><button class="icon-btn">ℹ</button></div></div><div class="movie-info"><h3 class="movie-title">Rings of Power</h3><div class="movie-meta"><span>S2</span><span class="movie-rating">⭐ 6.8</span></div><div class="movie-genre">Fantasy, Adventure</div></div></div>
        </div>
    </section>
</div>

<!-- ======================== ABOUT PAGE ======================== -->
<div class="page" id="about">
    <section class="hero" style="height:50vh; background: linear-gradient(to right,rgba(10,10,10,0.97) 40%,rgba(10,10,10,0.5) 70%,transparent), url('https://image.tmdb.org/t/p/original/8cdWjvZQUExUUTzyp4t6EDMubfO.jpg') center/cover no-repeat; display:flex; align-items:center; padding:0 5%;">
        <div class="hero-content" style="max-width:600px; margin-top:60px;">
            <h1 class="hero-title" style="font-size:56px;">About MovieHub</h1>
            <p class="hero-description">Your premier destination for streaming entertainment</p>
        </div>
    </section>
    <section class="section">
        <div class="about-content">
            <img src="https://image.tmdb.org/t/p/original/aosm8NMQ3UyoBVpSxyimorCQykC.jpg" alt="About" class="about-image">
            <div class="about-text">
                <h2>Welcome to MovieHub</h2>
                <p>MovieHub is the leading streaming platform offering unlimited access to thousands of movies and TV series. Since our launch in 2020, we've been dedicated to bringing you the best entertainment experience right to your screen.</p>
                <p>Our mission is to make quality entertainment accessible to everyone, anywhere, at any time. With our vast library spanning every genre imaginable, there's always something new to discover.</p>
                <p>We pride ourselves on our cutting-edge technology, delivering crystal-clear 4K streaming, personalized recommendations, and a seamless viewing experience across all your devices.</p>
                <button class="btn btn-primary">Join Now</button>
            </div>
        </div>
        <div class="stats-grid">
            <div class="stat-card"><div class="stat-number">10K+</div><div class="stat-label">Movies & Series</div></div>
            <div class="stat-card"><div class="stat-number">5M+</div><div class="stat-label">Active Users</div></div>
            <div class="stat-card"><div class="stat-number">150+</div><div class="stat-label">Countries</div></div>
        </div>
    </section>
</div>

<!-- ======================== CONTACT PAGE ======================== -->
<div class="page" id="contact">
    <section class="hero" style="height:50vh; background: linear-gradient(to right,rgba(10,10,10,0.97) 40%,rgba(10,10,10,0.5)), url('https://image.tmdb.org/t/p/original/rbcGgYn9b0M3b5gRq64f2w1Z9LI.jpg') center/cover no-repeat; display:flex; align-items:center; padding:0 5%;">
        <div class="hero-content" style="max-width:600px; margin-top:60px;">
            <h1 class="hero-title" style="font-size:56px;">Get in Touch</h1>
            <p class="hero-description">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </section>
    <section class="section">
        <div class="contact-content">
            <div class="contact-info">
                <h2>Contact Information</h2>
                <p>Have questions? We're here to help. Reach out to us through any of the following channels.</p>
                <div class="contact-item"><div class="contact-icon">📧</div><div class="contact-details"><h4>Email Us</h4><p>support@moviehub.com</p></div></div>
                <div class="contact-item"><div class="contact-icon">📞</div><div class="contact-details"><h4>Call Us</h4><p>+1 (555) 123-4567</p></div></div>
                <div class="contact-item"><div class="contact-icon">📍</div><div class="contact-details"><h4>Visit Us</h4><p>123 Entertainment Ave, Los Angeles, CA 90001</p></div></div>
                <div class="contact-item"><div class="contact-icon">🕐</div><div class="contact-details"><h4>Working Hours</h4><p>Monday - Friday: 9AM - 6PM PST</p></div></div>
            </div>
            <div class="contact-form">
                <h3 style="margin-bottom:25px;font-size:24px;">Send us a Message</h3>
                <form>
                    <div class="form-group"><label>Full Name</label><input type="text" placeholder="John Doe" required></div>
                    <div class="form-group"><label>Email Address</label><input type="email" placeholder="john@example.com" required></div>
                    <div class="form-group"><label>Subject</label><input type="text" placeholder="How can we help?" required></div>
                    <div class="form-group"><label>Message</label><textarea placeholder="Tell us more about your inquiry..." required></textarea></div>
                    <button type="submit" class="submit-btn">Send Message</button>
                </form>
            </div>
        </div>
    </section>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="footer-content">
        <div class="footer-about">
            <h3>MovieHub</h3>
            <p>Your ultimate streaming destination. Watch unlimited movies and TV series on any device. Stream anywhere, anytime.</p>
            <div class="social-links">
                <a href="#" class="social-link">📘</a>
                <a href="#" class="social-link">🐦</a>
                <a href="#" class="social-link">📷</a>
                <a href="#" class="social-link">▶️</a>
            </div>
        </div>
        <div class="footer-section">
            <h4>Quick Links</h4>
            <ul class="footer-links">
                <li><a onclick="showPage('home')">Home</a></li>
                <li><a onclick="showPage('movies')">Movies</a></li>
                <li><a onclick="showPage('series')">TV Series</a></li>
                <li><a onclick="showPage('about')">About Us</a></li>
                <li><a onclick="showPage('contact')">Contact</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Categories</h4>
            <ul class="footer-links">
                <li><a href="#">Action</a></li><li><a href="#">Comedy</a></li>
                <li><a href="#">Drama</a></li><li><a href="#">Horror</a></li><li><a href="#">Sci-Fi</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h4>Support</h4>
            <ul class="footer-links">
                <li><a href="#">Help Center</a></li><li><a href="#">Terms of Service</a></li>
                <li><a href="#">Privacy Policy</a></li><li><a href="#">FAQ</a></li><li><a href="#">Feedback</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; 2026 MovieHub. All rights reserved. Made with ❤️ for movie lovers worldwide.</p>
    </div>
</footer>

<script>
    // ===================== PAGE NAVIGATION =====================
    function showPage(pageId) {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.getElementById(pageId).classList.add('active');
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        if (event && event.target) event.target.classList.add('active');
        window.scrollTo({ top: 0, behavior: 'smooth' });
        document.getElementById('navMenu').classList.remove('active');
    }

    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
    });

    document.getElementById('hamburger').addEventListener('click', function() {
        document.getElementById('navMenu').classList.toggle('active');
        const spans = this.querySelectorAll('span');
        const open = document.getElementById('navMenu').classList.contains('active');
        spans[0].style.transform = open ? 'rotate(45deg) translate(5px,5px)' : 'none';
        spans[1].style.opacity = open ? '0' : '1';
        spans[2].style.transform = open ? 'rotate(-45deg) translate(7px,-6px)' : 'none';
    });

    // ===================== HERO SLIDESHOW =====================
    const TOTAL_SLIDES = 4;
    const SLIDE_DURATION = 6000; // ms
    let currentSlide = 0;
    let slideTimer = null;
    let isTransitioning = false;

    function goToSlide(index) {
        if (isTransitioning || index === currentSlide) return;
        isTransitioning = true;

        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.slide-dot');
        const thumbs = document.querySelectorAll('.slide-thumb');

        slides[currentSlide].classList.remove('active');
        dots[currentSlide].classList.remove('active');
        thumbs[currentSlide].classList.remove('active');

        currentSlide = (index + TOTAL_SLIDES) % TOTAL_SLIDES;

        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
        thumbs[currentSlide].classList.add('active');

        // Reset and restart progress bar
        const prog = document.getElementById('slideProgress');
        prog.classList.remove('animating');
        prog.style.width = '0%';
        void prog.offsetWidth; // reflow to restart animation
        prog.classList.add('animating');

        setTimeout(() => { isTransitioning = false; }, 1000);

        // Restart auto timer
        clearTimeout(slideTimer);
        slideTimer = setTimeout(nextSlide, SLIDE_DURATION);
    }

    function changeSlide(dir) {
        goToSlide(currentSlide + dir);
    }

    function nextSlide() {
        goToSlide((currentSlide + 1) % TOTAL_SLIDES);
    }

    // Start slideshow
    function startSlideshow() {
        const prog = document.getElementById('slideProgress');
        prog.classList.add('animating');
        slideTimer = setTimeout(nextSlide, SLIDE_DURATION);
    }

    // Pause on hover
    document.getElementById('heroSlideshow').addEventListener('mouseenter', () => {
        clearTimeout(slideTimer);
        document.getElementById('slideProgress').style.animationPlayState = 'paused';
    });
    document.getElementById('heroSlideshow').addEventListener('mouseleave', () => {
        document.getElementById('slideProgress').style.animationPlayState = 'running';
        slideTimer = setTimeout(nextSlide, SLIDE_DURATION);
    });

    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') changeSlide(-1);
        if (e.key === 'ArrowRight') changeSlide(1);
    });

    // Touch / swipe support
    let touchStartX = 0;
    const slideshow = document.getElementById('heroSlideshow');
    slideshow.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    slideshow.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 50) changeSlide(diff > 0 ? 1 : -1);
    });

    startSlideshow();

    // ===================== GENRE TAG TOGGLE =====================
    document.querySelectorAll('.genre-tag').forEach(tag => {
        tag.addEventListener('click', function() { this.classList.toggle('active'); });
    });

    // ===================== MOVIE CARD INTERACTIONS =====================
    document.querySelectorAll('.movie-card').forEach(card => {
        card.addEventListener('click', function(e) {
            if (!e.target.closest('.play-button') && !e.target.closest('.icon-btn')) {
                const title = this.querySelector('.movie-title')?.textContent;
                if (title) alert(`Opening: ${title}`);
            }
        });
    });

    document.querySelectorAll('.play-button, .btn-primary').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            alert('🎬 Starting playback...');
        });
    });

    document.querySelectorAll('.icon-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const actions = ['Added to watchlist! ✅', 'Liked! 👍', 'More info coming soon ℹ️'];
            const idx = Array.from(this.parentElement.children).indexOf(this);
            alert(actions[idx] || 'Action performed');
        });
    });

    const form = document.querySelector('.contact-form form');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('✅ Thank you! Your message has been sent successfully.');
            this.reset();
        });
    }

    // Fallback for broken poster images
    document.querySelectorAll('.poster-wrapper img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            this.parentElement.style.background = 'linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%)';
            if (!this.parentElement.querySelector('.fallback-icon')) {
                this.parentElement.insertAdjacentHTML('beforeend', '<div class="fallback-icon" style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.2);font-size:60px;">🎬</div>');
            }
        });
    });
</script>
</body>
</html>