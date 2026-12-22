<!DOCTYPE html>
<html lang="en"><head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Edunexa is a modern school management system for admissions, academics, finance, exams, and parent engagement.">
  <title>Edunexa | School Management Software</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
  @php($appTheme = app(\App\Http\Controllers\WelcomePageController::class)->theme())
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
  <style>:root { --theme-brand: {{ $appTheme['brand'] }}; --theme-accent: {{ $appTheme['accent'] }}; --theme-brand-contrast: {{ $appTheme['brand_contrast'] }}; }</style>
</head><body style="--green: {{ $welcome['brand_color'] }}; --gold: {{ $welcome['accent_color'] }}">
<header class="site-header"><nav class="navbar navbar-expand-lg navbar-light container" aria-label="Main navigation">
  <a class="navbar-brand" href="#home"><img src="{{ asset('images/welcome-logo.png') }}" alt="Edunexa"></a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation"><i class="fas fa-bars"></i></button>
  <div class="collapse navbar-collapse" id="siteNavigation"><ul class="navbar-nav ml-auto align-items-lg-center">
    <li class="nav-item"><a class="nav-link" href="#about">About</a></li><li class="nav-item"><a class="nav-link" href="#features">Features</a></li><li class="nav-item"><a class="nav-link" href="#modules">Modules</a></li><li class="nav-item"><a class="nav-link" href="#platform">Platform</a></li><li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
    <li class="nav-item ml-lg-2"><a class="btn btn-outline-brand" href="#contact">Book a demo</a></li><li class="nav-item ml-lg-2"><a class="btn btn-brand" href="{{ route('login') }}">Portal login <i class="fas fa-arrow-right ml-1"></i></a></li>
  </ul></div>
