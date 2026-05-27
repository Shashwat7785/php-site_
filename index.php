<?php
  session_start();
  require_once __DIR__ . '/includes/theme.php';

theme_header([
  'title' => 'Sukrida – Elderly Care Like Family',
  'description' => 'Sukrida provides compassionate, professional elderly care services. Personal care, medical support, companionship and more – right at home.',
  'active_nav' => 'home',
]);
?>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg-shapes">
    <div class="hero-shape hero-shape-1"></div>
    <div class="hero-shape hero-shape-2"></div>
    <div class="hero-shape hero-shape-3"></div>
  </div>
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6 hero-content">
        <div class="hero-tagline">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/></svg>
          Trusted Elderly Care
        </div>
        <h1>Caring for Your<br><em>Loved Ones</em>,<br>Like Family</h1>
        <p class="lead-text">Sukrida provides compassionate, professional elderly care services — helping seniors live with dignity, comfort, and joy in the comfort of their own homes.</p>
        <div class="hero-btns">
          <a href="booking.php" class="btn-primary-custom">Book a Consultation</a>
          <a href="services.php" class="btn-outline-custom">Our Services</a>
        </div>
        <div class="hero-stats">
          <div class="hero-stat">
            <div class="number">500<span style="color:var(--primary)">+</span></div>
            <div class="label">Families Served</div>
          </div>
          <div class="hero-stat">
            <div class="number">10<span style="color:var(--primary)">+</span></div>
            <div class="label">Years Experience</div>
          </div>
          <div class="hero-stat">
            <div class="number">98<span style="color:var(--primary)">%</span></div>
            <div class="label">Satisfaction Rate</div>
          </div>
        </div>
      </div>
      <div class="col-lg-6 hero-visual">
        <div style="position:relative; max-width:420px; margin:0 auto;">
          <div class="hero-card-main">
            <div class="hero-card-img">
              <img src="images/photo-1587040273238-9ba47c714796.jpg" alt="Care professional" style="width:100%;height:100%;object-fit:cover;border-radius:0;object-position:center top;"/>
            </div>
            <div class="hero-card-body">
              <h4>Professional Care at Home</h4>
              <p>Experienced caregivers available 24/7 for your loved ones.</p>
            </div>
          </div>
          <!-- Floating badges -->
          <div class="hero-badge hero-badge-1">
            <div class="badge-icon">
              <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
            </div>
            <div>
              <div style="font-size:.75rem;font-weight:700;color:var(--dark)">Verified Caregivers</div>
              <div style="font-size:.7rem;color:var(--text-light)">Background checked</div>
            </div>
          </div>
          <div class="hero-badge hero-badge-2">
            <div class="badge-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <div>
              <div style="font-size:.75rem;font-weight:700;color:var(--dark)">24/7 Support</div>
              <div style="font-size:.7rem;color:var(--text-light)">Always available</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== TRUST BAR ========== -->
<div class="trust-bar">
  <div class="container">
    <div class="row gy-3 justify-content-center text-center">
      <div class="col-6 col-md-3">
        <div class="trust-item justify-content-center">
          <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg>
          Certified Professionals
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item justify-content-center">
          <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
          Background Verified
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item justify-content-center">
          <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg>
          Available 24/7
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="trust-item justify-content-center">
          <svg viewBox="0 0 24 24"><path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/></svg>
          Care Like Family
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ========== SERVICES ========== -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">What We Offer</span>
      <h2 class="section-title">Comprehensive Care Services</h2>
      <div class="title-underline mx-auto"></div>
      <p class="section-subtitle">We provide a full range of elderly care services tailored to meet the unique needs of every individual.</p>
    </div>
    <div class="row g-4">
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
          </div>
          <h4>Personal Care</h4>
          <p>Assistance with daily activities including bathing, dressing, grooming, and mobility support.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-1.99.9-1.99 2L3 19c0 1.1.89 2 1.99 2H19c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
          </div>
          <h4>Medical Support</h4>
          <p>Medication management, vital monitoring, and coordination with healthcare providers.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
          </div>
          <h4>Companionship</h4>
          <p>Meaningful social interaction, mental stimulation, and emotional support to reduce loneliness.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
          </div>
          <h4>Homemaking</h4>
          <p>Light housekeeping, laundry, meal preparation, and grocery shopping to keep the home comfortable.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
          </div>
          <h4>Transportation</h4>
          <p>Safe, reliable transport to medical appointments, social events, and errands.</p>
        </div>
      </div>
      <div class="col-sm-6 col-lg-4">
        <div class="service-card reveal">
          <div class="service-icon">
            <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          </div>
          <h4>Specialised Dementia Care</h4>
          <p>Expert, compassionate support for seniors with Alzheimer's and other forms of dementia.</p>
        </div>
      </div>
    </div>
    <div class="text-center mt-5">
      <a href="services.php" class="btn-primary-custom">View All Services</a>
    </div>
  </div>
</section>

