<?php
  session_start();
  require_once __DIR__ . '/includes/theme.php';

theme_header([
  'title' => 'Resources – Sukrida Elderly Care',
  'description' => 'Helpful guides, articles, and FAQs to support families navigating elderly care decisions.',
  'active_nav' => 'resources',
  'page_title' => 'Care Resources & Guides',
  'page_subtitle' => 'Practical guidance, expert articles, and helpful tools to support families on their elderly care journey.',
  'breadcrumb' => [
    ['label' => 'Home', 'url' => 'index.php'],
    ['label' => 'Resources'],
  ],
]);
?>

<!-- ARTICLES -->
<section class="section-padding">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Knowledge Base</span>
      <h2 class="section-title">Helpful Articles & Guides</h2>
      <div class="title-underline mx-auto"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;">
            <img src="images/photo-1582213782179.jpg" alt="Elderly care guide" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Guide</span>
            <h5>Signs Your Elderly Parent Needs Extra Care</h5>
            <p>Learn the key early warning signs that indicate your loved one may benefit from professional care support.</p>
            <div class="resource-meta">
              <span>5 min read</span>
              <span>·</span>
              <span>Caregiving Basics</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;background:linear-gradient(135deg,#a8e6cf,#56ab91)">
            <img src="images/photo-1661587485949.jpg" alt="Medication management" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Health</span>
            <h5>Managing Medications Safely at Home</h5>
            <p>A comprehensive guide to helping seniors take medications correctly and avoid dangerous interactions.</p>
            <div class="resource-meta">
              <span>7 min read</span>
              <span>·</span>
              <span>Medical Care</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;background:linear-gradient(135deg,#ffecd2,#fcb69f)">
            <img src="images/new-portrait-7-800x800-1.jpg" alt="Combating loneliness" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Wellbeing</span>
            <h5>Combating Loneliness in Elderly Adults</h5>
            <p>Practical strategies to help senior family members stay socially connected and emotionally engaged.</p>
            <div class="resource-meta">
              <span>6 min read</span>
              <span>·</span>
              <span>Mental Health</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;background:linear-gradient(135deg,#d4c5f9,#9b8fd4)">
            <img src="images/photo-1698373890183-ae3943362fda.jpg" alt="Alzheimer's family guide" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Dementia</span>
            <h5>Understanding Alzheimer's: A Family Guide</h5>
            <p>What to expect when a loved one is diagnosed with Alzheimer's and how to provide the best support.</p>
            <div class="resource-meta">
              <span>10 min read</span>
              <span>·</span>
              <span>Dementia Care</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;background:linear-gradient(135deg,#b3d9f7,#5b9bd5)">
            <img src="images/new-portrait-8-800x800-1.jpg" alt="Home safety for elderly" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Safety</span>
            <h5>Making Your Home Safe for Elderly Parents</h5>
            <p>A room-by-room checklist to reduce fall risks and create a safer, more accessible living space.</p>
            <div class="resource-meta">
              <span>8 min read</span>
              <span>·</span>
              <span>Home Safety</span>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-4">
        <div class="resource-card">
          <div class="resource-card-img" style="padding:0;overflow:hidden;background:linear-gradient(135deg,#c3f0ca,#5cb85c)">
            <img src="images/counselling-800x800.jpg" alt="Family conversations about care" style="width:100%;height:100%;object-fit:cover;" />
          </div>
          <div class="resource-card-body">
            <span class="resource-tag">Family</span>
            <h5>How to Talk to Your Parents About Accepting Care</h5>
            <p>Tips for having sensitive, compassionate conversations about care needs with resistant elderly parents.</p>
            <div class="resource-meta">
              <span>6 min read</span>
              <span>·</span>
              <span>Family Guidance</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section-padding bg-section">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Common Questions</span>
      <h2 class="section-title">Frequently Asked Questions</h2>
      <div class="title-underline mx-auto"></div>
    </div>
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="faq-item">
          <div class="faq-question">
            How do I know if my parent needs professional care?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">Common signs include difficulty with daily activities like bathing or dressing, frequent falls, missed medications, increased confusion or memory loss, social withdrawal, weight loss, or a recent hospitalisation. If you notice any of these, a free assessment with our care coordinator can help determine the right level of support.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            How are Sukrida caregivers selected and trained?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">Every caregiver goes through a rigorous multi-step process: criminal background checks, reference verification, skills assessment, and an in-person interview. They then receive specialised training in elderly care, dementia support, first aid, and emergency response. Ongoing training ensures they stay current with best practices.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            Can I change my care plan if my loved one's needs change?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">Absolutely. Care plans are reviewed regularly — typically every 30 days — and can be adjusted at any time as your loved one's needs evolve. You can also request an immediate review by contacting your dedicated care coordinator. There are no penalties for upgrading or modifying your plan.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            What happens if my assigned caregiver is unavailable?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">We maintain a pool of backup caregivers who are briefed on your loved one's care plan and preferences. In the event your primary caregiver is unavailable, we ensure a qualified, familiar substitute is in place with minimal disruption. You are always notified in advance when possible.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            Is Sukrida available in my city?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">We currently operate in 15+ cities across India, including Bengaluru, Chennai, Hyderabad, Mumbai, Pune, Delhi NCR, and more. We are expanding rapidly. If we are not yet in your city, please contact us and we will do our best to assist or refer you to a trusted local provider.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            How do you keep families informed about their loved one's care?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">We provide regular care reports (daily or weekly depending on your plan), and family members can reach their care coordinator any time. We also conduct monthly review calls to discuss progress and any changes. Transparency and communication are central to how we operate.</div>
        </div>

        <div class="faq-item">
          <div class="faq-question">
            What is the minimum commitment period?
            <svg class="faq-icon" viewBox="0 0 24 24" fill="currentColor"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6 1.41-1.41z"/></svg>
          </div>
          <div class="faq-answer">We offer flexible arrangements with no long-term lock-ins. Services can be arranged on a weekly, monthly, or ongoing basis. We recommend a minimum of one month to allow the caregiver and your loved one to build a comfortable relationship, but we understand that needs can be short-term as well.</div>
        </div>

      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section">
  <div class="container text-center position-relative">
    <h2 class="mb-3">Have More Questions?</h2>
    <p class="mb-4">Our care team is happy to answer any questions and guide you through every step of the process.</p>
    <div class="d-flex gap-3 justify-content-center flex-wrap">
      <a href="contact.php" class="btn-white-custom">Contact Our Team</a>
      <a href="booking.php" class="btn-outline-custom" style="border-color:rgba(255,255,255,.6);color:rgba(255,255,255,.9);">Book Free Consultation</a>
    </div>
  </div>
</section>

<!-- FOOTER -->

<?php theme_footer();