</nav></header>
<main>
  <section class="hero" id="home"><div class="hero-image" role="img" aria-label="School management software dashboard" style="background-image:url('{{ asset($welcome['hero_image']) }}')"></div><div class="hero-shade"></div>
    <div class="container hero-content"><div class="hero-copy"><span class="eyebrow"><i class="fas fa-star"></i> {{ $welcome['eyebrow'] }}</span><h1>{{ $welcome['hero_title'] }}<br><span>{{ $welcome['hero_subtitle'] }}</span></h1><p>{{ $welcome['hero_body'] }}</p><div class="hero-actions"><a class="btn btn-brand btn-lg" href="#contact">{{ $welcome['primary_button'] }}</a><a class="btn btn-hero-outline btn-lg" href="{{ route('login') }}"><i class="fas fa-chart-line mr-2"></i>Access portal</a></div></div></div>
    <a class="scroll-cue" href="#about" aria-label="Continue to about section"><span>Discover the platform</span><i class="fas fa-chevron-down"></i></a>
  </section>
  <section class="trust-strip" aria-label="Platform strengths"><div class="container trust-grid">
    <div><i class="fas fa-chalkboard-teacher"></i><span><strong>Operational efficiency</strong><small>Automate routine tasks and reduce admin workload</small></span></div><div><i class="fas fa-book-open-reader"></i><span><strong>Student success</strong><small>Track performance, engagement, and outcomes in real time</small></span></div><div><i class="fas fa-shield-heart"></i><span><strong>Built for growth</strong><small>Scale securely across campuses, teams, and stakeholders</small></span></div>
  </div></section> 
  <section class="section-space" id="about"><div class="containers"><div class="row align-items-center">
    <div class="col-lg-7 mb-4 mb-lg-0"><div class="image-composition"><img src="{{ asset('images/serve.png') }}" alt="Edunexa platform overview"><div class="image-note"><i class="fas fa-seedling"></i><strong>Designed for smarter institutions</strong><span>One platform for every academic process</span></div></div></div>
    <div class="col-lg-4"><span class="section-kicker">Who we serve</span><h2>{{ $welcome['about_title'] }}</h2><p class="lead-copy">{{ $welcome['about_body'] }}</p><div class="value-list">
      <div><span><i class="fas fa-graduation-cap"></i></span><p><strong>Academic excellence</strong>Monitor teaching, assessment, and performance across every class and level.</p></div><div><span><i class="fas fa-compass"></i></span><p><strong>Streamlined operations</strong>Coordinate staff, students, schedules, and school processes from one dashboard.</p></div><div><span><i class="fas fa-lightbulb"></i></span><p><strong>Better decisions</strong>Use real-time insights to improve planning, reporting, and strategic growth.</p></div>
    </div></div>
  </div></div></section>
  <section class="purpose-section" id="platform"><div class="container"><div class="section-heading text-center"><span class="section-kicker">Why institutions choose Edunexa</span><h2>Everything your school needs in one platform.</h2><p>Modern education teams rely on Edunexa to connect administration, teaching, parent engagement, and operational reporting without the usual complexity.</p></div><div class="row">
    <div class="col-md-6 mb-4"><article class="purpose-card"><span class="purpose-icon"><i class="fas fa-eye"></i></span><span class="card-number">01</span><h3>Unified system</h3><p>Manage admissions, academic records, timetable planning, student data, and communication through one secure, central solution.</p></article></div>
    <div class="col-md-6 mb-4"><article class="purpose-card"><span class="purpose-icon"><i class="fas fa-bullseye"></i></span><span class="card-number">02</span><h3>Data-driven operations</h3><p>Gain visibility into enrollment, attendance, examinations, payment activity, and performance trends with actionable dashboards.</p></article></div>
  </div></div></section>
  <section class="section-space" id="features"><div class="container"><div class="section-heading"><span class="section-kicker">Core capabilities</span><h2>Designed to support schools at every stage.</h2><p>Edunexa brings together the tools needed to manage academic delivery, stakeholder communication, and institutional performance.</p></div><div class="academic-grid">
    <article><span>01</span><i class="fas fa-user-plus"></i><h3>Admissions</h3><p>Capture applications, track enrollment stages, and simplify student onboarding.</p></article><article><span>02</span><i class="fas fa-clipboard-check"></i><h3>Assessment</h3><p>Manage exams, scores, grading, and performance reporting with accuracy and speed.</p></article><article><span>03</span><i class="fas fa-wallet"></i><h3>Finance</h3><p>Handle fees, billing, payments, and school revenue processes in one place.</p></article><article><span>04</span><i class="fas fa-people-arrows"></i><h3>Parent portal</h3><p>Keep parents informed through results, notices, and communication touchpoints.</p></article>
  </div></div></section>
  <section class="modules-section" id="modules"><div class="container"><div class="section-heading modules-heading"><span class="section-kicker">Explore the platform</span><h2>Choose the capabilities that fit your institution.</h2><p>Browse the Edunexa modules, see what each includes, and check current availability.</p></div><div class="modules-grid">
    @php
      $welcomeModules = [
        ['name' => 'Core School Operations', 'status' => 'ready', 'description' => 'Essential school administration for users, roles, classes, sections, academic calendar and dashboard operations.', 'features' => [['name' => 'User and access management', 'status' => 'ready'], ['name' => 'Academic sessions and terms', 'status' => 'ready'], ['name' => 'Sections and class management', 'status' => 'ready'], ['name' => 'School dashboard and reports', 'status' => 'ready']]],
        ['name' => 'Admission and Enrollment', 'status' => 'ready', 'description' => 'Application intake, enrollment, student data capture and student onboarding workflow.', 'features' => [['name' => 'Student application intake', 'status' => 'ready'], ['name' => 'Enrollment workflow', 'status' => 'ready'], ['name' => 'Student identity and profile management', 'status' => 'ready'], ['name' => 'Document and admission tracking', 'status' => 'not_ready']]],
        ['name' => 'Academic Records and Results', 'status' => 'ready', 'description' => 'Academic classification, subjects, continuous assessments, examinations and report card generation.', 'features' => [['name' => 'Subjects and class allocations', 'status' => 'ready'], ['name' => 'Continuous assessment and exam uploads', 'status' => 'ready'], ['name' => 'Result publication and report cards', 'status' => 'ready'], ['name' => 'Versioned grading and remark policy', 'status' => 'not_ready']]],
        ['name' => 'Finance and Fees', 'status' => 'ready', 'description' => 'Fees, payments, receipts, discounts and reconciliation workflows.', 'features' => [['name' => 'Fee configuration', 'status' => 'ready'], ['name' => 'Payment collection and receipts', 'status' => 'ready'], ['name' => 'Advanced discounts and waivers', 'status' => 'not_ready'], ['name' => 'Finance audit trail', 'status' => 'not_ready']]],
        ['name' => 'Inventory and Stock Control', 'status' => 'ready', 'description' => 'Inventory items, stock movement, sales and rental records for school resources.', 'features' => [['name' => 'Inventory items and stock batches', 'status' => 'ready'], ['name' => 'Sales and rentals', 'status' => 'ready'], ['name' => 'Usage tracking and reconciliation', 'status' => 'not_ready']]],
        ['name' => 'Parent and Guardian Portal', 'status' => 'not_ready', 'description' => 'A secure parent communication and student access experience.', 'features' => [['name' => 'Guardian relationship records', 'status' => 'not_ready'], ['name' => 'Result access and notifications', 'status' => 'not_ready'], ['name' => 'Consent and communication preferences', 'status' => 'not_ready']]],
        ['name' => 'Timetable and Attendance', 'status' => 'not_ready', 'description' => 'Class timetables, room allocation, attendance and time tracking.', 'features' => [['name' => 'Schedule planning', 'status' => 'not_ready'], ['name' => 'Attendance tracking', 'status' => 'not_ready'], ['name' => 'Absence monitoring and alerts', 'status' => 'not_ready']]],
        ['name' => 'Staff HR and Payroll', 'status' => 'not_ready', 'description' => 'Staff records, leave, contracts, payroll interfaces and performance workflows.', 'features' => [['name' => 'Staff profiles and contracts', 'status' => 'not_ready'], ['name' => 'Leave and attendance tracking', 'status' => 'not_ready'], ['name' => 'Payroll and payout workflows', 'status' => 'not_ready']]],
        ['name' => 'Multi-School Tenancy and SaaS', 'status' => 'not_ready', 'description' => 'Tenant-level isolation, multi-school configuration, billing and enterprise SaaS controls.', 'features' => [['name' => 'School tenant boundaries', 'status' => 'not_ready'], ['name' => 'Billing and customer management', 'status' => 'not_ready'], ['name' => 'Role and data isolation', 'status' => 'not_ready']]],
        ['name' => 'API, Integrations and Analytics', 'status' => 'not_ready', 'description' => 'Exports, APIs, integrations and analytics for enterprise growth and interoperability.', 'features' => [['name' => 'CSV and Excel import/export', 'status' => 'not_ready'], ['name' => 'API access and webhooks', 'status' => 'not_ready'], ['name' => 'Institution analytics and dashboards', 'status' => 'not_ready']]],
      ];
    @endphp
    @foreach($welcomeModules as $module)
      <article class="module-card" data-module-card style="--card-order: {{ $loop->index }}">
        <div class="module-card-top"><span class="module-mark"><i class="fas fa-layer-group" aria-hidden="true"></i></span><span class="module-status {{ $module['status'] === 'ready' ? 'is-ready' : 'is-planned' }}"><span aria-hidden="true"></span>{{ $module['status'] === 'ready' ? 'Ready' : 'In development' }}</span></div>
        <h3>{{ $module['name'] }}</h3><p class="module-description">{{ $module['description'] }}</p>
        <ul class="module-feature-list">
          @foreach($module['features'] as $feature)
            <li><i class="fas {{ $feature['status'] === 'ready' ? 'fa-check' : 'fa-clock' }}" aria-hidden="true"></i><span>{{ $feature['name'] }}</span><small class="feature-status {{ $feature['status'] === 'ready' ? 'is-ready' : 'is-planned' }}">{{ $feature['status'] === 'ready' ? 'Ready' : 'Planned' }}</small></li>
          @endforeach
        </ul>
      </article>
    @endforeach
  </div></div></section>
  <section class="admission-section" id="admission"><div class="container"><div class="admission-panel"><div><span class="section-kicker light">Ready to transform operations?</span><h2>Bring your school management into the digital age.</h2><p>Whether you are growing a new institution or modernizing an established one, Edunexa gives your teams the tools to work faster, smarter, and with greater visibility.</p><div class="hero-actions"><a class="btn btn-gold btn-lg" href="#contact">Schedule a consultation</a><a class="text-link" href="{{ route('login') }}">Access the platform <i class="fas fa-arrow-right"></i></a></div></div><div class="admission-image"><img src="{{ asset('images/user.jpg') }}" alt="Edunexa product dashboard"></div></div></div></section>
  <section class="section-space contact-section" id="contact"><div class="container"><div class="row"><div class="col-lg-5 mb-4 mb-lg-0"><span class="section-kicker">Contact sales</span><h2>Let’s design the right solution for your institution.</h2><p class="lead-copy">Talk with our team about admissions, academic management, finance, and the features that matter most to your school.</p></div><div class="col-lg-6 offset-lg-1"><div class="contact-card"><div><i class="fas fa-location-dot"></i><span><small>Head office</small><strong>Global education technology support</strong></span></div><div><i class="fas fa-phone"></i><span><small>Call us</small><strong>+234 800 000 0000</strong></span></div><div><i class="fas fa-envelope"></i><span><small>Email us</small><strong>hello@edunexa.com</strong></span></div></div></div></div></div></section>
</main>
<footer class="site-footer"><div class="container footer-grid"><div class="footer-brand"><img src="{{ asset('images/welcome-logo.png') }}" alt="Edunexa logo"><span><strong>Edunexa</strong><small>School management software</small></span></div><p>&copy; {{ date('Y') }} Edunexa. All rights reserved.</p><a href="#home">Back to top <i class="fas fa-arrow-up"></i></a></div></footer>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script><script src="{{ asset('js/bootstrap.min.js') }}"></script>
<script>
  (function () {
    var cards = document.querySelectorAll('[data-module-card]');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    document.documentElement.classList.add('module-reveal-enabled');
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });

    cards.forEach(function (card) { observer.observe(card); });
  })();
</script>
</body></html>
