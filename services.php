<?php
  session_start();
  require_once __DIR__ . '/includes/theme.php';

theme_header([
  'title' => 'Services – Sukrida Elderly Care',
  'description' => 'Explore Sukrida\'s full range of elderly care services including personal care, medical support, dementia care, companionship and more.',
  'active_nav' => 'services',
  'page_title' => 'Our Care Services',
  'page_subtitle' => 'A comprehensive range of professional elderly care services, tailored to your loved one\'s unique needs.',
  'breadcrumb' => [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Services'],
  ],
]);
?>

<!-- SERVICES DETAIL -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      <!-- Personal Care -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 3c1.93 0 3.5 1.57 3.5 3.5S13.93 13 12 13s-3.5-1.57-3.5-3.5S10.07 6 12 6zm7 13H5v-.23c0-.62.28-1.2.76-1.58C7.47 15.82 9.64 15 12 15s4.53.82 6.24 2.19c.48.38.76.97.76 1.58V19z"/></svg>
            </div>
            <h4>Personal Care</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Dignified assistance with daily personal hygiene and physical activities to maintain comfort and independence.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Bathing and grooming assistance</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Dressing and undressing</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Mobility and transfers</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Incontinence care</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Oral hygiene support</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- Medical Support -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10h-4v4h-2v-4H7v-2h4V7h2v4h4v2z"/></svg>
            </div>
            <h4>Medical Support</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Professional health monitoring and coordination with your healthcare team for optimal wellbeing.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Medication reminders and management</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Vital signs monitoring</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Doctor appointment accompaniment</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Chronic condition management</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Post-surgical recovery care</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- Companionship -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
            </div>
            <h4>Companionship</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Meaningful social engagement that combats loneliness and nurtures emotional wellbeing.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Friendly conversation and listening</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Games and recreational activities</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Reading and storytelling</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Assisted outings and walks</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Family visit coordination</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- Homemaking -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/></svg>
            </div>
            <h4>Homemaking</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Light household assistance to ensure a clean, safe, and comfortable living environment.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Meal planning and preparation</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Light housekeeping</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Laundry and linen changes</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Grocery shopping</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Home safety checks</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- Transportation -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.5 16c-.83 0-1.5-.67-1.5-1.5S5.67 13 6.5 13s1.5.67 1.5 1.5S7.33 16 6.5 16zm11 0c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5zM5 11l1.5-4.5h11L19 11H5z"/></svg>
            </div>
            <h4>Transportation</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Safe, reliable, and comfortable transportation for all your senior's travel needs.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Medical appointment transport</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Social and recreational outings</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Errand running</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Airport / station transfers</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Wheelchair-accessible vehicles</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- Dementia Care -->
      <div class="col-md-6 col-lg-4">
        <div class="service-detail-card">
          <div class="service-card-header">
            <div class="s-icon">
              <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </div>
            <h4>Dementia Care</h4>
          </div>
          <div class="service-card-body">
            <p style="font-size:.92rem;color:var(--text-light)">Specialised, compassionate support for seniors living with Alzheimer's or other cognitive conditions.</p>
            <ul class="service-features">
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Trained dementia caregivers</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Structured daily routines</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Wandering prevention strategies</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Cognitive stimulation activities</li>
              <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Family guidance and support</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PRICING -->
<section class="section-padding bg-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Transparent Pricing</span>
      <h2 class="section-title">Simple, Flexible Plans</h2>
      <div class="title-underline mx-auto"></div>
      <p class="section-subtitle">All plans include a dedicated care coordinator and 24/7 support. No hidden fees.</p>
    </div>
    <div class="row g-4 justify-content-center">
      <div class="col-md-4">
        <div class="pricing-card">
          <div class="pricing-plan">Basic</div>
          <div class="pricing-price">₹8,999<span>/month</span></div>
          <p style="font-size:.88rem;color:var(--text-light);margin-top:.5rem;">Perfect for seniors needing light assistance</p>
          <ul class="pricing-features">
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Up to 4 hours/day care</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Personal care assistance</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Companionship</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Weekly care report</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Care coordinator assigned</li>
          </ul>
          <a href="booking.php" class="btn-outline-custom d-block text-center">Get Started</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="pricing-card featured">
          <div class="pricing-badge">Most Popular</div>
          <div class="pricing-plan">Standard</div>
          <div class="pricing-price">₹18,999<span>/month</span></div>
          <p style="font-size:.88rem;color:var(--text-light);margin-top:.5rem;">Comprehensive care for most families</p>
          <ul class="pricing-features">
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Up to 8 hours/day care</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> All Basic plan services</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Medication management</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Homemaking services</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Transportation (2x/week)</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Daily care updates</li>
          </ul>
          <a href="booking.php" class="btn-primary-custom d-block text-center">Get Started</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="pricing-card">
          <div class="pricing-plan">Premium</div>
          <div class="pricing-price">₹34,999<span>/month</span></div>
          <p style="font-size:.88rem;color:var(--text-light);margin-top:.5rem;">Full-time dedicated care and support</p>
          <ul class="pricing-features">
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> 24/7 live-in care</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> All Standard plan services</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Specialised dementia care</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Unlimited transportation</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Monthly family review meeting</li>
            <li><svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg> Priority emergency response</li>
          </ul>
          <a href="booking.php" class="btn-outline-custom d-block text-center">Get Started</a>
        </div>
      </div>
    </div>
    <p class="text-center mt-4" style="font-size:.88rem;color:var(--text-light);">All prices are indicative. Final pricing is personalised after your free care assessment. <a href="contact.php">Contact us</a> for custom plans.</p>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative">
    <h2 class="mb-3">Not Sure Which Plan Is Right for You?</h2>
    <p class="mb-4">Our care team will assess your loved one's needs and recommend the best solution — at no cost.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="booking.php" class="btn-white-custom">Book a Free Assessment</a>
      <a href="contact.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:rgba(255,255,255,.9);">Talk to Us</a>
    </div>
  </div>
</section>

<?php theme_footer();
