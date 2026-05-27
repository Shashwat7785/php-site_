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

if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$availableTimeSlots = ['9:00 AM', '10:00 AM', '12:00 PM', '2:00 PM', '3:00 PM', '4:00 PM', '6:00 PM'];

$formData = [
  'full_name' => '',
  'relationship' => '',
  'phone' => '',
  'email' => '',
  'patient_name' => '',
  'patient_age' => '',
  'city' => '',
  'service' => '',
  'hours_per_day' => '',
  'start_timeframe' => '',
  'medical_conditions' => '',
  'additional_notes' => '',
  'preferred_date' => '',
  'consultation_type' => 'Phone Call',
  'preferred_time_slot' => '',
];
$errors = [];
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $submittedToken = (string)($_POST['csrf_token'] ?? '');
  if (!hash_equals($_SESSION['csrf_token'], $submittedToken)) {
    $errors[] = 'Security check failed. Please refresh and submit again.';
  }

  foreach (array_keys($formData) as $key) {
    $formData[$key] = trim((string)($_POST[$key] ?? ''));
  }

  if ($formData['full_name'] === '') {
    $errors[] = 'Your full name is required.';
  }
  if ($formData['relationship'] === '') {
    $errors[] = 'Please select your relationship to the patient.';
  }
  if ($formData['phone'] === '') {
    $errors[] = 'Phone number is required.';
  } elseif (!preg_match('/^[0-9+()\-\s]{8,20}$/', $formData['phone'])) {
    $errors[] = 'Please enter a valid phone number.';
  }
  if ($formData['email'] !== '' && !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
  }
  if ($formData['patient_age'] !== '') {
    $age = filter_var($formData['patient_age'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 50, 'max_range' => 110]]);
    if ($age === false) {
      $errors[] = 'Patient age should be between 50 and 110.';
    }
  }
  if ($formData['city'] === '') {
    $errors[] = 'Please select your city.';
  }
  if ($formData['service'] === '') {
    $errors[] = 'Please select a primary service needed.';
  }
  if ($formData['preferred_date'] === '') {
    $errors[] = 'Preferred date is required.';
  } elseif ($formData['preferred_date'] < date('Y-m-d')) {
    $errors[] = 'Preferred date cannot be in the past.';
  }
  if ($formData['preferred_time_slot'] === '') {
    $errors[] = 'Please choose a preferred time slot.';
  } elseif (!in_array($formData['preferred_time_slot'], $availableTimeSlots, true)) {
    $errors[] = 'Selected time slot is unavailable. Please choose a valid slot.';
  }

  if (!$errors) {
    $payload = [
      'type' => 'booking',
      'submitted_at' => date('c'),
      'ip' => (string)($_SERVER['REMOTE_ADDR'] ?? ''),
      'user_agent' => (string)($_SERVER['HTTP_USER_AGENT'] ?? ''),
      'data' => $formData,
    ];

    $storageDir = __DIR__ . '/data/submissions';
    if (!is_dir($storageDir)) {
      mkdir($storageDir, 0755, true);
    }
    $targetFile = $storageDir . '/booking-' . date('Y-m') . '.jsonl';
    $written = file_put_contents($targetFile, json_encode($payload, JSON_UNESCAPED_UNICODE) . PHP_EOL, FILE_APPEND | LOCK_EX);

    if ($written === false) {
      $errors[] = 'We could not save your booking right now. Please call us directly.';
    } else {
      $mailBody = "New booking form submission\n"
        . "Submitted at: " . date('c') . "\n"
        . "Name: " . $formData['full_name'] . "\n"
        . "Relationship: " . $formData['relationship'] . "\n"
        . "Phone: " . $formData['phone'] . "\n"
        . "Email: " . ($formData['email'] !== '' ? $formData['email'] : '-') . "\n"
        . "Patient name: " . ($formData['patient_name'] !== '' ? $formData['patient_name'] : '-') . "\n"
        . "Patient age: " . ($formData['patient_age'] !== '' ? $formData['patient_age'] : '-') . "\n"
        . "City: " . $formData['city'] . "\n"
        . "Service: " . $formData['service'] . "\n"
        . "Hours/day: " . ($formData['hours_per_day'] !== '' ? $formData['hours_per_day'] : '-') . "\n"
        . "Start timeframe: " . ($formData['start_timeframe'] !== '' ? $formData['start_timeframe'] : '-') . "\n"
        . "Preferred date: " . $formData['preferred_date'] . "\n"
        . "Preferred time: " . $formData['preferred_time_slot'] . "\n"
        . "Consultation type: " . ($formData['consultation_type'] !== '' ? $formData['consultation_type'] : '-') . "\n"
        . "Medical conditions:\n" . ($formData['medical_conditions'] !== '' ? $formData['medical_conditions'] : '-') . "\n"
        . "Additional notes:\n" . ($formData['additional_notes'] !== '' ? $formData['additional_notes'] : '-') . "\n";

      [$mailSent, $mailStatus] = smtp_send_mail($smtpConfig, [
        'from_email' => (string)$smtpConfig['from_email'],
        'from_name' => (string)$smtpConfig['from_name'],
        'to_email' => (string)$smtpConfig['to_email'],
        'to_name' => (string)$smtpConfig['to_name'],
        'subject' => 'Booking Form: ' . $formData['full_name'],
        'body' => $mailBody,
      ]);

      $userMailSent = true;
      if ($formData['email'] !== '') {
        $confirmBody = "Hello " . $formData['full_name'] . ",\n\n"
          . "Thank you for booking a consultation with Sukrida. We have received your request and our care team will contact you to confirm shortly.\n\n"
          . "Booking summary:\n"
          . "Service: " . $formData['service'] . "\n"
          . "Preferred date: " . $formData['preferred_date'] . "\n"
          . "Preferred time: " . $formData['preferred_time_slot'] . "\n"
          . "Consultation type: " . ($formData['consultation_type'] !== '' ? $formData['consultation_type'] : '-') . "\n\n"
          . "Warm regards,\n"
          . "Sukrida Care Team";

        [$userMailSent, $userMailStatus] = smtp_send_mail($smtpConfig, [
          'from_email' => (string)$smtpConfig['from_email'],
          'from_name' => (string)$smtpConfig['from_name'],
          'to_email' => $formData['email'],
          'to_name' => $formData['full_name'],
          'subject' => 'Your consultation request was received - Sukrida',
          'body' => $confirmBody,
        ]);

        if (!$userMailSent) {
          $mailLogFile = $storageDir . '/mail-errors.log';
          file_put_contents($mailLogFile, date('c') . " booking user confirmation mail error: " . $userMailStatus . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
      }

      if (!$mailSent) {
        $mailLogFile = $storageDir . '/mail-errors.log';
        file_put_contents($mailLogFile, date('c') . " booking mail error: " . $mailStatus . PHP_EOL, FILE_APPEND | LOCK_EX);
      }

      $successMessage = 'Booking received. Our team will confirm your consultation shortly.';
      if (!$mailSent) {
        $successMessage .= ' Submission saved, but email delivery is delayed.';
      }
      if ($formData['email'] !== '' && $userMailSent) {
        $successMessage .= ' A confirmation email has also been sent to you.';
      }
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
      foreach (array_keys($formData) as $key) {
        $formData[$key] = $key === 'consultation_type' ? 'Phone Call' : '';
      }
    }
  }
}

theme_header([
  'title' => 'Book a Consultation – Sukrida Elderly Care',
  'description' => 'Book a free elderly care consultation with Sukrida. Our care team will assess your loved one\'s needs and design a personalised care plan.',
  'active_nav' => 'booking',
  'page_title' => 'Book a Free Consultation',
  'page_subtitle' => 'Schedule a no-obligation consultation with our expert care team. We\'ll assess your loved one\'s needs and guide you through the right options.',
  'breadcrumb' => [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Book a Consultation'],
  ],
]);
?>

<!-- BOOKING FORM -->
<section class="section-padding">
  <div class="container">
    <div class="row gy-5 justify-content-center">

      <!-- FORM -->
      <div class="col-lg-7">
        <div class="booking-card">

          <!-- Step indicator -->
          <div class="step-indicator mb-4">
            <div class="step-dot active" id="dot0">1</div>
            <div class="step-line" id="line0"></div>
            <div class="step-dot" id="dot1">2</div>
            <div class="step-line" id="line1"></div>
            <div class="step-dot" id="dot2">3</div>
          </div>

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

          <form id="bookingForm" method="post" action="booking.php" novalidate data-server-handled="true">
            <input type="hidden" name="csrf_token" value="<?= h((string)$_SESSION['csrf_token']) ?>" />
            <input type="hidden" id="preferredTimeSlot" name="preferred_time_slot" value="<?= h($formData['preferred_time_slot']) ?>" />

            <!-- STEP 1: Personal Details -->
            <div class="booking-step">
              <h4 class="mb-1">Your Details</h4>
              <p style="color:var(--text-light);font-size:.9rem;margin-bottom:1.5rem;">Tell us a little about yourself and your loved one.</p>

              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Your Full Name *</label>
                    <input type="text" name="full_name" class="form-control-custom" placeholder="e.g. Priya Sharma" value="<?= h($formData['full_name']) ?>" required />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Your Relationship to Patient *</label>
                    <select name="relationship" class="select-custom" required>
                      <option value="" <?= $formData['relationship'] === '' ? 'selected' : '' ?>>Select relationship</option>
                      <option value="Son / Daughter" <?= $formData['relationship'] === 'Son / Daughter' ? 'selected' : '' ?>>Son / Daughter</option>
                      <option value="Spouse / Partner" <?= $formData['relationship'] === 'Spouse / Partner' ? 'selected' : '' ?>>Spouse / Partner</option>
                      <option value="Sibling" <?= $formData['relationship'] === 'Sibling' ? 'selected' : '' ?>>Sibling</option>
                      <option value="Other Family Member" <?= $formData['relationship'] === 'Other Family Member' ? 'selected' : '' ?>>Other Family Member</option>
                      <option value="Self" <?= $formData['relationship'] === 'Self' ? 'selected' : '' ?>>Self</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Phone Number *</label>
                    <input type="tel" name="phone" class="form-control-custom" placeholder="+91 98765 43210" value="<?= h($formData['phone']) ?>" required />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Email Address</label>
                    <input type="email" name="email" class="form-control-custom" placeholder="priya@example.com" value="<?= h($formData['email']) ?>" />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Patient's Name</label>
                    <input type="text" name="patient_name" class="form-control-custom" placeholder="e.g. Suresh Sharma" value="<?= h($formData['patient_name']) ?>" />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Patient's Age</label>
                    <input type="number" name="patient_age" class="form-control-custom" placeholder="e.g. 74" min="50" max="110" value="<?= h($formData['patient_age']) ?>" />
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group-custom">
                    <label class="form-label-custom">City *</label>
                    <select name="city" class="select-custom" required>
                      <option value="" <?= $formData['city'] === '' ? 'selected' : '' ?>>Select your city</option>
                      <option value="Bengaluru" <?= $formData['city'] === 'Bengaluru' ? 'selected' : '' ?>>Bengaluru</option>
                      <option value="Chennai" <?= $formData['city'] === 'Chennai' ? 'selected' : '' ?>>Chennai</option>
                      <option value="Hyderabad" <?= $formData['city'] === 'Hyderabad' ? 'selected' : '' ?>>Hyderabad</option>
                      <option value="Mumbai" <?= $formData['city'] === 'Mumbai' ? 'selected' : '' ?>>Mumbai</option>
                      <option value="Pune" <?= $formData['city'] === 'Pune' ? 'selected' : '' ?>>Pune</option>
                      <option value="Delhi NCR" <?= $formData['city'] === 'Delhi NCR' ? 'selected' : '' ?>>Delhi NCR</option>
                      <option value="Kolkata" <?= $formData['city'] === 'Kolkata' ? 'selected' : '' ?>>Kolkata</option>
                      <option value="Ahmedabad" <?= $formData['city'] === 'Ahmedabad' ? 'selected' : '' ?>>Ahmedabad</option>
                      <option value="Other" <?= $formData['city'] === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-end mt-3">
                <button type="button" class="btn-primary-custom btn-next-step">Continue →</button>
              </div>
            </div>

            <!-- STEP 2: Care Needs -->
            <div class="booking-step" style="display:none;">
              <h4 class="mb-1">Care Requirements</h4>
              <p style="color:var(--text-light);font-size:.9rem;margin-bottom:1.5rem;">Help us understand what type of care your loved one needs.</p>

              <div class="row g-3">
                <div class="col-12">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Primary Service Needed *</label>
                    <select name="service" class="select-custom" id="serviceSelect" required>
                      <option value="" <?= $formData['service'] === '' ? 'selected' : '' ?>>Select a service</option>
                      <option value="Personal Care (Bathing, Dressing)" <?= $formData['service'] === 'Personal Care (Bathing, Dressing)' ? 'selected' : '' ?>>Personal Care (Bathing, Dressing)</option>
                      <option value="Medical Support & Medication" <?= $formData['service'] === 'Medical Support & Medication' ? 'selected' : '' ?>>Medical Support &amp; Medication</option>
                      <option value="Companionship" <?= $formData['service'] === 'Companionship' ? 'selected' : '' ?>>Companionship</option>
                      <option value="Homemaking" <?= $formData['service'] === 'Homemaking' ? 'selected' : '' ?>>Homemaking</option>
                      <option value="Transportation" <?= $formData['service'] === 'Transportation' ? 'selected' : '' ?>>Transportation</option>
                      <option value="Dementia / Alzheimer's Care" <?= $formData['service'] === "Dementia / Alzheimer's Care" ? 'selected' : '' ?>>Dementia / Alzheimer's Care</option>
                      <option value="Live-in Full-time Care" <?= $formData['service'] === 'Live-in Full-time Care' ? 'selected' : '' ?>>Live-in Full-time Care</option>
                      <option value="Not sure – need assessment" <?= $formData['service'] === 'Not sure – need assessment' ? 'selected' : '' ?>>Not sure – need assessment</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Hours of Care Per Day</label>
                    <select name="hours_per_day" class="select-custom">
                      <option value="" <?= $formData['hours_per_day'] === '' ? 'selected' : '' ?>>Select hours</option>
                      <option value="2-4 hours" <?= $formData['hours_per_day'] === '2-4 hours' ? 'selected' : '' ?>>2-4 hours</option>
                      <option value="4-8 hours" <?= $formData['hours_per_day'] === '4-8 hours' ? 'selected' : '' ?>>4-8 hours</option>
                      <option value="8-12 hours" <?= $formData['hours_per_day'] === '8-12 hours' ? 'selected' : '' ?>>8-12 hours</option>
                      <option value="24 hours (live-in)" <?= $formData['hours_per_day'] === '24 hours (live-in)' ? 'selected' : '' ?>>24 hours (live-in)</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">When to Start Care</label>
                    <select name="start_timeframe" class="select-custom">
                      <option value="" <?= $formData['start_timeframe'] === '' ? 'selected' : '' ?>>Select timeframe</option>
                      <option value="Immediately" <?= $formData['start_timeframe'] === 'Immediately' ? 'selected' : '' ?>>Immediately</option>
                      <option value="Within 1 week" <?= $formData['start_timeframe'] === 'Within 1 week' ? 'selected' : '' ?>>Within 1 week</option>
                      <option value="Within 2 weeks" <?= $formData['start_timeframe'] === 'Within 2 weeks' ? 'selected' : '' ?>>Within 2 weeks</option>
                      <option value="Within 1 month" <?= $formData['start_timeframe'] === 'Within 1 month' ? 'selected' : '' ?>>Within 1 month</option>
                      <option value="Just exploring options" <?= $formData['start_timeframe'] === 'Just exploring options' ? 'selected' : '' ?>>Just exploring options</option>
                    </select>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Medical Conditions (if any)</label>
                    <textarea name="medical_conditions" class="form-control-custom" rows="3" placeholder="e.g. Diabetes, Parkinson's, post-surgery recovery, dementia..."><?= h($formData['medical_conditions']) ?></textarea>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Any Additional Notes</label>
                    <textarea name="additional_notes" class="form-control-custom" rows="2" placeholder="Anything else you'd like us to know..."><?= h($formData['additional_notes']) ?></textarea>
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn-outline-custom btn-prev-step">← Back</button>
                <button type="button" class="btn-primary-custom btn-next-step">Continue →</button>
              </div>
            </div>

            <!-- STEP 3: Date & Time -->
            <div class="booking-step" style="display:none;">
              <h4 class="mb-1">Choose a Date & Time</h4>
              <p style="color:var(--text-light);font-size:.9rem;margin-bottom:1.5rem;">Select your preferred time for a phone or in-home consultation.</p>

              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Preferred Date *</label>
                    <input type="date" name="preferred_date" class="form-control-custom" id="prefDate" value="<?= h($formData['preferred_date']) ?>" required />
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Consultation Type</label>
                    <select name="consultation_type" class="select-custom">
                      <option value="Phone Call" <?= $formData['consultation_type'] === 'Phone Call' ? 'selected' : '' ?>>Phone Call</option>
                      <option value="Video Call" <?= $formData['consultation_type'] === 'Video Call' ? 'selected' : '' ?>>Video Call</option>
                      <option value="In-home Visit" <?= $formData['consultation_type'] === 'In-home Visit' ? 'selected' : '' ?>>In-home Visit</option>
                    </select>
                  </div>
                </div>
                <div class="col-12">
                  <div class="form-group-custom">
                    <label class="form-label-custom">Preferred Time Slot *</label>
                    <div class="time-slot-grid">
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '9:00 AM' ? ' selected' : '' ?>">9:00 AM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '10:00 AM' ? ' selected' : '' ?>">10:00 AM</div>
                      <div class="time-slot unavailable">11:00 AM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '12:00 PM' ? ' selected' : '' ?>">12:00 PM</div>
                      <div class="time-slot unavailable">1:00 PM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '2:00 PM' ? ' selected' : '' ?>">2:00 PM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '3:00 PM' ? ' selected' : '' ?>">3:00 PM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '4:00 PM' ? ' selected' : '' ?>">4:00 PM</div>
                      <div class="time-slot unavailable">5:00 PM</div>
                      <div class="time-slot<?= $formData['preferred_time_slot'] === '6:00 PM' ? ' selected' : '' ?>">6:00 PM</div>
                    </div>
                    <p style="font-size:.78rem;color:var(--text-light);margin-top:.5rem;">Grey slots are already booked. All times are IST.</p>
                  </div>
                </div>
              </div>

              <!-- Booking Summary -->
              <div class="booking-summary mt-4">
                <h6 style="font-family:'Proza Libre',sans-serif;font-weight:700;margin-bottom:1rem;color:var(--dark);">Booking Summary</h6>
                <div class="summary-row">
                  <span>Service</span>
                  <span id="summaryService" style="color:var(--dark);font-weight:500;"><?= h($formData['service'] !== '' ? $formData['service'] : '—') ?></span>
                </div>
                <div class="summary-row">
                  <span>Date</span>
                  <span id="summaryDate" style="color:var(--dark);font-weight:500;"><?= h($formData['preferred_date'] !== '' ? $formData['preferred_date'] : '—') ?></span>
                </div>
                <div class="summary-row">
                  <span>Time</span>
                  <span id="summaryTime" style="color:var(--dark);font-weight:500;"><?= h($formData['preferred_time_slot'] !== '' ? $formData['preferred_time_slot'] : '—') ?></span>
                </div>
                <div class="summary-row">
                  <span>Consultation Fee</span>
                  <span style="color:var(--primary);">FREE</span>
                </div>
              </div>

              <div class="d-flex justify-content-between mt-3">
                <button type="button" class="btn-outline-custom btn-prev-step">← Back</button>
                <button type="submit" class="btn-primary-custom" style="border:none;">Confirm Booking</button>
              </div>
            </div>

          </form>
        </div>
      </div>

      <!-- SIDEBAR INFO -->
      <div class="col-lg-4 col-xl-3">
        <div style="position:sticky;top:100px;">
          <div style="background:var(--bg-section);border-radius:16px;padding:28px 24px;margin-bottom:20px;">
            <h5 style="font-family:'Proza Libre',sans-serif;font-weight:700;margin-bottom:1rem;color:var(--dark);">What to Expect</h5>
            <div class="why-feature" style="margin-bottom:16px;">
              <div class="why-icon" style="width:40px;height:40px;border-radius:10px;flex-shrink:0"><svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg></div>
              <div class="why-text"><h5 style="font-size:.88rem;">30–45 min consultation</h5><p style="font-size:.82rem;">A relaxed conversation about your loved one's needs.</p></div>
            </div>
            <div class="why-feature" style="margin-bottom:16px;">
              <div class="why-icon" style="width:40px;height:40px;border-radius:10px;flex-shrink:0"><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg></div>
              <div class="why-text"><h5 style="font-size:.88rem;">No obligation</h5><p style="font-size:.82rem;">Free assessment with zero pressure to commit.</p></div>
            </div>
            <div class="why-feature" style="margin-bottom:0;">
              <div class="why-icon" style="width:40px;height:40px;border-radius:10px;flex-shrink:0"><svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg></div>
              <div class="why-text"><h5 style="font-size:.88rem;">Personalised plan</h5><p style="font-size:.82rem;">We'll propose a tailored care plan within 24 hours.</p></div>
            </div>
          </div>

          <div style="background:var(--dark);border-radius:16px;padding:28px 24px;color:rgba(255,255,255,.8);">
            <h5 style="font-family:'Proza Libre',sans-serif;font-weight:700;margin-bottom:.75rem;color:var(--white);">Prefer to Call?</h5>
            <p style="font-size:.88rem;margin-bottom:1rem;">Our care advisors are available 24/7 to speak with you directly.</p>
            <a href="tel:+918000000000" style="color:var(--primary);font-weight:700;font-size:1.1rem;display:flex;align-items:center;gap:8px;">
              <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
              +91 80 0000 0000
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const d = document.getElementById('prefDate');
    if (d) {
      const today = new Date().toISOString().split('T')[0];
      d.setAttribute('min', today);
      d.addEventListener('change', () => {
        const el = document.getElementById('summaryDate');
        if (el) el.textContent = d.value ? new Date(d.value).toLocaleDateString('en-IN', {day:'numeric',month:'long',year:'numeric'}) : '—';
      });
    }
  });
</script>

<?php theme_footer();

