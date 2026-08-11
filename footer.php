<?php
/** Public site footer. Closes the markup opened by header.php. */
declare(strict_types=1);
?>
  </main>

  <footer class="site-footer">
    <div class="container footer-row">
      <p><?= setting('footer_text') ?></p>
      <div class="footer-links">
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="projects.php">Projects</a>
        <a href="contact.php">Contact</a>
        <?php if (setting('github_url') !== ''): ?>
          <a href="<?= e_url(setting('github_url')) ?>" target="_blank" rel="noopener">GitHub</a>
        <?php endif; ?>
        <?php if (setting('linkedin_url') !== ''): ?>
          <a href="<?= e_url(setting('linkedin_url')) ?>" target="_blank" rel="noopener">LinkedIn</a>
        <?php endif; ?>
        <a href="login.php">Admin</a>
      </div>
    </div>
  </footer>

  <button class="back-top" type="button" aria-label="Back to top" data-back-top>
    <i class="fa-solid fa-arrow-up"></i>
  </button>
  <script src="script.js" defer></script>
</body>
</html>
