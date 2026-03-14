<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $data['title']; ?></title>
  <link rel="stylesheet" href="<?php echo URLROOT; ?>/public/css/landing.css">
</head>

<body>

  <!-- NAV -->
  <nav>
    <div class="nav-brand">
      <div class="nav-logo-icon">⚡</div>
      <div class="nav-logo-text">Surge<span>IQ</span></div>
    </div>
    <div class="nav-links">
      <a href="#features">Features</a>
      <a href="#preview">Product</a>
      <a href="#pricing">Pricing</a>
      <a href="#testimonials">Reviews</a>
    </div>
    <div class="nav-cta">
      <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-outline">Sign In</a>
      <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-primary">Get Started Free →</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-glow"></div>
    <div style="position:relative;z-index:1">
      <div class="hero-badge fade-up"><span>NEW</span> Real-time analytics dashboard</div>
      <h1 class="fade-up delay-1">The dashboard<br>that <span class="grad">works for you.</span></h1>
      <p class="fade-up delay-2">Real-time analytics, customer insights, and revenue tracking — all in one beautifully designed place.</p>
      <div class="hero-cta fade-up delay-3">
        <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-primary btn-xl">Start Free Trial →</a>
        <a href="#preview" class="btn btn-outline btn-lg">See it in action</a>
      </div>
      <div class="hero-hint fade-up delay-4">No credit card required · <strong>Free 14-day trial</strong> · Cancel anytime</div>

      <!-- Stats -->
      <div class="stats-bar fade-up delay-4" style="margin-top:56px">
        <div class="stat-item">
          <div class="stat-val">$1.01M</div>
          <div class="stat-lbl">ARR Tracked</div>
        </div>
        <div class="stat-item">
          <div class="stat-val">12,847</div>
          <div class="stat-lbl">Active Users</div>
        </div>
        <div class="stat-item">
          <div class="stat-val">3.2%</div>
          <div class="stat-lbl">Avg Churn Rate</div>
        </div>
        <div class="stat-item">
          <div class="stat-val">99.9%</div>
          <div class="stat-lbl">Uptime SLA</div>
        </div>
      </div>
    </div>
  </section>

  <!-- FEATURES -->
  <section id="features" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="container">
      <div class="section-tag">Features</div>
      <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px">
        <div>
          <div class="section-title">Everything you need<br>to grow faster.</div>
        </div>
        <div class="section-sub">Stop piecing together data from 5 different tools. SurgeIQ brings everything under one roof.</div>
      </div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feat-icon purple">📊</div>
          <h3>Real-time Analytics</h3>
          <p>Track visitors, signups, and revenue as they happen. Live dashboards update every 60 seconds automatically.</p>
        </div>
        <div class="feature-card">
          <div class="feat-icon green">👥</div>
          <h3>Customer Intelligence</h3>
          <p>Deep customer profiles with MRR contribution, plan history, country, and churn risk scoring.</p>
        </div>
        <div class="feature-card">
          <div class="feat-icon blue">💳</div>
          <h3>Revenue Tracking</h3>
          <p>MRR, ARR, ARPU, and outstanding invoices — all visualized with beautiful charts and trends.</p>
        </div>
        <div class="feature-card">
          <div class="feat-icon pink">🛒</div>
          <h3>Order Management</h3>
          <p>Full order lifecycle tracking from pending to delivered. Filter, search, and export in seconds.</p>
        </div>
        <div class="feature-card">
          <div class="feat-icon yellow">🔔</div>
          <h3>Smart Notifications</h3>
          <p>Instant alerts for upgrades, churn events, new signups, and revenue milestones that matter.</p>
        </div>
        <div class="feature-card">
          <div class="feat-icon teal">🛡️</div>
          <h3>Security & Access</h3>
          <p>Two-factor auth, brute-force protection, active session management, and full login history.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- PRODUCT PREVIEW -->
  <section id="preview">
    <div class="container">
      <div class="section-tag" style="text-align:center">Product Preview</div>
      <div class="section-title" style="text-align:center;max-width:600px;margin:0 auto">See your business<br>at a glance.</div>
      <div class="preview-wrap">
        <div class="preview-bar">
          <div class="dot red"></div>
          <div class="dot yellow"></div>
          <div class="dot green"></div>
          <div class="preview-url">localhost:5050/cleanmvc/dashboard</div>
        </div>
        <div class="preview-inner">
          <div class="mini-stat">
            <div class="mini-stat-val" style="background:var(--gradient);-webkit-background-clip:text;-webkit-text-fill-color:transparent">$84.2k</div>
            <div class="mini-stat-lbl">Monthly Revenue</div>
            <div class="mini-stat-trend">▲ 12.4% vs last month</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-val" style="color:var(--accent3)">12,847</div>
            <div class="mini-stat-lbl">Active Users</div>
            <div class="mini-stat-trend" style="color:var(--accent3)">▲ 8.1% this week</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-val" style="color:var(--accent5)">$293</div>
            <div class="mini-stat-lbl">Avg Revenue / User</div>
            <div class="mini-stat-trend" style="color:var(--accent5)">▲ 3.2% vs last month</div>
          </div>
          <div class="mini-stat">
            <div class="mini-stat-val" style="color:var(--accent4)">3.2%</div>
            <div class="mini-stat-lbl">Churn Rate</div>
            <div class="mini-stat-trend" style="color:var(--accent2)">▼ 0.4% improvement</div>
          </div>
          <div class="preview-chart">
            <?php
            $bars = [40, 55, 35, 70, 60, 80, 65, 90, 75, 85, 72, 95];
            foreach ($bars as $h): ?>
              <div class="bar" style="height:<?php echo $h; ?>%"></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- PRICING -->
  <section id="pricing" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border)">
    <div class="container" style="text-align:center">
      <div class="section-tag">Pricing</div>
      <div class="section-title">Simple, transparent pricing.</div>
      <div class="section-sub" style="margin:0 auto">No hidden fees. No surprises. Upgrade or downgrade anytime.</div>
      <div class="pricing-grid" style="text-align:left">
        <div class="pricing-card">
          <div class="plan-name">Starter</div>
          <div class="plan-price">$49<span>/mo</span></div>
          <div class="plan-desc">Perfect for solo founders and small teams.</div>
          <ul class="plan-features">
            <li>Up to 1,000 customers</li>
            <li>Basic analytics dashboard</li>
            <li>Revenue tracking</li>
            <li>Email notifications</li>
            <li>2 team members</li>
          </ul>
          <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-outline" style="width:100%;justify-content:center">Get Started</a>
        </div>
        <div class="pricing-card featured">
          <div class="pricing-badge">Most Popular</div>
          <div class="plan-name">Pro</div>
          <div class="plan-price">$299<span>/mo</span></div>
          <div class="plan-desc">For growing businesses that need more power.</div>
          <ul class="plan-features">
            <li>Unlimited customers</li>
            <li>Advanced analytics & funnels</li>
            <li>Revenue + churn forecasting</li>
            <li>Smart notifications</li>
            <li>10 team members</li>
            <li>API access</li>
          </ul>
          <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-primary" style="width:100%;justify-content:center">Start Free Trial →</a>
        </div>
        <div class="pricing-card">
          <div class="plan-name">Business</div>
          <div class="plan-price">$799<span>/mo</span></div>
          <div class="plan-desc">For teams that need the full suite.</div>
          <ul class="plan-features">
            <li>Everything in Pro</li>
            <li>Custom integrations</li>
            <li>White-label options</li>
            <li>Dedicated support</li>
            <li>Unlimited team members</li>
            <li>SLA guarantee</li>
          </ul>
          <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-outline" style="width:100%;justify-content:center">Contact Sales</a>
        </div>
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section id="testimonials">
    <div class="container" style="text-align:center">
      <div class="section-tag">Testimonials</div>
      <div class="section-title">Loved by founders worldwide.</div>
      <div class="testimonials-grid" style="text-align:left">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <div class="testi-text">"SurgeIQ replaced three different tools for us. The real-time revenue dashboard is genuinely the best I've seen."</div>
          <div class="testi-author">
            <div class="testi-avatar" style="background:var(--gradient)">AL</div>
            <div>
              <div class="testi-name">Alice Lee</div>
              <div class="testi-role">CEO at Corp.io · Pro Plan</div>
            </div>
          </div>
        </div>
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <div class="testi-text">"We caught a churn spike early because of the alerts. Saved us an estimated $30k MRR in the first month alone."</div>
          <div class="testi-author">
            <div class="testi-avatar" style="background:linear-gradient(135deg,#43e97b,#38bdf8)">SM</div>
            <div>
              <div class="testi-name">Sara Mao</div>
              <div class="testi-role">COO at Design.io · Business Plan</div>
            </div>
          </div>
        </div>
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <div class="testi-text">"The customer intelligence features are unreal. I know exactly who's at risk of churning before they even cancel."</div>
          <div class="testi-author">
            <div class="testi-avatar" style="background:linear-gradient(135deg,#ff6584,#f9ca24)">PN</div>
            <div>
              <div class="testi-name">Priya Nair</div>
              <div class="testi-role">Founder at TechFirm · Pro Plan</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="cta-section">
    <div class="section-tag">Get Started</div>
    <h2>Ready to surge<br>past the competition?</h2>
    <p>Join 12,847 founders already using SurgeIQ to grow their business.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a href="<?php echo URLROOT; ?>/auth/login" class="btn btn-primary btn-xl">Start Your Free Trial →</a>
      <a href="#features" class="btn btn-outline btn-lg">Learn More</a>
    </div>
    <div style="margin-top:20px;font-size:13px;color:var(--muted)">No credit card required · 14-day free trial</div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-brand">
      <div class="nav-logo-icon" style="width:32px;height:32px;font-size:16px;background:var(--gradient);border-radius:8px;display:flex;align-items:center;justify-content:center">⚡</div>
      Surge<span style="color:var(--accent)">IQ</span>
    </div>
    <div class="footer-links">
      <a href="#features">Features</a>
      <a href="#pricing">Pricing</a>
      <a href="#testimonials">Reviews</a>
      <a href="<?php echo URLROOT; ?>/auth/login">Sign In</a>
    </div>
    <div class="footer-copy">© 2026 SurgeIQ. All rights reserved.</div>
  </footer>

</body>

</html>