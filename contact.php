<?php
declare(strict_types=1);

session_start();

$smtpConfig = require __DIR__ . '/config/smtp.php';
require_once __DIR__ . '/includes/smtp_mailer.php';
require_once __DIR__ . '/includes/theme.php';

function h(string $value): string
{
  return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function str_length(string $value): int
{
  if (function_exists('mb_strlen')) {
    return mb_strlen($value);
  }
  return strlen($value);
}

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$formData = [
  'name' => '',
  'phone' => '',
  'email' => '',
  'city' => '',
  'service' => '',
  'message' => '',
];
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $submittedToken = (string)($_POST['csrf_token'] ?? '');
  if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
    $errors[] = 'Security check failed. Please refresh the page and try again.';
  }

  foreach (array_keys($formData) as $key) {
    $formData[$key] = trim((string)($_POST[$key] ?? ''));
  }

  if ($formData['name'] === '') {
    $errors[] = 'Name is required.';
  }
  if ($formData['phone'] === '') {
    $errors[] = 'Phone number is required.';
  } elseif (!preg_match('/^[0-9+()\-\s]{8,20}$/', $formData['phone'])) {
    $errors[] = 'Please enter a valid phone number.';
  }
  if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
  }
  if (str_length($formData['message']) > 2000) {
    $errors[] = 'Message is too long. Please keep it under 2000 characters.';
  }

  if (!$errors) {
    $payload = [
      'type' => 'contact',
      'submitted_at' => date('c'),
      'ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
      'user_agent' => (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
      'data' => $formData,
    ];

    $storageDir = __DIR__ . '/data/submissions';
    if (!is_dir($storageDir)) {
      mkdir($storageDir, 0755, true);
    }
    $targetFile = $storageDir . '/contact-' . date('Y-m') . '.jsonl';
    $written = file_put_contents($targetFile, json_encode($payload, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);

    if ($written === false) {
      $errors[] = 'We could not save your request right now. Please call us directly.';
    } else {
      $mailBody = "New contact form submission\n"
        . "Submitted at: " . date('c') . "\n"
        . "Name: " . $formData['name'] . "\n"
        . "Phone: " . $formData['phone'] . "\n"
        . "Email: " . ($formData['email'] !== '' ? $formData['email'] : '-') . "\n"
        . "City: " . ($formData['city'] !== '' ? $formData['city'] : '-') . "\n"
        . "Service: " . ($formData['service'] !== '' ? $formData['service'] : '-') . "\n"
        . "Message:\n" . ($formData['message'] !== '' ? $formData['message'] : '-') . "\n";

      [$mailSent, $mailStatus] = smtp_send_mail($smtpConfig, [
        'from_email' => (string)$smtpConfig['from_email'],
        'from_name' => (string)$smtpConfig['from_name'],
        'to_email' => (string)$smtpConfig['to_email'],
        'to_name' => (string)$smtpConfig['to_name'],
        'subject' => 'Contact Form: ' . $formData['name'],
        'body' => $mailBody,
      ]);

      $userMailSent = true;
      if ($formData['email'] !== '') {
        $confirmBody = "Hello " . $formData['name'] . ",\n\n"
          . "Thank you for contacting Sukrida. We have received your message and our care team will get back to you shortly.\n\n"
          . "Summary of your request:\n"
          . "Phone: " . $formData['phone'] . "\n"
          . "City: " . ($formData['city'] !== '' ? $formData['city'] : '-') . "\n"
          . "Service: " . ($formData['service'] !== '' ? $formData['service'] : '-') . "\n\n"
          . "Warm regards,\n"
          . "Sukrida Care Team";

        [$userMailSent, $userMailStatus] = smtp_send_mail($smtpConfig, [
          'from_email' => (string)$smtpConfig['from_email'],
          'from_name' => (string)$smtpConfig['from_name'],
          'to_email' => $formData['email'],
          'to_name' => $formData['name'],
          'subject' => 'We received your message - Sukrida',
          'body' => $confirmBody,
        ]);

        if (!$userMailSent) {
          $mailLogFile = $storageDir . '/mail-errors.log';
          file_put_contents($mailLogFile, date('c') . " user confirmation mail error: " . $userMailStatus . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
      }

      if (!$mailSent) {
        $mailLogFile = $storageDir . '/mail-errors.log';
        file_put_contents($mailLogFile, date('c') . " contact mail error: " . $mailStatus . PHP_EOL, FILE_APPEND | LOCK_EX);
      }

      $successMessage = 'Thank you. Your message has been received and our team will contact you shortly.';
      if (!$mailSent) {
        $successMessage .= ' Submission saved, but email delivery is delayed.';
      }
      if ($formData['email'] !== '' && $userMailSent) {
        $successMessage .= ' A confirmation email has also been sent to you.';
      }
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
      foreach (array_keys($formData) as $key) {
        $formData[$key] = '';
      }
    }
  }
}

theme_header([
  'title' => 'Contact Us – Sukrida Elderly Care',
  'description' => 'Get in touch with Sukrida\'s care team. We\'re here to help you find the right elderly care solution for your family.',
  'active_nav' => 'contact',
  'page_title' => 'Contact Us',
  'page_subtitle' => 'We\'re here to answer your questions and help you find the right care solution for your family.',
  'breadcrumb' => [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Contact'],
  ],
]);
?>

<!-- CONTACT INFO CARDS -->
<section class="section-padding-sm" style="padding-top:60px">
  <div class="container">
    <div class="row g-4">
      <div class="col-sm-6 col-lg-3">
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
          </div>
          <div class="contact-info-text">
            <h5>Phone</h5>
            <p><a href="tel:+918000000000">+91 80 0000 0000</a></p>
            <p style="font-size:.82rem;">Available 24/7</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
          </div>
          <div class="contact-info-text">
            <h5>Email</h5>
            <p><a href="mailto:care@sukrida.com">care@sukrida.com</a></p>
            <p style="font-size:.82rem;">We reply within 2 hours</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
          </div>
          <div class="contact-info-text">
            <h5>Office Address</h5>
            <p>123, Elderly Care Lane,<br>Bengaluru, KA 560001</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="contact-info-card">
          <div class="contact-info-icon">
            <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
          </div>
          <div class="contact-info-text">
            <h5>Working Hours</h5>
            <p>Care Services: 24/7</p>
            <p style="font-size:.82rem;">Office: Mon–Sat, 9am–7pm</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CONTACT FORM + MAP -->
<section class="section-padding">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-6">
        <div class="contact-form-card">
          <span class="section-label">Send a Message</span>
          <h3 class="mb-1 mt-1">How Can We Help?</h3>
          <p style="color:var(--text-light);font-size:.92rem;margin-bottom:1.75rem;">Fill in the form and a member of our care team will get back to you within 2 hours.</p>

          <?php if ($successMessage !== ''): ?>
            <div class="alert alert-success" role="status" style="border-radius:12px;">
              <?= h($successMessage) ?>
            </div>
          <?php endif; ?>
          <?php if ($errors): ?>
            <div class="alert alert-danger" role="alert" style="border-radius:12px;">
              <ul style="margin:0;padding-left:1.1rem;">
                <?php foreach ($errors as $error): ?>
                  <li><?= h($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form id="contactForm" method="post" action="contact.php" novalidate data-server-handled="true">
            <input type="hidden" name="csrf_token" value="<?= h((string)$_SESSION['csrf_token']) ?>" />
            <div class="row g-3">
              <div class="col-sm-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Your Name *</label>
                  <input type="text" name="name" class="form-control-custom" placeholder="e.g. Rahul Sharma" value="<?= h($formData['name']) ?>" required />
                </div>
              </div>
              <div class="col-sm-6">
                <div class="form-group-custom">
                  <label class="form-label-custom">Phone Number *</label>
                  <input type="tel" name="phone" class="form-control-custom" placeholder="+91 98765 43210" value="<?= h($formData['phone']) ?>" required />
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom">Email Address</label>
                  <input type="email" name="email" class="form-control-custom" placeholder="rahul@example.com" value="<?= h($formData['email']) ?>" />
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom">Your City</label>
                  <input type="text" name="city" class="form-control-custom" placeholder="e.g. Bengaluru" value="<?= h($formData['city']) ?>" />
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom">What type of care are you looking for?</label>
                  <select name="service" class="select-custom">
                    <option value="" <?= $formData['service'] === '' ? 'selected' : '' ?>>Select a service</option>
                    <option value="Personal Care" <?= $formData['service'] === 'Personal Care' ? 'selected' : '' ?>>Personal Care</option>
                    <option value="Medical Support" <?= $formData['service'] === 'Medical Support' ? 'selected' : '' ?>>Medical Support</option>
                    <option value="Companionship" <?= $formData['service'] === 'Companionship' ? 'selected' : '' ?>>Companionship</option>
                    <option value="Homemaking" <?= $formData['service'] === 'Homemaking' ? 'selected' : '' ?>>Homemaking</option>
                    <option value="Dementia Care" <?= $formData['service'] === 'Dementia Care' ? 'selected' : '' ?>>Dementia Care</option>
                    <option value="Live-in Care" <?= $formData['service'] === 'Live-in Care' ? 'selected' : '' ?>>Live-in Care</option>
                    <option value="Not sure – need guidance" <?= $formData['service'] === 'Not sure – need guidance' ? 'selected' : '' ?>>Not sure – need guidance</option>
                  </select>
                </div>
              </div>
              <div class="col-12">
                <div class="form-group-custom">
                  <label class="form-label-custom">Your Message</label>
                  <textarea name="message" class="form-control-custom" rows="4" placeholder="Tell us about your loved one's needs and any questions you have..."><?= h($formData['message']) ?></textarea>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn-primary-custom w-100" style="border:none;">Send Message</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-6">
        <span class="section-label">Our Location</span>
        <h3 class="mb-3 mt-1">Find Us</h3>

        <!-- Map placeholder (replace src with real Google Maps embed in production) -->
        <div class="map-placeholder" style="padding:0;overflow:hidden;border-radius:var(--radius);">
          <img src="images/photo-1582213782179.jpg" alt="Bengaluru office location" style="width:100%;height:100%;object-fit:cover;border-radius:var(--radius);" />
        </div>

        <div class="mt-4">
          <h5 class="mb-3" style="font-family:'Proza Libre',sans-serif;font-weight:700;">Our Service Areas</h5>
          <div class="row g-2">
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Bengaluru</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Chennai</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Hyderabad</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Mumbai</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Pune</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Delhi NCR</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Kolkata</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--bg-section);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:var(--text);">Ahmedabad</div>
            </div>
            <div class="col-6 col-sm-4">
              <div style="background:var(--primary);border-radius:8px;padding:8px 12px;font-size:.88rem;text-align:center;color:white;font-weight:600;">+ More</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative">
    <h2 class="mb-3">Ready to Begin? Book a Free Consultation</h2>
    <p class="mb-4">Let our care experts visit your home, assess your loved one's needs, and design a personalised care plan — completely free.</p>
    <a href="booking.php" class="btn-white-custom">Book Now</a>
  </div>
</section>

<?php theme_footer();
