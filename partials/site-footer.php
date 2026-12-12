<?php
/* =====================================================================
   SHARED SITE FOOTER
   Needs: site_data.php loaded ($CONTACT, $SOCIALS, e()).
   Optional: $isHome = true on index.php (in-page links).
   ===================================================================== */
$home = !empty($isHome) ? '' : 'index.php';
?>
<!-- ============ FOOTER ============ -->
<footer class="ftr" data-scene="footer">
  <div class="ftr-big" aria-hidden="true"><span data-text="BHAVI CREATIONS">BHAVI CREATIONS</span></div>
  <div class="wrap ftr-grid">
    <div class="ftr-brand">
      <img src="assets/3d/logo-white.svg" alt="Bhavi Creations" width="200" height="71" loading="lazy">
      <p>We are a premium branding &amp; creative agency, helping businesses stand out, attract customers and grow.</p>
      <div class="socials">
        <?php foreach ($SOCIALS as $s): ?>
        <a href="<?= e($s[2]) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($s[0]) ?>" data-magnetic><i class="bi <?= e($s[1]) ?>"></i></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="ftr-col">
      <h6>Explore</h6>
      <a href="<?= $home ?>#about">About</a><a href="<?= $home ?>#services">Services</a><a href="<?= $home ?>#work">Work</a><a href="our_works.php">Portfolio</a><a href="<?= $home ?>#packages">Packages</a>
    </div>
    <div class="ftr-col">
      <h6>Contact</h6>
      <p><i class="bi bi-geo-alt"></i> <?= e($CONTACT['address']) ?></p>
      <a href="tel:+<?= e($CONTACT['phone_raw']) ?>"><i class="bi bi-telephone"></i> <?= e($CONTACT['phone']) ?></a>
      <a href="mailto:<?= e($CONTACT['email']) ?>"><i class="bi bi-envelope"></i> <?= e($CONTACT['email']) ?></a>
    </div>
  </div>
  <div class="wrap ftr-bottom">
    <p>© 2022 Bhavi Creations Pvt Ltd. All Rights Reserved. <span class="ftr-sep">|</span> <a href="privacy-policy.php" class="ftr-legal">Privacy &amp; Policy</a></p>
    <p class="ftr-stamp">Designed with love @ <img src="assets/img/Bhavi_Branding_Stamp.png" alt="Bhavi Branding" width="44" height="44" loading="lazy"></p>
  </div>
</footer>
