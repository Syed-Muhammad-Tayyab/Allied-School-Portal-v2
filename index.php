<?php
// Allied School Portal — Public Landing Page
// Developed by Syed Muhammad Tayyab
require_once __DIR__ . '/config/db.php';
startSecureSession();
if (currentAdmin() || currentStudent()) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allied School Portal — Excellence in Education</title>
    <meta name="description" content="Allied School — Nursery to Matric. Announcements, admissions, classes, notes and digital fee challans in one secure portal.">
    <meta name="author" content="Syed Muhammad Tayyab">
    <meta name="theme-color" content="#0a1628">
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/svg+xml" href="app-icon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    :root {
        --navy: #0a1628;
        --navy2: #0f2040;
        --sky: #29ABE2;
        --sky2: #1a8ab8;
        --gold: #C9A84C;
        --gold2: #e8c55a;
        --white: #f8f9ff;
        --text2: rgba(255,255,255,0.65);
    }
    html, body { height:100%; overflow-x:hidden; }
    body { font-family:'DM Sans', sans-serif; background:var(--navy); color:#fff; }



    /* ── GRAIN OVERLAY ── */
    body::after {
        content:''; position:fixed; inset:0; z-index:1; pointer-events:none;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        opacity:0.3;
    }

    /* ── LANDING SECTION ── */
    #landing {
        position:relative; z-index:10;
        min-height:100vh; display:flex; flex-direction:column;
    }

    /* TOP BAR */
    .topbar {
        padding:18px 60px; display:flex; justify-content:space-between; align-items:center;
        position:relative; z-index:20;
        background:linear-gradient(to bottom, rgba(10,22,40,0.9), transparent);
    }
    .brand {
        font-family:'Playfair Display', serif;
        font-size:1.4em; font-weight:900; letter-spacing:.02em;
        color:#fff;
    }
    .brand span { color:var(--gold); }
    .topbar-links { display:flex; gap:32px; align-items:center; }
    .topbar-links a { color:var(--text2); font-size:.88em; font-weight:500; text-decoration:none; transition:color .2s; }
    .topbar-links a:hover { color:#fff; }
    .topbar-btn {
        background:transparent; border:1.5px solid rgba(201,168,76,0.5);
        color:var(--gold); padding:9px 22px; border-radius:50px;
        font-family:'DM Sans',sans-serif; font-size:.88em; font-weight:700;
        cursor:pointer; transition:all .25s; letter-spacing:.04em;
    }
    .topbar-btn:hover { background:var(--gold); color:var(--navy); border-color:var(--gold); }

    /* HERO */
    .hero {
        flex:1; display:flex; align-items:center; justify-content:center;
        padding:80px 60px 130px;
        position:relative;
    }
    .hero-inner { text-align:center; max-width:780px; position:relative; z-index:5; }

    /* Badge */
    .hero-badge {
        display:inline-flex; align-items:center; gap:8px;
        background:rgba(201,168,76,0.12); border:1px solid rgba(201,168,76,0.35);
        border-radius:50px; padding:7px 18px; font-size:.8em; color:var(--gold);
        font-weight:600; letter-spacing:.08em; text-transform:uppercase;
        margin-bottom:28px;
        animation: fadeUp .8s ease both;
    }
    .hero-badge::before { content:'✦'; font-size:.75em; }

    /* Headline */
    .hero-headline {
        font-family:'Playfair Display', serif;
        font-size:clamp(3em, 7vw, 5.5em);
        font-weight:900; line-height:1.05;
        margin-bottom:22px;
        animation: fadeUp .8s .15s ease both;
    }
    .hero-headline .line1 { display:block; color:#fff; }
    .hero-headline .line2 { display:block; background:linear-gradient(135deg, var(--sky), var(--gold)); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

    .hero-sub {
        font-size:1.1em; color:var(--text2); line-height:1.75;
        max-width:520px; margin:0 auto 40px;
        font-weight:300;
        animation: fadeUp .8s .3s ease both;
    }

    /* CTA Buttons */
    .hero-cta {
        display:flex; gap:14px; justify-content:center; flex-wrap:wrap;
        animation: fadeUp .8s .45s ease both;
    }
    .btn-enter {
        background:linear-gradient(135deg, var(--sky), var(--sky2));
        color:#fff; border:none; padding:16px 38px; border-radius:50px;
        font-family:'DM Sans',sans-serif; font-size:1em; font-weight:700;
        cursor:pointer; transition:all .3s; letter-spacing:.03em;
        box-shadow:0 8px 32px rgba(41,171,226,0.35);
    }
    .btn-enter:hover { transform:translateY(-3px); box-shadow:0 14px 40px rgba(41,171,226,0.5); }
    .btn-explore {
        background:transparent; color:#fff; border:1.5px solid rgba(255,255,255,0.25);
        padding:16px 32px; border-radius:50px;
        font-family:'DM Sans',sans-serif; font-size:1em; font-weight:500;
        cursor:pointer; transition:all .25s; letter-spacing:.03em;
    }
    .btn-explore:hover { background:rgba(255,255,255,0.08); border-color:rgba(255,255,255,0.5); }

    /* FLOATING STATS */
    .hero-stats {
        display:flex; gap:40px; justify-content:center; margin-top:64px;
        animation: fadeUp .8s .6s ease both;
        padding-top:40px; border-top:1px solid rgba(255,255,255,0.08);
    }
    .hstat { text-align:center; }
    .hstat-num { font-family:'Playfair Display',serif; font-size:2.2em; font-weight:900; color:var(--gold); }
    .hstat-lbl { font-size:.78em; color:var(--text2); font-weight:500; letter-spacing:.06em; text-transform:uppercase; margin-top:3px; }

    /* SCROLL INDICATOR */
    .scroll-hint {
        position:absolute; bottom:24px; left:50%; transform:translateX(-50%);
        display:flex; flex-direction:column; align-items:center; gap:6px;
        color:var(--text2); font-size:.75em; letter-spacing:.1em; text-transform:uppercase;
        animation: bounce 2s infinite;
    }
    .scroll-hint::after {
        content:''; width:1px; height:40px;
        background:linear-gradient(to bottom, rgba(255,255,255,0.4), transparent);
    }

    /* FEATURES STRIP */
    .features-strip {
        position:relative; z-index:10;
        background:rgba(15,32,64,0.85);
        backdrop-filter:blur(20px);
        border-top:1px solid rgba(201,168,76,0.15);
        border-bottom:1px solid rgba(201,168,76,0.15);
        padding:28px 60px;
    }
    .features-inner { display:flex; gap:0; justify-content:center; flex-wrap:wrap; }
    .feat-item {
        display:flex; align-items:center; gap:10px;
        padding:8px 32px; font-size:.88em; color:var(--text2); font-weight:500;
        border-right:1px solid rgba(255,255,255,0.08);
    }
    .feat-item:last-child { border-right:none; }
    .feat-item span:first-child { font-size:1.2em; }

    /* BOTTOM BAR */
    .bottom-bar {
        position:relative; z-index:10;
        padding:20px 60px; display:flex; justify-content:space-between; align-items:center;
        background:linear-gradient(to top, rgba(10,22,40,0.95), transparent);
        font-size:.8em; color:var(--text2);
    }



    /* ── LOGIN MODAL ── */
    #login-overlay {
        position:fixed; inset:0; z-index:100;
        background:rgba(8,15,30,0.82); backdrop-filter:blur(18px);
        display:none; align-items:center; justify-content:center;
        animation:none;
    }
    #login-overlay.show { display:flex; }
    .login-card {
        background:linear-gradient(145deg, rgba(15,32,64,0.98), rgba(10,22,40,0.99));
        border:1px solid rgba(201,168,76,0.25);
        border-radius:24px; padding:48px 44px;
        width:100%; max-width:420px;
        box-shadow:0 40px 80px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.04);
        animation:cardIn .35s cubic-bezier(.17,.67,.3,1.2) both;
    }
    @keyframes cardIn {
        from { transform:scale(.9) translateY(20px); opacity:0; }
        to   { transform:scale(1) translateY(0);     opacity:1; }
    }
    .login-logo {
        text-align:center; margin-bottom:28px;
    }
    .login-logo .icon { font-size:2.8em; margin-bottom:8px; }
    .login-logo h2 { font-family:'Playfair Display',serif; font-size:1.5em; color:#fff; font-weight:700; }
    .login-logo p { color:var(--text2); font-size:.85em; margin-top:4px; }

    /* Login tabs */
    .login-tabs {
        display:flex; background:rgba(255,255,255,0.06); border-radius:12px; padding:4px;
        margin-bottom:24px; border:1px solid rgba(255,255,255,0.08);
    }
    .login-tabs button {
        flex:1; padding:10px; border:none; background:transparent;
        color:rgba(255,255,255,0.55); font-family:'DM Sans',sans-serif;
        font-size:.88em; font-weight:600; cursor:pointer; border-radius:9px; transition:all .2s;
    }
    .login-tabs button.active {
        background:linear-gradient(135deg, var(--sky), var(--sky2));
        color:#fff; box-shadow:0 4px 12px rgba(41,171,226,0.35);
    }

    /* Form fields */
    .lf-group { margin-bottom:16px; }
    .lf-group label {
        display:block; font-size:.75em; font-weight:700; color:rgba(201,168,76,0.8);
        text-transform:uppercase; letter-spacing:.07em; margin-bottom:7px;
    }
    .lf-group input {
        width:100%; padding:13px 16px;
        background:rgba(255,255,255,0.06); border:1.5px solid rgba(255,255,255,0.1);
        border-radius:12px; color:#fff; font-family:'DM Sans',sans-serif; font-size:.93em;
        outline:none; transition:border-color .2s, box-shadow .2s;
    }
    .lf-group input:focus { border-color:var(--sky); box-shadow:0 0 0 3px rgba(41,171,226,0.15); }
    .lf-group input::placeholder { color:rgba(255,255,255,0.3); }
    .login-btn {
        width:100%; padding:14px; margin-top:8px;
        background:linear-gradient(135deg, var(--sky), var(--sky2));
        color:#fff; border:none; border-radius:12px;
        font-family:'DM Sans',sans-serif; font-size:1em; font-weight:700;
        cursor:pointer; transition:all .25s; letter-spacing:.03em;
        box-shadow:0 6px 20px rgba(41,171,226,0.3);
    }
    .login-btn:hover { transform:translateY(-2px); box-shadow:0 10px 28px rgba(41,171,226,0.45); }
    .login-error { color:#ff6b6b; font-size:.82em; margin-top:10px; text-align:center; font-weight:600; }
    .login-close {
        position:absolute; top:16px; right:20px;
        background:rgba(255,255,255,0.08); border:none; color:rgba(255,255,255,0.6);
        width:34px; height:34px; border-radius:50%; font-size:1em;
        cursor:pointer; transition:all .2s; display:flex; align-items:center; justify-content:center;
    }
    .login-close:hover { background:rgba(255,71,87,0.3); color:#fff; }
    #login-overlay { position:fixed; } /* fix for child absolute */
    .login-card { position:relative; }

    /* ── DASHBOARD SHELL (shown after login) ── */
    #app-shell {
        display:none;
        min-height:100vh;
    }

    /* ── ANIMATIONS ── */
    @keyframes fadeUp {
        from { opacity:0; transform:translateY(24px); }
        to   { opacity:1; transform:translateY(0); }
    }
    @keyframes ringRotate { to { transform:translate(-50%,-50%) rotate(360deg); } }
    @keyframes bounce {
        0%,100% { transform:translateX(-50%) translateY(0); }
        50%      { transform:translateX(-50%) translateY(8px); }
    }
    @keyframes floatUp {
        0%   { transform:translateY(0) scale(1); opacity:.7; }
        100% { transform:translateY(-100vh) scale(.5); opacity:0; }
    }
    @keyframes pulse { 0%,100%{opacity:.7} 50%{opacity:1} }

    /* ── CONTENT SECTIONS (About / Academics / Contact) ── */
    .land-section { position:relative; z-index:10; padding:90px 60px; }
    .land-section.alt { background:rgba(15,32,64,0.55); border-top:1px solid rgba(201,168,76,0.12); border-bottom:1px solid rgba(201,168,76,0.12); }
    .land-inner { max-width:1120px; margin:0 auto; }
    .two-col { display:grid; grid-template-columns:1.1fr 1fr; gap:56px; align-items:center; }
    .eyebrow { color:var(--gold); font-size:.78em; font-weight:700; letter-spacing:.14em; text-transform:uppercase; margin-bottom:12px; }
    .center { text-align:center; }
    .land-title { font-family:'Playfair Display',serif; font-size:clamp(2em,4vw,2.8em); line-height:1.15; margin-bottom:18px; }
    .land-title span { background:linear-gradient(135deg,var(--sky),var(--gold)); -webkit-background-clip:text; background-clip:text; -webkit-text-fill-color:transparent; }
    .land-text { color:var(--text2); line-height:1.8; font-weight:300; margin-bottom:26px; }
    .land-actions { display:flex; gap:12px; flex-wrap:wrap; }
    .land-actions a { text-decoration:none; display:inline-flex; align-items:center; gap:8px; }
    .about-cards { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    .mini-card { background:rgba(255,255,255,0.04); border:1px solid rgba(201,168,76,0.2); border-radius:18px; padding:24px; display:flex; flex-direction:column; gap:6px; transition:transform .25s, border-color .25s; }
    .mini-card:hover { transform:translateY(-4px); border-color:var(--gold); }
    .mini-card i { color:var(--sky); font-size:1.5em; }
    .mini-card strong { font-family:'Playfair Display',serif; font-size:2em; color:var(--gold); }
    .mini-card span { color:var(--text2); font-size:.85em; }
    .explore-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-top:34px; }
    .explore-card { text-decoration:none; color:#fff; background:linear-gradient(160deg,rgba(41,171,226,0.10),rgba(201,168,76,0.06)); border:1px solid rgba(255,255,255,0.08); border-radius:18px; padding:26px 22px; transition:all .25s; }
    .explore-card:hover { transform:translateY(-5px); border-color:rgba(41,171,226,0.5); box-shadow:0 14px 40px rgba(41,171,226,0.15); }
    .explore-card i { font-size:1.7em; color:var(--gold); margin-bottom:14px; }
    .explore-card h3 { font-size:1.05em; margin-bottom:6px; }
    .explore-card p { color:var(--text2); font-size:.85em; line-height:1.6; }
    .latest-news { margin-top:40px; display:grid; grid-template-columns:repeat(3,1fr); gap:14px; }
    .ln-title { grid-column:1/-1; font-family:'Playfair Display',serif; font-size:1.3em; margin-bottom:4px; }
    .ln-item { text-decoration:none; color:#fff; padding:18px; border-radius:14px; background:rgba(255,255,255,0.04); border-left:3px solid var(--gold); display:flex; flex-direction:column; gap:6px; transition:background .2s; }
    .ln-item:hover { background:rgba(255,255,255,0.08); }
    .ln-kind { font-size:.7em; color:var(--sky); text-transform:uppercase; letter-spacing:.1em; font-weight:700; }
    .ln-item small { color:var(--text2); }
    .contact-list { list-style:none; display:flex; flex-direction:column; gap:12px; color:var(--text2); }
    .contact-list i { color:var(--gold); width:22px; }
    .contact-list a { color:var(--sky); text-decoration:none; }
    .contact-form { display:flex; flex-direction:column; gap:12px; background:rgba(15,32,64,0.75); border:1px solid rgba(201,168,76,0.2); border-radius:22px; padding:30px; }
    .contact-form input, .contact-form textarea { width:100%; padding:13px 16px; background:rgba(255,255,255,0.06); border:1.5px solid rgba(255,255,255,0.1); border-radius:12px; color:#fff; font-family:'DM Sans',sans-serif; font-size:.93em; outline:none; resize:vertical; }
    .contact-form input:focus, .contact-form textarea:focus { border-color:var(--sky); }
    .contact-form input::placeholder, .contact-form textarea::placeholder { color:rgba(255,255,255,0.35); }
    .cf-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .hp { position:absolute !important; left:-9999px !important; }
    html { scroll-behavior:smooth; }

    /* ── RESPONSIVE ── */
    @media(max-width:768px) {
        .topbar { padding:16px 24px; }
        .topbar-links a { display:none; }
        .hero { padding:60px 24px 40px; }
        .hero-stats { gap:24px; }
        .features-strip { padding:20px 24px; }
        .features-inner { gap:0; }
        .feat-item { padding:8px 16px; font-size:.78em; }
        .bottom-bar { padding:16px 24px; flex-direction:column; gap:8px; text-align:center; }
        .land-section { padding:60px 24px; }
        .two-col { grid-template-columns:1fr; gap:32px; }
        .explore-grid, .latest-news { grid-template-columns:1fr 1fr; }
        .cf-row { grid-template-columns:1fr; }
    }
    @media(max-width:520px) { .explore-grid, .latest-news, .about-cards { grid-template-columns:1fr; } }
    </style>
</head>
<body data-theme="light">


<!-- ══════════ LANDING PAGE ══════════ -->
<div id="landing">
    <!-- Top Bar -->
    <div class="topbar">
        <div class="brand">Allied<span>School</span></div>
        <div class="topbar-links">
            <a href="#about">About</a>
            <a href="#academics">Academics</a>
            <a href="admissions.php">Admissions</a>
            <a href="#contact">Contact</a>
            <button class="topbar-btn" onclick="showLogin()"><i class="fa-solid fa-lock"></i> Admin Login</button>
        </div>
    </div>

    <!-- Hero -->
    <div class="hero">
        <div class="hero-inner">
            <div class="hero-badge">Est. 1995 — Shaping Future Leaders</div>
            <h1 class="hero-headline">
                <span class="line1">Excellence in</span>
                <span class="line2">Education</span>
            </h1>
            <p class="hero-sub">A premier institution delivering world-class education from Nursery through Matric. Where knowledge meets character and ambition meets opportunity.</p>
            <div class="hero-cta">
                <button class="btn-enter" onclick="showLogin()"><i class="fa-solid fa-school"></i> Enter School Portal</button>
                <button class="btn-explore" onclick="location.href='announcements.php'"><i class="fa-regular fa-eye"></i> Browse as Guest</button>
                <button class="btn-explore" onclick="scrollToFeatures()">Explore ↓</button>
            </div>
            <div class="hero-stats">
                <div class="hstat"><div class="hstat-num">1200+</div><div class="hstat-lbl">Students</div></div>
                <div class="hstat"><div class="hstat-num">85+</div><div class="hstat-lbl">Faculty</div></div>
                <div class="hstat"><div class="hstat-num">28</div><div class="hstat-lbl">Years Legacy</div></div>
                <div class="hstat"><div class="hstat-num">100%</div><div class="hstat-lbl">Board Results</div></div>
            </div>
        </div>
        <div class="scroll-hint">Scroll</div>
    </div>

    <div class="features-strip" id="features">
        <div class="features-inner">
            <div class="feat-item"><span><i class="fa-solid fa-user-graduate"></i></span> Expert Faculty</div>
            <div class="feat-item"><span><i class="fa-solid fa-book-open"></i></span> Rich Curriculum</div>
            <div class="feat-item"><span><i class="fa-solid fa-credit-card"></i></span> Digital Challan System</div>
            <div class="feat-item"><span><i class="fa-solid fa-trophy"></i></span> Award Winning</div>
            <div class="feat-item"><span><i class="fa-solid fa-bus"></i></span> School Transport</div>
            <div class="feat-item"><span><i class="fa-solid fa-shield-halved"></i></span> Secure Portal</div>
        </div>
    </div>

    <!-- About -->
    <section class="land-section" id="about">
        <div class="land-inner two-col">
            <div>
                <div class="eyebrow">About Allied School</div>
                <h2 class="land-title">Where knowledge meets <span>character</span></h2>
                <p class="land-text">For nearly three decades Allied School has prepared students from Nursery through Matric with a balanced mix of strong academics, sports, co-curricular clubs and values. Our portal keeps parents, students and staff connected — announcements, class notes, past papers, transport routes and fee challans are always one click away.</p>
                <div class="land-actions">
                    <a class="btn-enter" href="admissions.php"><i class="fa-solid fa-id-card"></i> Apply for Admission</a>
                    <a class="btn-explore" href="teachers.php">Meet our Faculty</a>
                </div>
            </div>
            <div class="about-cards">
                <div class="mini-card"><i class="fa-solid fa-chalkboard-user"></i><strong id="st-teachers">—</strong><span>Faculty members</span></div>
                <div class="mini-card"><i class="fa-solid fa-school"></i><strong id="st-classes">—</strong><span>Classes</span></div>
                <div class="mini-card"><i class="fa-solid fa-bullhorn"></i><strong id="st-news">—</strong><span>Latest updates</span></div>
                <div class="mini-card"><i class="fa-solid fa-futbol"></i><strong id="st-sports">—</strong><span>Sports &amp; clubs</span></div>
            </div>
        </div>
    </section>

    <!-- Academics -->
    <section class="land-section alt" id="academics">
        <div class="land-inner">
            <div class="eyebrow center">Academics</div>
            <h2 class="land-title center">Explore the <span>portal</span></h2>
            <div class="explore-grid">
                <a href="classes.php" class="explore-card"><i class="fa-solid fa-school"></i><h3>Classes &amp; Subjects</h3><p>Subjects, weekly outlines and lecture notes for every class.</p></a>
                <a href="papers.php" class="explore-card"><i class="fa-regular fa-file-lines"></i><h3>Past Papers</h3><p>Previous exam papers to practise before tests.</p></a>
                <a href="announcements.php" class="explore-card"><i class="fa-solid fa-bullhorn"></i><h3>Announcements</h3><p>Exam schedules, holidays and fee deadlines.</p></a>
                <a href="buses.php" class="explore-card"><i class="fa-solid fa-bus"></i><h3>Transport</h3><p>Bus routes and pick-up timings.</p></a>
            </div>
            <div id="latest-news" class="latest-news"></div>
        </div>
    </section>

    <!-- Contact -->
    <section class="land-section" id="contact">
        <div class="land-inner two-col">
            <div>
                <div class="eyebrow">Contact</div>
                <h2 class="land-title">Have a <span>question?</span></h2>
                <p class="land-text">Send us a message and the school office will get back to you. For admissions you can also fill the online form on the Admissions page.</p>
                <ul class="contact-list" id="contact-info"></ul>
            </div>
            <form class="contact-form" onsubmit="sendContact(event)">
                <div class="cf-row"><input id="c-name" placeholder="Your name *" required maxlength="100"><input id="c-phone" placeholder="Phone" maxlength="30"></div>
                <input id="c-email" type="email" placeholder="Email" maxlength="120">
                <input id="c-subject" placeholder="Subject" maxlength="150">
                <textarea id="c-body" rows="4" placeholder="Your message *" required maxlength="3000"></textarea>
                <input id="c-website" tabindex="-1" autocomplete="off" class="hp" aria-hidden="true">
                <button class="login-btn" type="submit" id="c-send">Send Message →</button>
                <div class="login-error" id="c-msg"></div>
            </form>
        </div>
    </section>

    <!-- Bottom Bar -->
    <div class="bottom-bar">
        <span>© <?php echo date('Y'); ?> Allied School Portal. All Rights Reserved.</span>
        <span>Developed by <strong style="color:var(--gold);">Syed Muhammad Tayyab</strong></span>
    </div>
</div>

<!-- ══════════ LOGIN OVERLAY ══════════ -->
<div id="login-overlay">
    <div class="login-card">
        <button class="login-close" onclick="hideLogin()">✕</button>
        <div class="login-logo">
            <div class="icon"><i class="fa-solid fa-school-flag"></i></div>
            <h2>Allied School Portal</h2>
            <p>Sign in to access your portal</p>
        </div>

        <!-- Tabs -->
        <div class="login-tabs" id="login-tabs">
            <button class="active" onclick="setLoginTab('admin',this)"><i class="fa-solid fa-user-shield"></i> Admin</button>
            <button onclick="setLoginTab('student',this)"><i class="fa-solid fa-user-graduate"></i> Student</button>
        </div>

        <!-- Admin Fields -->
        <div id="tab-admin">
            <div class="lf-group"><label>Username</label><input id="l-user" placeholder="Username" autocomplete="username"></div>
            <div class="lf-group"><label>Password</label><input id="l-pass" type="password" placeholder="••••••••" autocomplete="current-password" onkeydown="if(event.key==='Enter')doPortalLogin()"></div>
        </div>

        <!-- Student Fields -->
        <div id="tab-student" style="display:none;">
            <div class="lf-group"><label>Student ID</label><input id="l-sid" placeholder="ALLIED-2025-001"></div>
            <div class="lf-group"><label>Password</label><input id="l-spass" type="password" placeholder="••••••••" onkeydown="if(event.key==='Enter')doPortalLogin()"></div>
        </div>

        <button class="login-btn" onclick="doPortalLogin()">Login to Portal →</button>
        <div class="login-error" id="l-err"></div>
    </div>
</div>

<script>


// ══ AUTH / LOGIN ══
function showLogin() {
    document.getElementById('login-overlay').classList.add('show');
    document.getElementById('l-err').textContent = '';
}
function hideLogin() {
    document.getElementById('login-overlay').classList.remove('show');
}

let currentTab = 'admin';
function setLoginTab(tab, btn) {
    currentTab = tab;
    document.querySelectorAll('#login-tabs button').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-admin').style.display = tab==='admin'?'block':'none';
    document.getElementById('tab-student').style.display = tab==='student'?'block':'none';
    document.getElementById('l-err').textContent = '';
}

// Remove data left in the browser by the old offline (localStorage) version
['allied_users', 'allied_students'].forEach(k => { try { localStorage.removeItem(k); } catch (e) {} });

function esc(v) { return String(v == null ? '' : v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

function doPortalLogin() {
    const errEl = document.getElementById('l-err');
    errEl.textContent = '';
    
    const payload = { loginType: currentTab };
    if (currentTab === 'admin') {
        payload.username = document.getElementById('l-user').value.trim();
        payload.password = document.getElementById('l-pass').value;
    } else {
        payload.studentId = document.getElementById('l-sid').value.trim();
        payload.password = document.getElementById('l-spass').value;
    }
    
    fetch('api/auth.php?action=login', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(res => {
        if (res.success) {
            window.location.href = 'dashboard.php';
        } else {
            errEl.textContent = '❌ ' + (res.error || 'Invalid credentials');
        }
    })
    .catch(err => {
        console.error("Login request failed:", err);
        errEl.textContent = '❌ Connection error.';
    });
}

function scrollToFeatures() {
    document.getElementById('about').scrollIntoView({ behavior:'smooth' });
}

// Live numbers + latest news from the database
fetch('api/get_data.php').then(r => r.json()).then(res => {
    if (!res.success) return;
    const d = res.data;
    const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
    set('st-teachers', (d.teachers || []).length);
    set('st-classes', (d.departments || []).length);
    set('st-news', (d.announcements || []).length + (d.news || []).length);
    set('st-sports', (d.sports || []).length + (d.gaming || []).length);
    const items = [...(d.announcements || []).map(a => ({ ...a, kind: 'Announcement' })), ...(d.news || []).map(n => ({ ...n, kind: 'News' }))]
        .sort((a, b) => String(b.date).localeCompare(String(a.date))).slice(0, 3);
    if (items.length) document.getElementById('latest-news').innerHTML = '<h3 class="ln-title">Latest from school</h3>' + items.map(i =>
        `<a class="ln-item" href="${i.kind === 'News' ? 'news.php' : 'announcements.php'}"><span class="ln-kind">${i.kind}</span><strong>${esc(i.title)}</strong><small>${esc(i.date || '')}</small></a>`).join('');
    const si = d.school_info || {};
    const info = [];
    if (si.addr) info.push(`<li><i class="fa-solid fa-location-dot"></i> ${esc(si.addr)}</li>`);
    if (si.phone) info.push(`<li><i class="fa-solid fa-phone"></i> <a href="tel:${esc(si.phone)}">${esc(si.phone)}</a></li>`);
    if (si.principal) info.push(`<li><i class="fa-solid fa-user-tie"></i> Principal: ${esc(si.principal)}</li>`);
    info.push('<li><i class="fa-regular fa-clock"></i> Mon – Sat, 8:00 AM – 2:00 PM</li>');
    document.getElementById('contact-info').innerHTML = info.join('');
}).catch(() => {});

function sendContact(e) {
    e.preventDefault();
    const msg = document.getElementById('c-msg');
    const btn = document.getElementById('c-send');
    const v = id => document.getElementById(id).value.trim();
    btn.disabled = true;
    fetch('api/messages.php?action=send', {
        method: 'POST', headers: { 'Content-Type': 'application/json' }, credentials: 'same-origin',
        body: JSON.stringify({ name: v('c-name'), phone: v('c-phone'), email: v('c-email'), subject: v('c-subject'), body: v('c-body'), website: v('c-website') })
    }).then(r => r.json()).then(res => {
        btn.disabled = false;
        msg.style.color = res.success ? '#2ed573' : '#ff6b6b';
        msg.textContent = res.success ? '✅ Thank you! Your message has been sent.' : '❌ ' + (res.error || 'Could not send.');
        if (res.success) e.target.reset();
    }).catch(() => { btn.disabled = false; msg.textContent = '❌ Connection error.'; });
}

// Auto-redirect handled by PHP header

// Close on backdrop click
document.getElementById('login-overlay').addEventListener('click', function(e) {
    if (e.target === this) hideLogin();
});
</script>
</body>
</html>
