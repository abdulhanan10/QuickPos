<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/contact_validation.php';

session_start();

$errors = [];
$fieldErrors = [];
$old = [
    'name' => '',
    'email' => '',
    'message' => '',
];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $old = sanitizeContact($_POST);
    $fieldErrors = validateContactByField($old);
    $errors = array_values($fieldErrors);

    if ($errors === []) {
        // Simulate successful submission using Post/Redirect/Get (no database or real email needed).
        $referenceSuffix = strtoupper(substr(md5($old['email'] . microtime(true)), 0, 5));
        $_SESSION['quickpos_submission'] = [
            'name' => $old['name'],
            'email' => $old['email'],
            'reference' => 'QP-' . $referenceSuffix,
            'submitted_at' => date('d M Y, h:i A'),
        ];

        header('Location: thank-you.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="QuickPOS helps modern retailers manage sales, inventory, and customers from one fast, responsive Point of Sale workspace.">
  <title>QuickPOS — Run your store, not around it</title>
  <link rel="stylesheet" href="assets/styles.css">
</head>
<body>
  <a class="skip-link" href="#main-content">Skip to main content</a>
  <!-- 1. Navigation & Header -->
  <header class="site-header">
    <div class="container nav-wrap">
      <a class="brand" href="#home" aria-label="QuickPOS home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="4"></rect>
            <path d="M9 12h6M12 9v6"></path>
          </svg>
        </span>
        <span class="brand-text">Quick<span>POS</span></span>
      </a>

      <button class="menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="primary-nav">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
          <path d="M4 7h16M4 12h16M4 17h16"></path>
        </svg>
      </button>

      <nav class="nav-links" id="primary-nav" aria-label="Main navigation">
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#contact">Contact</a>
        <a class="button button-small" href="#pricing">Sign up</a>
      </nav>
    </div>
  </header>

  <main id="main-content">
    <!-- 2. Hero Section -->
    <section class="hero section" id="home">
      <div class="container hero-grid">
        <div class="hero-copy">
          <p class="eyebrow">POINT OF SALE, MADE SIMPLE</p>
          <h1>Run your store.<br><span>Not around it.</span></h1>
          <p class="lead">
            A clearer view of every sale, every product, and every customer &mdash; brought together in one fast, reliable POS workspace built for growing retailers.
          </p>

          <div class="hero-actions">
            <a class="button" href="#pricing">
              Get started
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a class="text-link" href="#features">
              Explore features
              <span aria-hidden="true">&darr;</span>
            </a>
          </div>

          <ul class="trust-row" aria-label="Product highlights">
            <li><span class="trust-dot" aria-hidden="true"></span>Real-time sales tracking</li>
            <li><span class="trust-dot" aria-hidden="true"></span>Works on tablet &amp; desktop</li>
            <li><span class="trust-dot" aria-hidden="true"></span>Setup in minutes</li>
          </ul>
        </div>

        <div class="dashboard-wrap" aria-label="Illustrative QuickPOS software dashboard mockup">
          <div class="dashboard">
            <div class="dash-top">
              <div class="dash-brand">
                <span class="dash-window-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="brand-mark mini" aria-hidden="true">Q</span>
                <span>QuickPOS Terminal</span>
              </div>
              <span class="avatar" aria-label="Signed in cashier AH">AH</span>
            </div>

            <div class="dash-body">
              <div class="dash-heading">
                <div>
                  <small>LIVE REGISTER &bull; STORE #01</small>
                  <h3>Today&rsquo;s Overview</h3>
                </div>
                <span class="live-pill"><span class="live-dot" aria-hidden="true"></span>Synced</span>
              </div>

              <div class="metric-grid">
                <div class="metric">
                  <small>Today&rsquo;s sales</small>
                  <strong>Rs. 84,250</strong>
                  <em class="metric-up">&#8599; 12.8% vs yesterday</em>
                </div>
                <div class="metric">
                  <small>Completed orders</small>
                  <strong>128</strong>
                  <em class="metric-up">&#8599; 8.2% avg basket</em>
                </div>
              </div>

              <div class="chart-card">
                <div class="chart-title">
                  <strong>Revenue overview</strong>
                  <small>Last 7 days</small>
                </div>
                <div class="bars" aria-hidden="true">
                  <i style="height:38%"></i>
                  <i style="height:56%"></i>
                  <i style="height:44%"></i>
                  <i style="height:76%"></i>
                  <i style="height:62%"></i>
                  <i class="peak" style="height:92%"></i>
                  <i style="height:72%"></i>
                </div>
                <div class="chart-days" aria-hidden="true">
                  <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                </div>
              </div>

              <div class="dash-orders">
                <div class="dash-order-row">
                  <span class="order-id">#QP-2048 &bull; Walk-in</span>
                  <span class="order-status">Paid</span>
                  <strong>Rs. 2,450</strong>
                </div>
                <div class="dash-order-row">
                  <span class="order-id">#QP-2047 &bull; Card POS</span>
                  <span class="order-status">Paid</span>
                  <strong>Rs. 6,180</strong>
                </div>
              </div>

              <div class="dash-bottom">
                <span>Inventory health</span>
                <strong>92% <span class="health-ok">On track</span></strong>
              </div>
            </div>
          </div>

          <div class="floating-note">
            <span class="floating-check" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 6 9 17l-5-5"></path>
              </svg>
            </span>
            <div>
              <strong>Sale completed</strong>
              <small>Receipt #QP-2048 &bull; Just now</small>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Features Section -->
    <section class="section features-section" id="features">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">EVERYTHING IN ONE PLACE</p>
          <h2>Less admin. <span>More momentum.</span></h2>
          <p>Focused tools designed to speed up checkout, prevent stockouts, and give owners clear visibility every day.</p>
        </div>

        <div class="feature-grid">
          <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m7.5 4.27 9 5.15"></path>
                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"></path>
                <path d="m3.3 7 8.7 5 8.7-5"></path>
                <path d="M12 22V12"></path>
              </svg>
            </div>
            <h3>Smart Inventory</h3>
            <p>Track stock levels in real time, spot low-stock items early, and keep your product catalogue accurate across counters.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 3v18h18"></path>
                <path d="M18 17V9"></path>
                <path d="M13 17V5"></path>
                <path d="M8 17v-3"></path>
              </svg>
            </div>
            <h3>Clear Analytics</h3>
            <p>Turn daily checkout activity into crisp revenue trends, top-selling product insights, and instant end-of-day summaries.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                <circle cx="9" cy="7" r="4"></circle>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
              </svg>
            </div>
            <h3>Customer Records</h3>
            <p>Keep buyer contact details, purchase history, and repeat-customer notes neatly organized right beside every transaction.</p>
          </article>

          <article class="feature-card">
            <div class="feature-icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                <path d="M2 10h20"></path>
                <path d="M7 15h2"></path>
                <path d="M12 15h5"></path>
              </svg>
            </div>
            <h3>Connected Workflow</h3>
            <p>Link barcode scanning, receipts, and cash or card checkout into one predictable flow with zero steep learning curve.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- 4. Pricing Section -->
    <section class="section pricing-section" id="pricing">
      <div class="container">
        <div class="section-heading">
          <p class="eyebrow">SIMPLE, TRANSPARENT PRICING</p>
          <h2>A plan for your <span>next step.</span></h2>
          <p>Start with the essentials for a single counter and upgrade smoothly as your business expands.</p>
        </div>

        <div class="pricing-grid">
          <article class="price-card">
            <p class="plan">BASIC</p>
            <h3>Rs. 1,499<span>/month</span></h3>
            <p class="price-subtitle">For independent shops getting organized.</p>
            <ul>
              <li>Single register sales tracking</li>
              <li>Up to 500 product SKUs</li>
              <li>Basic stock alerts</li>
              <li>Email support</li>
            </ul>
            <a class="button button-outline plan-cta" href="#contact" data-plan="Basic (Rs. 1,499/month)">Choose Basic</a>
          </article>

          <article class="price-card featured">
            <div class="popular">MOST POPULAR</div>
            <p class="plan">PRO</p>
            <h3>Rs. 3,499<span>/month</span></h3>
            <p class="price-subtitle">For growing teams needing sharper insight.</p>
            <ul>
              <li>Everything in Basic</li>
              <li>Advanced sales analytics</li>
              <li>Customer records &amp; history</li>
              <li>Priority support</li>
            </ul>
            <a class="button plan-cta" href="#contact" data-plan="Pro (Rs. 3,499/month)">Choose Pro</a>
          </article>

          <article class="price-card">
            <p class="plan">ENTERPRISE</p>
            <h3>Let&rsquo;s talk</h3>
            <p class="price-subtitle">For multi-location retail operations.</p>
            <ul>
              <li>Everything in Pro</li>
              <li>Multi-store dashboard overview</li>
              <li>Custom onboarding &amp; training</li>
              <li>Dedicated assistance</li>
            </ul>
            <a class="button button-outline plan-cta" href="#contact" data-plan="Enterprise (Custom)">Contact sales</a>
          </article>
        </div>

        <p class="pricing-note">Illustrative academic project pricing. No online payment is collected on this website.</p>
      </div>
    </section>

    <!-- 5. Contact Section -->
    <section class="section contact-section" id="contact">
      <div class="container contact-grid">
        <div class="contact-copy">
          <p class="eyebrow">LET&rsquo;S MAKE WORK EASIER</p>
          <h2>Have a question?<br><span>We&rsquo;re listening.</span></h2>
          <p class="lead">
            Tell us about your store size or ask for a walkthrough of QuickPOS. This PHP form validates every field on the server and redirects to a confirmation page.
          </p>

          <div class="contact-meta">
            <div class="contact-detail">
              <span class="contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                  <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                </svg>
              </span>
              <span>hello@quickpos.example</span>
            </div>
            <div class="contact-detail">
              <span class="contact-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <circle cx="12" cy="12" r="10"></circle>
                  <path d="M12 6v6l4 2"></path>
                </svg>
              </span>
              <span>Mon &ndash; Sat, 9:00 AM &ndash; 6:00 PM PKT</span>
            </div>
          </div>
        </div>

        <div class="contact-card">
          <h3>Send us a message</h3>

          <?php if ($errors !== []): ?>
            <div class="notice error" role="alert" aria-live="polite">
              <strong>Please correct the following errors:</strong>
              <ul>
                <?php foreach ($errors as $error): ?>
                  <li><?= escapeHtml($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="post" action="index.php#contact" novalidate>
            <div class="form-group">
              <label for="name">Your name</label>
              <input
                id="name"
                name="name"
                type="text"
                autocomplete="name"
                maxlength="100"
                value="<?= escapeHtml($old['name']) ?>"
                placeholder="e.g. Abdul Hanan"
                class="<?= isset($fieldErrors['name']) ? 'input-error' : '' ?>"
                aria-invalid="<?= isset($fieldErrors['name']) ? 'true' : 'false' ?>"
                required
              >
              <?php if (isset($fieldErrors['name'])): ?>
                <small class="field-error"><?= escapeHtml($fieldErrors['name']) ?></small>
              <?php endif; ?>
            </div>

            <div class="form-group">
              <label for="email">Email address</label>
              <input
                id="email"
                name="email"
                type="email"
                autocomplete="email"
                value="<?= escapeHtml($old['email']) ?>"
                placeholder="you@example.com"
                class="<?= isset($fieldErrors['email']) ? 'input-error' : '' ?>"
                aria-invalid="<?= isset($fieldErrors['email']) ? 'true' : 'false' ?>"
                required
              >
              <?php if (isset($fieldErrors['email'])): ?>
                <small class="field-error"><?= escapeHtml($fieldErrors['email']) ?></small>
              <?php endif; ?>
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea
                id="message"
                name="message"
                rows="4"
                maxlength="2000"
                placeholder="How can QuickPOS help your business?"
                class="<?= isset($fieldErrors['message']) ? 'input-error' : '' ?>"
                aria-invalid="<?= isset($fieldErrors['message']) ? 'true' : 'false' ?>"
                required
              ><?= escapeHtml($old['message']) ?></textarea>
              <?php if (isset($fieldErrors['message'])): ?>
                <small class="field-error"><?= escapeHtml($fieldErrors['message']) ?></small>
              <?php endif; ?>
            </div>

            <button class="button submit-button" type="submit">
              Send message
              <span aria-hidden="true">&rarr;</span>
            </button>
          </form>

          <small class="form-footnote">Demo mode &mdash; server-side PHP validation only; no email is sent and no data is stored.</small>
        </div>
      </div>
    </section>
  </main>

  <!-- 6. Footer -->
  <footer class="footer">
    <div class="container footer-inner">
      <a class="brand footer-brand" href="#home" aria-label="QuickPOS home">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="4"></rect>
            <path d="M9 12h6M12 9v6"></path>
          </svg>
        </span>
        <span class="brand-text">Quick<span>POS</span></span>
      </a>

      <p>Make every business day simpler, faster, and clearer.</p>

      <nav class="footer-links" aria-label="Footer navigation">
        <a href="#features">Features</a>
        <a href="#pricing">Pricing</a>
        <a href="#contact">Contact</a>
        <a href="#home">Back to top &uarr;</a>
      </nav>

      <div class="social-links" aria-label="QuickPOS social links">
        <a href="https://github.com/abdulhanan10/QuickPos" target="_blank" rel="noopener noreferrer" aria-label="QuickPOS GitHub Repository">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
            <path d="M12 .5a12 12 0 0 0-3.79 23.39c.6.11.82-.26.82-.58v-2.02c-3.34.73-4.04-1.61-4.04-1.61-.55-1.39-1.34-1.76-1.34-1.76-1.09-.75.08-.73.08-.73 1.2.09 1.84 1.24 1.84 1.24 1.07 1.83 2.81 1.3 3.49 1 .11-.78.42-1.3.76-1.6-2.67-.3-5.47-1.33-5.47-5.93 0-1.31.47-2.38 1.24-3.22-.12-.3-.54-1.52.12-3.17 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6.01 0c2.29-1.55 3.3-1.23 3.3-1.23.66 1.65.24 2.87.12 3.17.77.84 1.24 1.91 1.24 3.22 0 4.61-2.81 5.62-5.48 5.92.43.37.81 1.1.81 2.22v3.29c0 .32.22.69.83.58A12 12 0 0 0 12 .5Z"></path>
          </svg>
        </a>
        <a href="#contact" aria-label="QuickPOS LinkedIn (placeholder)">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
            <path d="M19 3A2 2 0 0 1 21 5v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h14m-.5 15.5v-5.3a3.26 3.26 0 0 0-3.26-3.26c-.85 0-1.84.52-2.28 1.3v-1.11h-2.79v8.37h2.79v-4.93c0-.77.62-1.4 1.39-1.4a1.4 1.4 0 0 1 1.4 1.4v4.93h2.75M6.88 8.56a1.68 1.68 0 0 0 1.68-1.68c0-.93-.75-1.69-1.68-1.69a1.69 1.69 0 0 0-1.69 1.69c0 .93.76 1.68 1.69 1.68m1.39 9.94v-8.37H5.5v8.37h2.77Z"></path>
          </svg>
        </a>
        <a href="#contact" aria-label="QuickPOS X / Twitter (placeholder)">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true">
            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"></path>
          </svg>
        </a>
      </div>

      <small>&copy; <?= date('Y') ?> QuickPOS. CS4002 Semester Project &mdash; Group QP-22F3444-22F8762.</small>
    </div>
  </footer>

  <script src="assets/app.js"></script>
</body>
</html>
