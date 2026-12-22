<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Welcome to {{ $welcome['school_name'] }}.">
    <title>{{ $welcome['school_name'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
    @php($appTheme = app(\App\Http\Controllers\WelcomePageController::class)->theme())
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    <style>:root { --theme-brand: {{ $appTheme['brand'] }}; --theme-accent: {{ $appTheme['accent'] }}; --theme-brand-contrast: {{ $appTheme['brand_contrast'] }}; }</style>
</head>
<body style="--green: {{ $welcome['brand_color'] }}; --gold: {{ $welcome['accent_color'] }}">
<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-light container" aria-label="Main navigation">
        <a class="navbar-brand" href="#home"><img src="{{ asset($welcome['school_logo'] ?: 'images/welcome-logo.png') }}" alt="{{ $welcome['school_name'] }}"></a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#schoolNavigation" aria-controls="schoolNavigation" aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars"></i></button>
        <div class="collapse navbar-collapse" id="schoolNavigation"><ul class="navbar-nav ml-auto align-items-lg-center">
            <li class="nav-item"><a class="nav-link" href="#about">About our school</a></li>
            <li class="nav-item"><a class="nav-link" href="#values">Mission &amp; values</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            <li class="nav-item ml-lg-2"><a class="btn btn-brand" href="{{ route('login') }}">School portal <i class="fas fa-arrow-right ml-1"></i></a></li>
        </ul></div>
    </nav>
</header>
<main>
    <section class="hero" id="home">
        <div class="hero-image" role="img" aria-label="{{ $welcome['school_name'] }}" style="background-image:url('{{ asset($welcome['hero_image']) }}')"></div><div class="hero-shade"></div>
        <div class="container hero-content"><div class="hero-copy">
            <span class="eyebrow"><i class="fas fa-school"></i> {{ $welcome['eyebrow'] }}</span>
            <h1>{{ $welcome['school_name'] }}@if($welcome['school_motto'])<br><span>{{ $welcome['school_motto'] }}</span>@endif</h1>
            <p>{{ $welcome['hero_body'] }}</p>
            <div class="hero-actions"><a class="btn btn-brand btn-lg" href="#about">{{ $welcome['primary_button'] }}</a><a class="btn btn-hero-outline btn-lg" href="{{ route('login') }}">School portal</a></div>
        </div></div>
    </section>
    <section class="section-space" id="about"><div class="container"><div class="row align-items-center">
        <div class="col-lg-8"><span class="section-kicker">Welcome to our school</span><h2>{{ $welcome['about_title'] }}</h2><p class="lead-copy">{{ $welcome['about_body'] }}</p></div>
        <div class="col-lg-4"><div class="contact-card">
            @if($welcome['school_address'])<div><i class="fas fa-location-dot"></i><span><small>Address</small><strong>{{ $welcome['school_address'] }}</strong></span></div>@endif
            @if($welcome['school_phone'])<div><i class="fas fa-phone"></i><span><small>Call us</small><strong>{{ $welcome['school_phone'] }}</strong></span></div>@endif
            @if($welcome['school_email'])<div><i class="fas fa-envelope"></i><span><small>Email</small><strong>{{ $welcome['school_email'] }}</strong></span></div>@endif
        </div></div>
    </div></div></section>
    <section class="purpose-section" id="values"><div class="container">
        <div class="section-heading text-center"><span class="section-kicker">What guides us</span><h2>Our mission, vision and values</h2></div>
        <div class="row">
            <div class="col-lg-4 mb-4"><article class="purpose-card"><span class="purpose-icon"><i class="fas fa-bullseye" aria-hidden="true"></i></span><h3>Our mission</h3><p>{{ $welcome['mission'] }}</p></article></div>
            <div class="col-lg-4 mb-4"><article class="purpose-card"><span class="purpose-icon"><i class="fas fa-eye" aria-hidden="true"></i></span><h3>Our vision</h3><p>{{ $welcome['vision'] }}</p></article></div>
            <div class="col-lg-4 mb-4"><article class="purpose-card"><span class="purpose-icon"><i class="fas fa-heart" aria-hidden="true"></i></span><h3>Our core values</h3><p>{{ $welcome['core_values'] }}</p></article></div>
        </div>
    </div></section>
    <section class="admission-section"><div class="container"><div class="admission-panel"><div><span class="section-kicker light">{{ $welcome['admission_title'] }}</span><h2>{{ $welcome['admission_title'] }}</h2><p>{{ $welcome['admission_body'] }}</p><div class="hero-actions"><a class="btn btn-gold btn-lg" href="{{ route('login') }}">Access the school portal</a></div></div><div class="admission-image"><img src="{{ asset($welcome['hero_image']) }}" alt="{{ $welcome['school_name'] }}"></div></div></div></section>
    <section class="section-space contact-section" id="contact"><div class="container"><div class="row"><div class="col-lg-5"><span class="section-kicker">Contact</span><h2>Get in touch with {{ $welcome['school_name'] }}.</h2></div><div class="col-lg-6 offset-lg-1"><div class="contact-card">
        @if($welcome['school_address'])<div><i class="fas fa-location-dot"></i><span><small>Visit us</small><strong>{{ $welcome['school_address'] }}</strong></span></div>@endif
        @if($welcome['school_phone'])<div><i class="fas fa-phone"></i><span><small>Call us</small><strong>{{ $welcome['school_phone'] }}</strong></span></div>@endif
        @if($welcome['school_email'])<div><i class="fas fa-envelope"></i><span><small>Email us</small><strong>{{ $welcome['school_email'] }}</strong></span></div>@endif
    </div></div></div></div></section>
</main>
<footer class="site-footer"><div class="container footer-grid"><div class="footer-brand"><img src="{{ asset($welcome['school_logo'] ?: 'images/welcome-logo.png') }}" alt=""><span><strong>{{ $welcome['school_name'] }}</strong><small>{{ $welcome['school_motto'] }}</small></span></div><p>&copy; {{ date('Y') }} {{ $welcome['school_name'] }}. All rights reserved.</p><a href="#home">Back to top <i class="fas fa-arrow-up"></i></a></div></footer>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script><script src="{{ asset('js/bootstrap.min.js') }}"></script>
</body>
</html>
