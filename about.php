<?php
  session_start();
  require_once __DIR__ . '/includes/theme.php';

theme_header([
  'title' => 'About Us – Sukrida Elderly Care',
  'description' => 'Learn about Sukrida\'s mission, values, and the compassionate team behind our elderly care services.',
  'active_nav' => 'about',
  'page_title' => 'About Us',
  'page_subtitle' => 'We are a family of caregivers dedicated to making every senior\'s life better, safer, and more joyful.',
  'breadcrumb' => [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'About Us'],
  ],
]);
?>

<!-- OUR STORY -->
<section class="section-padding">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <img src="images/photo-1758691031235-9db55497d898.jpg" alt="Compassionate elderly care" style="width:100%;height:420px;object-fit:cover;border-radius:var(--radius);" />
      </div>
      <div class="col-lg-6">
        <span class="section-label">Our Story</span>
        <h2 class="section-title">Born from a Family Need</h2>
        <div class="title-underline left"></div>
        <p>Sukrida was founded with a simple but powerful belief: every elderly person deserves to age with dignity, surrounded by people who genuinely care. Our journey began when our founder experienced first-hand the challenges of finding trustworthy, compassionate care for an aging parent.</p>
        <p>That personal experience became the seed of Sukrida — a name derived from Sanskrit meaning <em>"good deeds"</em> or <em>"virtuous actions"</em>. We set out to build a care organisation where warmth, professionalism, and respect go hand in hand.</p>
        <p style="color:var(--text-light);">Today, we proudly serve hundreds of families across India, and our mission remains unchanged: to provide elderly care that truly feels like family.</p>
        <div class="d-flex gap-3 mt-4 flex-wrap">
          <a href="booking.php" class="btn-primary-custom">Book a Consultation</a>
          <a href="contact.php" class="btn-outline-custom">Get in Touch</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MISSION / VISION / VALUES -->
<section class="section-padding bg-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">What Drives Us</span>
      <h2 class="section-title">Our Mission, Vision & Values</h2>
      <div class="title-underline mx-auto"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="mission-card">
          <div class="mission-card-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
          </div>
          <h4>Our Mission</h4>
          <p style="color:var(--text-light);font-size:.95rem;">To provide compassionate, personalised, and professional elderly care services that empower seniors to live with dignity and independence in the comfort of their own homes.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mission-card">
          <div class="mission-card-icon">
            <svg viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>
          </div>
          <h4>Our Vision</h4>
          <p style="color:var(--text-light);font-size:.95rem;">To be India's most trusted elderly care provider — a name synonymous with safety, warmth, and excellence — transforming how society cares for its seniors.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mission-card">
          <div class="mission-card-icon">
            <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
          </div>
          <h4>Our Values</h4>
          <div class="mt-2">
            <div class="value-item"><div class="value-bullet"></div><div><strong>Compassion</strong> – We lead with empathy in every interaction.</div></div>
            <div class="value-item"><div class="value-bullet"></div><div><strong>Integrity</strong> – Honest, transparent, and accountable always.</div></div>
            <div class="value-item"><div class="value-bullet"></div><div><strong>Excellence</strong> – Continuously improving our standards of care.</div></div>
            <div class="value-item"><div class="value-bullet"></div><div><strong>Respect</strong> – Honouring the dignity of every individual.</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="stats-section">
  <div class="container">
    <div class="row align-items-center text-center gy-5">
      <div class="col-6 col-md-3">
        <div class="stat-item">
          <span class="count"><span class="count-num" data-target="500">0</span><span class="count-suffix">+</span></span>
          <div class="stat-label">Families Served</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-item">
          <span class="count"><span class="count-num" data-target="120">0</span><span class="count-suffix">+</span></span>
          <div class="stat-label">Trained Caregivers</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-item">
          <span class="count"><span class="count-num" data-target="10">0</span><span class="count-suffix">+</span></span>
          <div class="stat-label">Years Experience</div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-item">
          <span class="count"><span class="count-num" data-target="15">0</span><span class="count-suffix">+</span></span>
          <div class="stat-label">Cities Covered</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">The People Behind Sukrida</span>
      <h2 class="section-title">Meet Our Leadership Team</h2>
      <div class="title-underline mx-auto"></div>
      <p class="section-subtitle">Our leadership team combines decades of experience in healthcare, social work, and elder care management.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-sm-6 col-lg-3">
        <div class="team-card">
          <div class="team-avatar">
            <img src="images/person1.jpeg" alt="Ananya Krishnan" class="avatar-img">
          </div>
          <div class="team-info">
            <h5>Ananya Krishnan</h5>
            <div class="role">Founder & CEO</div>
            <p>Healthcare professional with 18+ years in elderly care and geriatric support.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="team-card">
          <div class="team-avatar" style="background:linear-gradient(135deg,#a8e6cf,#56ab91)"><img src="images/new-portrait-7-800x800-1.jpg" alt="Ananya Krishnan" class="avatar-img"></div>
          <div class="team-info">
            <h5>Rajesh Mohan</h5>
            <div class="role">Head of Care Operations</div>
            <p>Brings 14 years of operational excellence in home care service delivery.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="team-card">
          <div class="team-avatar" style="background:linear-gradient(135deg,#ffecd2,#fcb69f)"><img src="images/new-portrait-7-800x800-1.jpg" alt="Ananya Krishnan" class="avatar-img"></div>
          <div class="team-info">
            <h5>Sunita Pillai</h5>
            <div class="role">Lead Care Coordinator</div>
            <p>Social worker specialising in dementia care and family counselling.</p>
          </div>
        </div>
      </div>
      <div class="col-sm-6 col-lg-3">
        <div class="team-card">
          <div class="team-avatar" style="background:linear-gradient(135deg,#d4c5f9,#9b8fd4)"><img src="images/person2.jpeg" alt="Ananya Krishnan" class="avatar-img"></div>
          <div class="team-info">
            <h5>Vikram Reddy</h5>
            <div class="role">Medical Advisor</div>
            <p>Consultant geriatrician with expertise in palliative and chronic care.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative">
    <h2 class="mb-3">Ready to Experience Care Like Family?</h2>
    <p class="mb-4">Let us design a personalised care plan for your loved one. The first consultation is free.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="booking.php" class="btn-white-custom">Book Free Consultation</a>
      <a href="services.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:rgba(255,255,255,.9);">View Services</a>
    </div>
  </div>
</section>

<?php theme_footer();