<!-- ========== WHY CHOOSE US ========== -->
<section class="section-padding bg-section">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <span class="section-label">Why Sukrida</span>
        <h2 class="section-title">Care That Goes Beyond Duty</h2>
        <div class="title-underline left"></div>
        <p class="mb-4" style="color:var(--text-light)">We believe every senior deserves to feel safe, loved, and respected. Our caregivers are trained professionals who treat every client like a family member.</p>
        <div class="why-feature">
          <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4z"/></svg></div>
          <div class="why-text">
            <h5>Rigorous Caregiver Screening</h5>
            <p>Every caregiver undergoes thorough background checks, skills assessments, and ongoing training before joining our team.</p>
          </div>
        </div>
        <div class="why-feature">
          <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M17 12h-5v5h5v-5zM16 1v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2h-1V1h-2zm3 18H5V8h14v11z"/></svg></div>
          <div class="why-text">
            <h5>Personalised Care Plans</h5>
            <p>We create customised care plans that evolve with your loved one's changing needs, ensuring the right level of support at all times.</p>
          </div>
        </div>
        <div class="why-feature">
          <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg></div>
          <div class="why-text">
            <h5>Family Communication Portal</h5>
            <p>Stay informed with regular updates, care logs, and easy communication with your assigned caregiver and care coordinator.</p>
          </div>
        </div>
        <div class="why-feature">
          <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z"/></svg></div>
          <div class="why-text">
            <h5>Round-the-Clock Availability</h5>
            <p>Our support team is available 24 hours a day, 7 days a week, including holidays and emergencies.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="why-visual">
          <div class="why-img-box">
              <img src="images/photo-1758691031235-9db55497d898.jpg" alt="Care community" style="width:100%;height:100%;object-fit:cover;border-radius:0;"/>
            </div>
          <div class="why-badge-float">
            <div class="big-num">10+</div>
            <p>Years of dedicated<br>elderly care service</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== STATS ========== -->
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
          <span class="count"><span class="count-num" data-target="98">0</span><span class="count-suffix">%</span></span>
          <div class="stat-label">Satisfaction Rate</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== HOW IT WORKS ========== -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Getting Started</span>
      <h2 class="section-title">How It Works</h2>
      <div class="title-underline mx-auto"></div>
      <p class="section-subtitle">Getting started with Sukrida is simple. We're with you every step of the way.</p>
    </div>
    <div class="row g-0">
      <div class="col-6 col-md-3">
        <div class="process-step">
          <div class="step-number">1</div>
          <div class="step-connector"></div>
          <h5>Free Consultation</h5>
          <p>Schedule a no-obligation call to discuss your loved one's needs and preferences.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="process-step">
          <div class="step-number">2</div>
          <div class="step-connector"></div>
          <h5>Care Assessment</h5>
          <p>Our care coordinator visits your home to create a personalised care plan.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="process-step">
          <div class="step-number">3</div>
          <div class="step-connector"></div>
          <h5>Caregiver Match</h5>
          <p>We match your loved one with the perfect caregiver based on needs and personality.</p>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="process-step">
          <div class="step-number">4</div>
          <h5>Care Begins</h5>
          <p>Care starts on your schedule with ongoing support and regular check-ins.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== TESTIMONIALS ========== -->
<section class="section-padding bg-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Testimonials</span>
      <h2 class="section-title">What Families Say</h2>
      <div class="title-underline mx-auto"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Sukrida has been a blessing for our family. The caregiver they assigned to my mother is so gentle and attentive. We have complete peace of mind knowing she is well looked after."</p>
          <div class="testimonial-author">
            <div class="author-avatar">R</div>
            <div>
              <div class="author-name">Rekha Sharma</div>
              <div class="author-role">Daughter of client</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"Professional, punctual, and genuinely caring. The team at Sukrida truly treats my father like their own family member. Highly recommend their services to anyone looking for quality elderly care."</p>
          <div class="testimonial-author">
            <div class="author-avatar">A</div>
            <div>
              <div class="author-name">Arjun Mehta</div>
              <div class="author-role">Son of client</div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="testimonial-card">
          <div class="testimonial-stars">★★★★★</div>
          <p class="testimonial-text">"From the first consultation to daily care, Sukrida has been outstanding. Their personalised approach and quick response time give our whole family confidence. We are so grateful."</p>
          <div class="testimonial-author">
            <div class="author-avatar">P</div>
            <div>
              <div class="author-name">Priya Nair</div>
              <div class="author-role">Family member of client</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== CTA BANNER ========== -->
<section class="cta-section">
  <div class="container text-center position-relative">
    <span class="section-label" style="color:rgba(255,255,255,.7);background:rgba(255,255,255,.15);padding:4px 16px;border-radius:50px;">Get Started Today</span>
    <h2 class="mt-3 mb-3">Give Your Loved One the Care<br>They Deserve</h2>
    <p class="mb-4">Reach out to us today for a free consultation. Our care team is ready to help.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="booking.php" class="btn-white-custom">Book a Free Consultation</a>
      <a href="contact.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:rgba(255,255,255,.9);">Contact Us</a>
    </div>
  </div>
</section>


<?php theme_footer();?>
