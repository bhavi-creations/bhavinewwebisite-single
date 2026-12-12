<?php
/* =====================================================================
   SHARED SITE HEADER (desktop nav + mobile menu)
   Needs: site_data.php loaded ($CONTACT, e()).
   Optional: $isHome = true on index.php (in-page links + scroll-spy).
   ===================================================================== */
$isHome = !empty($isHome);
$home   = $isHome ? '' : 'index.php';          // prefix for section links
$wa     = $wa ?? 'https://api.whatsapp.com/send?phone=' . $CONTACT['phone_raw'];
$NAV = [
  ['home', 'Home', $home . '#home'],
  ['about', 'About', $home . '#about'],
  ['services', 'Services', $home . '#services'],
  ['work', 'Work', $home . '#work'],
  ['', 'Portfolio', 'our_works.php'],
  ['packages', 'Packages', $home . '#packages'],
  ['contact', 'Contact', $home . '#contact'],
  ['', 'Login', $CONTACT['login']],
];
?>
<!-- ============ HEADER ============ -->
<header class="hdr" id="hdr">
  <a href="<?= $isHome ? '#home' : 'index.php' ?>" class="hdr-logo" aria-label="Bhavi Creations — Home">
    <img src="assets/3d/logo-white.svg" alt="Bhavi Creations" width="150" height="53">
  </a>
  <nav class="hdr-nav" id="nav" aria-label="Main">
<?php foreach ($NAV as $n): ?>
    <a href="<?= e($n[2]) ?>"<?= $isHome && $n[0] ? ' data-nav="' . e($n[0]) . '"' : '' ?>><?= e($n[1]) ?></a>
<?php endforeach; ?>
  </nav>
  <a href="<?= e($wa) ?>" target="_blank" rel="noopener" class="btn btn-gold hdr-cta" data-magnetic>
    <span>Let's Talk</span><i class="bi bi-arrow-up-right"></i>
  </a>
  <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
</header>

<div class="menu" id="menu" aria-hidden="true">
  <nav>
<?php foreach ($NAV as $i => $n): ?>
    <a href="<?= e($n[2]) ?>"><small><?= sprintf('%02d', $i + 1) ?></small><?= e($n[1]) ?></a>
<?php endforeach; ?>
  </nav>
  <div class="menu-foot">
    <a href="tel:+<?= e($CONTACT['phone_raw']) ?>"><?= e($CONTACT['phone']) ?></a>
    <a href="mailto:<?= e($CONTACT['email']) ?>"><?= e($CONTACT['email']) ?></a>
  </div>
</div>
