<?php
/* =====================================================================
   BHAVI CREATIONS — PRIVACY POLICY (public page, no login required)
   Shared header/footer: partials/site-header.php, partials/site-footer.php
   Theme tokens: assets/3d/style.css · Page styles: inline below
   ===================================================================== */
require __DIR__ . '/site_data.php';
header('Cache-Control: public, max-age=3600');
$v  = function ($f) { return @filemtime(__DIR__ . '/' . $f) ?: time(); };
$wa = 'https://api.whatsapp.com/send?phone=' . $CONTACT['phone_raw'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Privacy Policy | Bhavi Creations Pvt. Ltd.</title>
  <meta name="description" content="Privacy Policy of Bhavi Creations Pvt. Ltd. — how we collect, use, store and protect your personal information.">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="https://www.bhavicreations.com/privacy-policy.php">
  <meta name="theme-color" content="#0b1f3a">
  <link rel="icon" href="assets/img/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload" as="image" href="assets/3d/logo-white.svg">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700&family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link rel="stylesheet" href="assets/3d/style.css?v=<?= $v('assets/3d/style.css') ?>">
  <style>
    /* ---------- Privacy page: white, minimal, navy headings ---------- */
    :root { --navy: #0b1f3a; --navy-2: #13315c; --text: #3b4656; --soft: #f5f7fb; --border: #e4e8f0; }
    html { scroll-behavior: smooth; scroll-padding-top: calc(var(--hdr-h) + 20px); }
    body.pp { background: #fff; color: var(--text); }

    /* header sits on the navy hero; solid navy once scrolled over white */
    .pp .hdr.scrolled { background: rgba(11,31,58,.96); -webkit-backdrop-filter: blur(12px); backdrop-filter: blur(12px); box-shadow: 0 8px 30px -12px rgba(11,31,58,.5); }
    .pp .ftr { background: var(--bg); }
    .pp .ftr-big span { --fill: 100%; }

    /* hero */
    .pp-hero {
      position: relative; overflow: hidden; text-align: center; color: #fff;
      padding: calc(var(--hdr-h) + clamp(44px, 7vw, 96px)) 0 clamp(48px, 7vw, 88px);
      background: radial-gradient(900px 400px at 80% -20%, rgba(217,171,79,.22), transparent 60%), linear-gradient(160deg, var(--navy) 0%, #071426 100%);
    }
    .pp-hero .eyebrow { justify-content: center; }
    .pp-hero h1 { font-family: var(--f-display); font-weight: 700; letter-spacing: -.03em; line-height: 1; margin: 0; font-size: clamp(40px, 6.5vw, 84px); }
    .pp-company { color: rgba(255,255,255,.72); margin: 16px 0 22px; font-size: 18px; }
    .pp-date { display: inline-flex; align-items: center; gap: 10px; padding: 10px 20px; border-radius: 100px; font-size: 14px; color: var(--gold-2); border: 1px solid rgba(246,217,139,.35); background: rgba(255,255,255,.05); }

    /* layout */
    .pp-layout { display: grid; grid-template-columns: 270px 1fr; gap: clamp(28px, 4vw, 56px); align-items: start; padding-top: clamp(40px, 6vw, 72px); padding-bottom: clamp(60px, 9vw, 110px); }
    .pp-toc { position: sticky; top: calc(var(--hdr-h) + 16px); background: var(--soft); border: 1px solid var(--border); border-radius: 18px; padding: 20px 12px; }
    .pp-toc h6 { margin: 0 0 10px 12px; font-size: 12px; letter-spacing: .2em; text-transform: uppercase; color: var(--navy); }
    .pp-toc a { display: block; padding: 7px 12px; font-size: 14px; color: #5b6676; border-left: 2px solid transparent; border-radius: 0 8px 8px 0; transition: color .25s, background .25s, border-color .25s; }
    .pp-toc a:hover, .pp-toc a.active { color: var(--navy); border-left-color: var(--gold); background: #fff; }

    /* document */
    .pp-card { max-width: 860px; }
    .pp-card p { margin: 0 0 14px; line-height: 1.75; }
    .pp-card strong { color: var(--navy); }
    .pp-intro { font-size: clamp(17px, 1.5vw, 19px); color: #2c3747; padding-bottom: 8px; }
    .pp-h { font-family: var(--f-display); font-weight: 700; letter-spacing: -.015em; color: var(--navy); font-size: clamp(21px, 2.2vw, 27px); margin: 44px 0 14px; padding-bottom: 12px; border-bottom: 1px solid var(--border); position: relative; }
    .pp-h::after { content: ''; position: absolute; left: 0; bottom: -1px; width: 56px; height: 2px; background: var(--gold); }
    .pp-list { list-style: none; padding: 0; margin: 0 0 16px; }
    .pp-list li { position: relative; padding-left: 24px; margin-bottom: 8px; line-height: 1.6; }
    .pp-list li::before { content: ''; position: absolute; left: 4px; top: .62em; width: 7px; height: 7px; border-radius: 50%; background: var(--gold); }
    .pp-cols { display: grid; grid-template-columns: 1fr 1fr; gap: 0 28px; }
    .pp-note { display: flex; gap: 12px; align-items: center; padding: 14px 18px; border-radius: 12px; margin: 6px 0 10px; background: var(--soft); border: 1px solid var(--border); border-left: 3px solid var(--navy); color: var(--navy); }
    .pp-note i { color: var(--gold-3); font-size: 18px; }
    .pp-tags { display: flex; flex-wrap: wrap; gap: 8px; margin: 4px 0 18px; }
    .pp-tags span { padding: 7px 14px; border-radius: 100px; font-size: 14px; font-weight: 600; color: var(--navy); border: 1px solid var(--border); background: var(--soft); }
    .pp-strong { color: var(--navy); font-weight: 700; }
    .pp-card a:not(.btn) { color: var(--navy-2); font-weight: 600; }
    .pp-card a:not(.btn):hover { color: var(--gold-3); text-decoration: underline; }
    .pp-contact { margin-top: 18px; padding: clamp(20px, 3vw, 30px); border-radius: 16px; background: var(--soft); border: 1px solid var(--border); border-top: 3px solid var(--gold); }
    .pp-contact h5 { font-family: var(--f-display); font-size: 21px; margin: 0 0 16px; color: var(--navy); }
    .pp-contact p { display: grid; grid-template-columns: 24px 1fr; gap: 4px 8px; }
    .pp-contact p i { color: var(--gold-3); margin-top: 2px; }
    .pp-contact p:last-child { margin-bottom: 0; }

    /* override dark-theme glass on this page */
    .pp .pp-card.glass, .pp .pp-toc.glass, .pp .pp-date.glass { -webkit-backdrop-filter: none; backdrop-filter: none; }
    .pp .pp-card.glass { background: none; border: 0; }
    .pp .to-top { background: var(--navy); color: #fff; }

    @media (max-width: 1000px) { .pp-layout { grid-template-columns: 1fr; } .pp-toc { display: none; } }
    @media (max-width: 640px)  { .pp-cols { grid-template-columns: 1fr; } .pp-h { margin-top: 34px; } }
  </style>

  <!-- google tag -->
  <script async src="https://www.googletagmanager.com/gtm.js?id=G-DWS4V98M9N"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
  </script>
</head>
<body class="pp">

<div class="progress" aria-hidden="true"><i id="progressBar"></i></div>

<?php include __DIR__ . '/partials/site-header.php'; ?>

<main>

  <!-- ============ PAGE HERO ============ -->
  <section class="pp-hero">
    <div class="wrap">
      <p class="eyebrow"><span class="dot"></span>Legal</p>
      <h1>Privacy <span class="gold-text">Policy</span></h1>
      <p class="pp-company">Bhavi Creations Pvt. Ltd.</p>
      <span class="pp-date"><i class="bi bi-calendar-check"></i> Effective Date: 11 December 2026</span>
    </div>
  </section>

  <!-- ============ CONTENT ============ -->
  <section>
    <div class="wrap pp-layout">

      <!-- Quick Navigation (Desktop Sidebar) -->
      <aside class="pp-toc" aria-label="Quick links">
        <h6>Quick Links</h6>
        <nav id="toc">
          <a href="#section-1">1. Information We Collect</a>
          <a href="#section-2">2. How We Use Information</a>
          <a href="#section-3">3. Recruitment &amp; Applications</a>
          <a href="#section-4">4. Advertising &amp; Lead Gen</a>
          <a href="#section-5">5. Communications</a>
          <a href="#section-6">6. Cookies &amp; Tracking</a>
          <a href="#section-7">7. Information Sharing</a>
          <a href="#section-8">8. Data Security</a>
          <a href="#section-9">9. Data Retention</a>
          <a href="#section-10">10. Your Privacy Rights</a>
          <a href="#section-11">11. Third-Party Links</a>
          <a href="#section-12">12. Policy Changes</a>
          <a href="#section-13">13. Contact Us</a>
        </nav>
      </aside>

      <!-- Policy Document -->
      <article class="pp-card">

        <!-- Intro -->
        <p class="pp-intro">
          <strong>Bhavi Creations Pvt. Ltd.</strong> respects your privacy and is committed to protecting your personal information. This Privacy Policy explains how we collect, use, store and protect information provided through our website, social media platforms, advertising campaigns, recruitment forms and business communication channels.
        </p>

        <!-- Section 1 -->
        <h2 id="section-1" class="pp-h">1. Information We Collect</h2>
        <p>We may collect the following information:</p>
        <div class="pp-cols">
          <ul class="pp-list">
            <li>Full name</li>
            <li>Email address</li>
            <li>Phone number and WhatsApp number</li>
            <li>City and location</li>
            <li>Company name and business information</li>
            <li>Service requirements and enquiries</li>
          </ul>
          <ul class="pp-list">
            <li>Educational qualifications</li>
            <li>Professional experience and skills</li>
            <li>Employment preferences and salary expectations</li>
            <li>Laptop availability for employment purposes</li>
            <li>Resume, portfolio and recruitment-related information</li>
            <li>Website usage and device information</li>
          </ul>
        </div>

        <!-- Section 2 -->
        <h2 id="section-2" class="pp-h">2. How We Use Your Information</h2>
        <p>We may use your information for the following purposes:</p>
        <ul class="pp-list">
          <li>Responding to business enquiries</li>
          <li>Providing quotations and service-related information</li>
          <li>Delivering digital marketing, branding and technology services</li>
          <li>Website, mobile application and software development services</li>
          <li>Processing job applications and screening candidates</li>
          <li>Scheduling interviews and communicating recruitment updates</li>
          <li>Providing customer support</li>
          <li>Improving our website, services and advertising performance</li>
          <li>Sending relevant communications where permitted by applicable laws</li>
        </ul>

        <!-- Section 3 -->
        <h2 id="section-3" class="pp-h">3. Recruitment and Job Applications</h2>
        <p>Information collected through recruitment advertisements, employment forms and career enquiries will be used to evaluate applications, shortlist candidates, schedule interviews and communicate employment-related decisions.</p>
        <p>Candidate information will be accessible only to authorised personnel and relevant service providers involved in the recruitment process.</p>
        <div class="pp-note" role="note">
          <i class="bi bi-info-circle-fill"></i>
          Submitting an application does not guarantee employment.
        </div>

        <!-- Section 4 -->
        <h2 id="section-4" class="pp-h">4. Advertising and Lead Generation</h2>
        <p>We may collect information through advertising and lead generation platforms, including:</p>
        <div class="pp-tags">
          <span>Facebook</span>
          <span>Instagram</span>
          <span>WhatsApp</span>
          <span>Meta Ads</span>
          <span>Google Ads</span>
          <span>Other Digital Advertising Platforms</span>
        </div>
        <p>Information submitted through these platforms may be used to respond to enquiries, process job applications and communicate regarding requested services or employment opportunities.</p>
        <p>Third-party platforms may also process information in accordance with their respective privacy policies.</p>

        <!-- Section 5 -->
        <h2 id="section-5" class="pp-h">5. WhatsApp, Phone and Email Communication</h2>
        <p>When you provide your contact information and applicable consent, Bhavi Creations Pvt. Ltd. may contact you through WhatsApp, phone calls, SMS or email regarding:</p>
        <ul class="pp-list">
          <li>Business enquiries</li>
          <li>Service requirements</li>
          <li>Job applications</li>
          <li>Interview schedules</li>
          <li>Recruitment updates</li>
          <li>Customer support</li>
        </ul>
        <p>You may request to stop receiving non-essential communications at any time.</p>

        <!-- Section 6 -->
        <h2 id="section-6" class="pp-h">6. Cookies and Tracking Technologies</h2>
        <p>Our website may use cookies, analytics tools and advertising technologies, including <strong>Google Analytics</strong> and <strong>Meta Pixel</strong>, to understand website usage, improve user experience and measure advertising performance.</p>
        <p>You may manage your cookie preferences through your browser settings and available website controls.</p>

        <!-- Section 7 -->
        <h2 id="section-7" class="pp-h">7. Information Sharing</h2>
        <p class="pp-strong">We do not sell or rent your personal information.</p>
        <p>We may share necessary information with authorised employees, service providers, technology partners or legal authorities where required for legitimate business operations, recruitment, service delivery or compliance with applicable laws.</p>

        <!-- Section 8 -->
        <h2 id="section-8" class="pp-h">8. Data Security</h2>
        <p>We take reasonable technical and organisational measures to protect personal information against unauthorised access, misuse, disclosure, alteration or loss.</p>
        <p>However, no method of electronic storage or internet transmission can guarantee absolute security.</p>

        <!-- Section 9 -->
        <h2 id="section-9" class="pp-h">9. Data Retention</h2>
        <p>We retain personal information only for as long as reasonably necessary to fulfil the purposes for which it was collected, meet legitimate business requirements and comply with applicable legal obligations.</p>
        <p>Personal information that is no longer required will be deleted or anonymised, subject to applicable legal requirements.</p>

        <!-- Section 10 -->
        <h2 id="section-10" class="pp-h">10. Your Privacy Rights</h2>
        <p>Subject to applicable laws, you may request:</p>
        <ul class="pp-list">
          <li>Access to your personal information</li>
          <li>Correction of inaccurate information</li>
          <li>Deletion of personal information</li>
          <li>Withdrawal of consent</li>
          <li>Discontinuation of marketing communications</li>
          <li>Resolution of privacy-related concerns</li>
        </ul>
        <p>You may submit these requests using our official contact details provided below.</p>

        <!-- Section 11 -->
        <h2 id="section-11" class="pp-h">11. Third-Party Links</h2>
        <p>Our website may contain links to third-party websites, applications and platforms.</p>
        <p>Bhavi Creations Pvt. Ltd. is not responsible for the privacy practices or content of external websites. Users are encouraged to review the privacy policies of those platforms.</p>

        <!-- Section 12 -->
        <h2 id="section-12" class="pp-h">12. Changes to This Privacy Policy</h2>
        <p>We may update this Privacy Policy periodically to reflect changes in our services, business practices, technology or applicable legal requirements.</p>
        <p>Updated versions will be published on this page with the revised effective date.</p>

        <!-- Section 13 -->
        <h2 id="section-13" class="pp-h">13. Contact Us</h2>
        <p>For privacy-related enquiries, personal data correction, deletion requests, withdrawal of consent or grievances, please contact:</p>

        <div class="pp-contact">
          <h5>Bhavi Creations Pvt. Ltd.</h5>
          <p>
            <i class="bi bi-geo-alt-fill"></i>
            <span><strong>Office Address:</strong><br>
              7-13-28/1, NH5 Route,<br>
              Old Gajuwaka, Opposite Varun Bajaj,<br>
              Beside Ramalayam Street,<br>
              Visakhapatnam, Andhra Pradesh – 530026, India.
            </span>
          </p>
          <p>
            <i class="bi bi-envelope-fill"></i>
            <span><strong>Email:</strong> <a href="mailto:admin@bhavicreations.com">admin@bhavicreations.com</a></span>
          </p>
          <p>
            <i class="bi bi-telephone-fill"></i>
            <span><strong>Phone:</strong> <a href="tel:+919642343434">+91 96423 43434</a></span>
          </p>
          <p>
            <i class="bi bi-globe"></i>
            <span><strong>Website:</strong> <a href="https://bhavicreations.com" target="_blank" rel="noopener noreferrer">https://bhavicreations.com</a></span>
          </p>
        </div>

      </article>
    </div>
  </section>

</main>

<?php include __DIR__ . '/partials/site-footer.php'; ?>

<!-- floating widgets -->
<div class="floaters">
  <a href="#" class="to-top" id="toTop" aria-label="Back to top">
    <svg viewBox="0 0 44 44" aria-hidden="true"><circle cx="22" cy="22" r="20"/><circle cx="22" cy="22" r="20" class="tt-p" id="toTopRing"/></svg>
    <i class="bi bi-arrow-up"></i>
  </a>
  <a href="<?= e($wa) ?>" class="wa" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i><span>Chat with us</span>
  </a>
</div>

<script>
(function () {
  var hdr = document.getElementById('hdr'), burger = document.getElementById('burger'), menu = document.getElementById('menu');
  var bar = document.getElementById('progressBar'), toTop = document.getElementById('toTop'), ring = document.getElementById('toTopRing');

  /* mobile menu (same behaviour as homepage) */
  function closeMenu() {
    menu.classList.remove('open'); menu.setAttribute('aria-hidden', 'true');
    burger.setAttribute('aria-expanded', 'false'); burger.setAttribute('aria-label', 'Open menu');
    document.body.style.overflow = '';
  }
  burger.addEventListener('click', function () {
    if (menu.classList.contains('open')) return closeMenu();
    menu.classList.add('open'); menu.setAttribute('aria-hidden', 'false');
    burger.setAttribute('aria-expanded', 'true'); burger.setAttribute('aria-label', 'Close menu');
    document.body.style.overflow = 'hidden';
  });
  menu.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', closeMenu); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMenu(); });

  /* header hide/show, progress bar, back-to-top */
  var lastY = 0, ticking = false;
  function update() {
    var y = window.scrollY, max = document.documentElement.scrollHeight - innerHeight, p = max > 0 ? y / max : 0;
    hdr.classList.toggle('scrolled', y > 40);
    hdr.classList.toggle('hide', y > lastY && y > 400 && !menu.classList.contains('open'));
    lastY = y;
    bar.style.transform = 'scaleX(' + p + ')';
    toTop.classList.toggle('show', y > 600);
    ring.style.strokeDashoffset = 125.7 * (1 - p);
    ticking = false;
  }
  addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  update();
  toTop.addEventListener('click', function (e) { e.preventDefault(); scrollTo({ top: 0, behavior: 'smooth' }); });

  /* highlight current section in Quick Links */
  var links = document.querySelectorAll('#toc a');
  if ('IntersectionObserver' in window && links.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        links.forEach(function (l) { l.classList.toggle('active', l.getAttribute('href') === '#' + en.target.id); });
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    document.querySelectorAll('.pp-h[id]').forEach(function (h) { io.observe(h); });
  }
})();
</script>
</body>
</html>
