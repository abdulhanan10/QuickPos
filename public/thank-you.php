<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contact_validation.php';

session_start();

$submission = $_SESSION['quickpos_submission'] ?? null;
unset($_SESSION['quickpos_submission']);

$hasSubmission = is_array($submission)
    && isset($submission['name'], $submission['email'], $submission['reference'], $submission['submitted_at']);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="QuickPOS contact form confirmation page.">
  <title>Message Received — QuickPOS</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body class="thank-you-body">
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="index.php#home" aria-label="QuickPOS home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="4"></rect>
            <path d="M9 12h6M12 9v6"></path>
          </svg>
        </span>
        <span class="brand-text">Quick<span>POS</span></span>
      </a>
      <nav class="nav-links nav-links-static" aria-label="Confirmation navigation">
        <a href="index.php#features">Features</a>
        <a href="index.php#pricing">Pricing</a>
        <a class="button button-small" href="index.php#home">Back to home</a>
      </nav>
    </div>
  </header>

  <main class="thank-you-main">
    <section class="container">
      <article class="thank-you-card">
        <div class="thank-you-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20 6 9 17l-5-5"></path>
          </svg>
        </div>

        <?php if ($hasSubmission): ?>
          <p class="eyebrow">MESSAGE RECEIVED</p>
          <h1>Thank you, <span><?= escapeHtml((string) $submission['name']) ?></span>.</h1>
          <p class="lead">
            Your inquiry passed server-side PHP validation and has been simulated as submitted for this QuickPOS demo.
          </p>

          <dl class="submission-summary">
            <div>
              <dt>Reference ID</dt>
              <dd><?= escapeHtml((string) $submission['reference']) ?></dd>
            </div>
            <div>
              <dt>Reply Email</dt>
              <dd><?= escapeHtml((string) $submission['email']) ?></dd>
            </div>
            <div>
              <dt>Submitted At</dt>
              <dd><?= escapeHtml((string) $submission['submitted_at']) ?></dd>
            </div>
          </dl>

          <p class="form-footnote">
            Demo mode: no real email was sent and no database record was created.
          </p>
        <?php else: ?>
          <p class="eyebrow">QUICKPOS DEMO</p>
          <h1>No recent <span>submission found.</span></h1>
          <p class="lead">
            Submit the contact form on the landing page to test server-side validation and view your simulated confirmation summary.
          </p>
        <?php endif; ?>

        <div class="thank-you-actions">
          <a class="button" href="index.php#home">Return to QuickPOS</a>
          <a class="button button-outline" href="index.php#contact">Send another message</a>
        </div>
      </article>
    </section>
  </main>

  <footer class="footer footer-compact">
    <div class="container footer-bottom">
      <small>&copy; <?= date('Y') ?> QuickPOS. CS4002 Semester Project &mdash; Group QP-22F3444-22F8762.</small>
    </div>
  </footer>
</body>
</html>
