<?php
/** Contact page: details plus a server-validated message form. */

declare(strict_types=1);

require_once __DIR__ . '/config.php';

start_session();

$errors = [];
$old    = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if (is_post()) {
    $old = [
        'name'    => post_str('name'),
        'email'   => post_str('email'),
        'subject' => post_str('subject'),
        'message' => post_str('message'),
    ];

    if (!csrf_valid()) {
        $errors['form'] = 'Security check failed. Please reload the page and try again.';
    }

    // Hidden field that real visitors never fill in.
    if (post_str('website') !== '') {
        // Silently accept and discard so bots do not learn they were caught.
        set_flash('Thank you. Your message has been sent.');
        redirect('contact.php');
    }

    if (mb_strlen($old['name']) < 2) {
        $errors['name'] = 'Please enter your full name.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ($old['subject'] === '') {
        $errors['subject'] = 'Subject is required.';
    }
    if (mb_strlen($old['message']) < 20) {
        $errors['message'] = 'Message should be at least 20 characters.';
    }

    $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '');

    // At most one message per IP per minute.
    if (!$errors && $ip !== '') {
        $recent = fetch_value(
            'SELECT COUNT(*) FROM messages WHERE ip = ? AND created_at > (NOW() - INTERVAL 1 MINUTE)',
            [$ip]
        );
        if ((int) $recent > 0) {
            $errors['form'] = 'You have sent a message recently. Please try again in a minute.';
        }
    }

    if (!$errors) {
        q(
            'INSERT INTO messages (name, email, subject, message, ip) VALUES (?, ?, ?, ?, ?)',
            [
                mb_substr($old['name'], 0, 120),
                mb_substr($old['email'], 0, 190),
                mb_substr($old['subject'], 0, 190),
                mb_substr($old['message'], 0, 5000),
                mb_substr($ip, 0, 45),
            ]
        );

        set_flash('Thank you. Your message has been sent.');
        redirect('contact.php');
    }
}

$pageTitle       = 'Contact | ' . setting('full_name');
$pageDescription = setting('contact_subtitle');
$activePage      = 'contact.php';

require __DIR__ . '/header.php';
?>

<section class="section" id="contact">
  <div class="container">
    <h1 class="section-title reveal"><?= e(setting('contact_title')) ?></h1>
    <p class="section-subtitle reveal"><?= e(setting('contact_subtitle')) ?></p>

    <?php render_flash(); ?>
    <?php if (isset($errors['form'])): ?>
      <div class="alert error"><?= e($errors['form']) ?></div>
    <?php endif; ?>

    <div class="contact-grid">
      <article class="card reveal slide-left" data-tilt>
        <h3>Contact Information</h3>

        <div class="contact-item">
          <i class="fa-solid fa-envelope"></i>
          <div>
            <strong>Email</strong><br>
            <a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a>
          </div>
        </div>

        <?php if (setting('phone') !== ''): ?>
          <div class="contact-item">
            <i class="fa-solid fa-phone"></i>
            <div><strong>Phone</strong><br><?= e(setting('phone')) ?></div>
          </div>
        <?php endif; ?>

        <?php if (setting('location') !== ''): ?>
          <div class="contact-item">
            <i class="fa-solid fa-location-dot"></i>
            <div><strong>Location</strong><br><?= e(setting('location')) ?></div>
          </div>
        <?php endif; ?>

        <?php if (setting('linkedin_url') !== ''): ?>
          <div class="contact-item">
            <i class="fa-brands fa-linkedin-in"></i>
            <div>
              <strong>LinkedIn</strong><br>
              <a href="<?= e_url(setting('linkedin_url')) ?>" target="_blank" rel="noopener">
                <?= e(setting('contact_linkedin_label')) ?>
              </a>
            </div>
          </div>
        <?php endif; ?>

        <?php if (setting('github_url') !== ''): ?>
          <div class="contact-item">
            <i class="fa-brands fa-github"></i>
            <div>
              <strong>GitHub</strong><br>
              <a href="<?= e_url(setting('github_url')) ?>" target="_blank" rel="noopener">
                <?= e(setting('contact_github_label')) ?>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </article>

      <article class="card reveal slide-right" data-tilt>
        <h3>Send a Message</h3>
        <form method="post" action="contact.php" data-contact-form novalidate>
          <?= csrf_field() ?>

          <label for="name">Name</label>
          <input class="input<?= isset($errors['name']) ? ' error' : '' ?>" id="name" name="name"
                 type="text" autocomplete="name" value="<?= e($old['name']) ?>" required>
          <p class="error-text" data-error-name><?= e($errors['name'] ?? '') ?></p>

          <label for="email">Email</label>
          <input class="input<?= isset($errors['email']) ? ' error' : '' ?>" id="email" name="email"
                 type="email" autocomplete="email" value="<?= e($old['email']) ?>" required>
          <p class="error-text" data-error-email><?= e($errors['email'] ?? '') ?></p>

          <label for="subject">Subject</label>
          <input class="input<?= isset($errors['subject']) ? ' error' : '' ?>" id="subject" name="subject"
                 type="text" value="<?= e($old['subject']) ?>" required>
          <p class="error-text" data-error-subject><?= e($errors['subject'] ?? '') ?></p>

          <label for="message">Message</label>
          <textarea id="message" name="message" required><?= e($old['message']) ?></textarea>
          <p class="error-text" data-error-message><?= e($errors['message'] ?? '') ?></p>

          <!-- Honeypot: hidden from people, tempting to bots. -->
          <div class="hp-field" aria-hidden="true">
            <label for="website">Website</label>
            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>

          <button class="btn primary" type="submit">
            <i class="fa-solid fa-paper-plane"></i> Send Message
          </button>
        </form>
      </article>
    </div>

    <div class="resume-preview reveal">
      <h3><?= e(setting('contact_resume_title')) ?></h3>
      <p><?= e(setting('contact_resume_summary')) ?></p>
      <ul>
        <?php foreach (setting_list('contact_resume_bullets') as $bullet): ?>
          <li><?= e($bullet) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php if (setting('resume_file') !== ''): ?>
        <a class="btn ghost" href="<?= e_url(setting('resume_file')) ?>" download>
          <i class="fa-solid fa-file-arrow-down"></i> Download Resume
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/footer.php'; ?>
