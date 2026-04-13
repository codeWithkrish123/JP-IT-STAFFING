<?php
// JP IT Staffing - Home Page
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/header.php';

$page_title = 'Home';
$meta_description = 'Your Trusted IT Staffing Partner in the USA - Connecting top tech talent with leading companies across America';
$meta_keywords = 'IT staffing, tech recruitment, contract staffing, permanent placement, IT jobs, tech talent';

$latestJobs = [
    [
        'id' => 1,
        'title' => 'Senior Full Stack Developer',
        'location' => 'San Francisco, CA',
        'job_type' => 'Full-time',
        'experience' => 'Senior Level',
        'skills' => 'React, Node.js, AWS, PostgreSQL',
        'description' => 'We are looking for an experienced Full Stack Developer to join our growing team.',
        'salary_range' => '$120,000 - $160,000',
        'posted_date' => '2024-01-15'
    ],
    [
        'id' => 2,
        'title' => 'DevOps Engineer',
        'location' => 'New York, NY',
        'job_type' => 'Contract',
        'experience' => 'Senior Level',
        'skills' => 'Docker, Kubernetes, Jenkins, AWS, Azure',
        'description' => 'Seeking a skilled DevOps Engineer to help build and maintain our cloud infrastructure.',
        'salary_range' => '$100 - $150 per hour',
        'posted_date' => '2024-01-14'
    ],
    [
        'id' => 3,
        'title' => 'Data Scientist',
        'location' => 'Remote',
        'job_type' => 'Full-time',
        'experience' => 'Mid Level',
        'skills' => 'Python, Machine Learning, TensorFlow, SQL',
        'description' => 'Join our data science team to work on cutting-edge ML projects.',
        'salary_range' => '$90,000 - $130,000',
        'posted_date' => '2024-01-13'
    ]
];

$testimonials = [
    [
        'client_name' => 'Michael Johnson',
        'company' => 'TechCorp Solutions',
        'role' => 'CTO',
        'message' => 'JP IT Staffing has been instrumental in helping us find top-tier talent. Their process is seamless and the quality of candidates is outstanding.',
        'rating' => 5
    ],
    [
        'client_name' => 'Sarah Williams',
        'company' => 'InnovateDigital',
        'role' => 'HR Director',
        'message' => 'The team at JP IT Staffing goes above and beyond. They truly understand our culture and consistently deliver candidates who are a perfect fit.',
        'rating' => 5
    ],
    [
        'client_name' => 'David Chen',
        'company' => 'CloudTech Systems',
        'role' => 'VP Engineering',
        'message' => 'Their professionalism and dedication to finding the right fit is exceptional. We\'ve hired 12 engineers through JP IT Staffing and every one has been excellent.',
        'rating' => 5
    ]
];
?>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  CDN IMPORTS                                           -->
<!-- ═══════════════════════════════════════════════════════ -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdn.tailwindcss.com"></script>

<script>
tailwind.config = {
  theme: {
    extend: {
      colors: {
        'void': '#050810',
        'navy': '#0A0F1E',
        'navy-mid': '#0D1526',
        'electric': '#2563EB',
        'cyan': '#06B6D4',
        'violet': '#7C3AED',
      },
      fontFamily: {
        'display': ['Syne', 'sans-serif'],
        'body': ['DM Sans', 'sans-serif'],
      }
    }
  }
}
</script>

<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }
  body {
    background: #050810;
    font-family: 'DM Sans', sans-serif;
    color: #e2e8f0;
    overflow-x: hidden;
  }

  /* ── KEYFRAMES ── */
  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(50px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  @keyframes fadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }
  @keyframes float {
    0%,100% { transform: translateY(0px) rotate(0deg); }
    33%      { transform: translateY(-16px) rotate(2deg); }
    66%      { transform: translateY(-8px) rotate(-2deg); }
  }
  @keyframes marquee {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
  }
  @keyframes gradientShift {
    0%,100% { background-position: 0% 50%; }
    50%      { background-position: 100% 50%; }
  }
  @keyframes shimmer {
    0%   { transform: translateX(-150%); }
    100% { transform: translateX(150%); }
  }
  @keyframes pulse-ring {
    0%   { transform: scale(0.8); opacity: 1; }
    100% { transform: scale(2.2); opacity: 0; }
  }
  @keyframes spin-slow {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
  }
  @keyframes blink {
    0%,100% { opacity: 1; }
    50%      { opacity: 0; }
  }
  @keyframes slideIn {
    from { opacity: 0; transform: translateX(30px); }
    to   { opacity: 1; transform: translateX(0); }
  }

  /* ── HERO CANVAS ── */
  #jp-canvas {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
  }

  /* ── GRADIENT TEXT ── */
  .grad-text {
    background: linear-gradient(135deg, #2563EB 0%, #06B6D4 50%, #7C3AED 100%);
    background-size: 200% 200%;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: gradientShift 6s ease infinite;
  }

  /* ── RESPONSIVE IMPROVEMENTS ── */
  @media (max-width: 768px) {
    .lg-two-col {
      grid-template-columns: 1fr !important;
      gap: 40px !important;
    }
    
    .reveal {
      opacity: 1 !important;
      transform: none !important;
    }
    
    #cursor, #cursor-ring {
      display: none;
    }
  }

  @media (max-width: 1024px) {
    .lg\:grid-cols-4 {
      grid-template-columns: repeat(2, 1fr) !important;
    }
  }

  /* ── GLASS CARD ── */
  .glass {
    background: rgba(255,255,255,0.03);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(37,99,235,0.15);
  }
  .glass:hover {
    border-color: rgba(6,182,212,0.4);
    background: rgba(255,255,255,0.06);
  }

  /* ── GRADIENT BUTTON ── */
  .btn-primary {
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #2563EB, #06B6D4, #7C3AED);
    background-size: 200% 200%;
    animation: gradientShift 6s ease infinite;
    color: #fff;
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    border-radius: 12px;
    padding: 14px 32px;
    font-size: 15px;
    letter-spacing: 0.3px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 0 30px rgba(37,99,235,0.3);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    cursor: pointer;
  }
  .btn-primary::after {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 60%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
    animation: shimmer 2.5s linear infinite;
  }
  .btn-primary:hover {
    transform: translateY(-3px) scale(1.03);
    box-shadow: 0 0 50px rgba(6,182,212,0.5);
  }

  .btn-outline {
    position: relative;
    overflow: hidden;
    background: transparent;
    color: #06B6D4;
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    border-radius: 12px;
    padding: 13px 32px;
    font-size: 15px;
    border: 1.5px solid rgba(6,182,212,0.4);
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    cursor: pointer;
  }
  .btn-outline:hover {
    background: rgba(6,182,212,0.1);
    border-color: #06B6D4;
    transform: translateY(-3px);
    box-shadow: 0 0 30px rgba(6,182,212,0.2);
  }

  /* ── SCROLL REVEAL ── */
  .reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.8s cubic-bezier(0.16,1,0.3,1), transform 0.8s cubic-bezier(0.16,1,0.3,1);
  }
  .reveal.visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* ── SERVICE CARD ── */
  .service-card {
    transition: transform 0.4s cubic-bezier(0.16,1,0.3,1), box-shadow 0.4s ease, border-color 0.3s ease;
    border-radius: 20px;
    overflow: hidden;
  }
  .service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 30px 60px rgba(37,99,235,0.15);
  }
  .service-card .icon-wrap {
    transition: transform 0.4s cubic-bezier(0.34,1.56,0.64,1);
  }
  .service-card:hover .icon-wrap {
    transform: scale(1.15) rotate(-5deg);
  }

  /* ── JOB CARD ── */
  .job-card {
    transition: transform 0.4s cubic-bezier(0.16,1,0.3,1), box-shadow 0.4s ease;
    border-radius: 20px;
  }
  .job-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px rgba(37,99,235,0.2);
  }

  /* ── TICKER ── */
  .ticker-outer {
    overflow: hidden;
    -webkit-mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
    mask-image: linear-gradient(to right, transparent 0%, black 10%, black 90%, transparent 100%);
  }
  .ticker-inner {
    display: flex;
    width: max-content;
    animation: marquee 28s linear infinite;
  }
  .ticker-inner:hover { animation-play-state: paused; }

  /* ── TESTIMONIAL ── */
  .t-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 0.7s ease, transform 0.7s ease;
    transform: translateX(40px);
    pointer-events: none;
  }
  .t-slide.active {
    opacity: 1;
    transform: translateX(0);
    pointer-events: all;
    position: relative;
  }
  .t-wrapper { position: relative; min-height: 340px; }

  /* ── ORBIT ── */
  .orbit-ring {
    position: absolute;
    border-radius: 50%;
    border: 1px dashed rgba(37,99,235,0.2);
    animation: spin-slow 20s linear infinite;
  }
  .orbit-dot {
    position: absolute;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: float 5s ease-in-out infinite;
  }

  /* ── NAV ── */
  #site-nav {
    transition: background 0.4s ease, backdrop-filter 0.4s ease, box-shadow 0.4s ease;
  }
  #site-nav.scrolled {
    background: rgba(5,8,16,0.9) !important;
    backdrop-filter: blur(20px);
    box-shadow: 0 1px 0 rgba(37,99,235,0.2);
  }

  /* ── STAT NUMBER ── */
  .stat-num {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: clamp(2.5rem, 5vw, 4rem);
    background: linear-gradient(135deg, #2563EB, #06B6D4, #7C3AED);
    background-size: 200% 200%;
    animation: gradientShift 6s ease infinite;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    line-height: 1;
  }

  /* ── GLOW ORBS ── */
  .glow-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    pointer-events: none;
  }

  /* ── SECTION LABEL ── */
  .section-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'DM Sans', sans-serif;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #06B6D4;
    background: rgba(6,182,212,0.08);
    border: 1px solid rgba(6,182,212,0.2);
    padding: 6px 16px;
    border-radius: 100px;
    margin-bottom: 20px;
  }

  /* ── WHY US CHECK ── */
  .why-item {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid transparent;
    transition: all 0.3s ease;
  }
  .why-item:hover {
    background: rgba(37,99,235,0.06);
    border-color: rgba(37,99,235,0.2);
    transform: translateX(6px);
  }

  /* ── CTA SECTION ── */
  .cta-section {
    background: linear-gradient(135deg, rgba(37,99,235,0.2) 0%, rgba(124,58,237,0.2) 50%, rgba(6,182,212,0.2) 100%);
    position: relative;
    overflow: hidden;
  }
  .cta-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(37,99,235,0.1), rgba(124,58,237,0.1), rgba(6,182,212,0.1));
    background-size: 300% 300%;
    animation: gradientShift 8s ease infinite;
  }

  /* ── HERO TITLE ── */
  .hero-word {
    display: inline-block;
    opacity: 0;
    transform: translateY(60px);
  }

  /* ── SKILL TAGS ── */
  .skill-tag {
    font-size: 11px;
    padding: 4px 10px;
    border-radius: 6px;
    background: rgba(37,99,235,0.1);
    border: 1px solid rgba(37,99,235,0.2);
    color: #93c5fd;
    white-space: nowrap;
  }

  /* ── CURSOR DOT ── */
  #cursor {
    width: 10px; height: 10px;
    background: #06B6D4;
    border-radius: 50%;
    position: fixed;
    pointer-events: none;
    z-index: 9999;
    transition: transform 0.1s ease;
    mix-blend-mode: screen;
  }
  #cursor-ring {
    width: 36px; height: 36px;
    border: 1.5px solid rgba(6,182,212,0.5);
    border-radius: 50%;
    position: fixed;
    pointer-events: none;
    z-index: 9999;
    transition: all 0.18s ease;
    mix-blend-mode: screen;
  }
</style>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  CUSTOM CURSOR (desktop only)                          -->
<!-- ═══════════════════════════════════════════════════════ -->
<div id="cursor"></div>
<div id="cursor-ring"></div>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  NAVBAR (included from header.php)                      -->
<!-- ═══════════════════════════════════════════════════════ -->
<!--  HERO                                                  -->
<!-- ═══════════════════════════════════════════════════════ -->
<section style="position:relative;min-height:100vh;display:flex;align-items:center;justify-content:center;overflow:hidden;background:#050810">
  <!-- Canvas -->
  <canvas id="jp-canvas"></canvas>

  <!-- Glow orbs -->
  <div class="glow-orb" style="width:600px;height:600px;background:rgba(37,99,235,0.15);top:-200px;left:-200px"></div>
  <div class="glow-orb" style="width:500px;height:500px;background:rgba(6,182,212,0.12);bottom:-150px;right:-100px"></div>
  <div class="glow-orb" style="width:400px;height:400px;background:rgba(124,58,237,0.1);top:50%;left:50%;transform:translate(-50%,-50%)"></div>

  <!-- Content -->
  <div style="position:relative;z-index:2;text-align:center;padding:0 24px;max-width:900px;margin:0 auto">
    <!-- Tech badges -->
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-bottom:40px" id="tech-badges">
      <?php $techs = [['fab fa-react','React'],['fab fa-aws','AWS'],['fab fa-python','Python'],['fas fa-code-branch','DevOps'],['fas fa-cloud','Cloud'],['fas fa-brain','AI/ML']]; ?>
      <?php foreach($techs as $i=>$t): ?>
        <span style="padding:7px 16px;border-radius:100px;border:1px solid rgba(6,182,212,0.25);background:rgba(6,182,212,0.06);font-size:13px;color:#67e8f9;font-family:'DM Sans';opacity:0;transform:scale(0.8);animation:fadeIn 0.5s ease <?php echo 0.8+$i*0.1; ?>s forwards">
          <i class="<?php echo $t[0]; ?> mr-1"></i><?php echo $t[1]; ?>
        </span>
      <?php endforeach; ?>
    </div>

    <!-- Headline -->
    <h1 id="hero-headline" style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2.8rem,7vw,5.5rem);line-height:1.05;letter-spacing:-1.5px;color:white;margin-bottom:28px">
      <span class="hero-word" style="animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 1.4s forwards">Your Trusted</span><br>
      <span class="grad-text hero-word" style="animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 1.6s forwards">IT Staffing Partner</span><br>
      <span class="hero-word" style="animation:fadeUp 0.8s cubic-bezier(0.16,1,0.3,1) 1.8s forwards">in the USA</span>
    </h1>

    <!-- Subtitle -->
    <p style="font-size:clamp(1rem,2.5vw,1.25rem);color:rgba(255,255,255,0.55);max-width:520px;margin:0 auto 44px;font-weight:300;line-height:1.7;opacity:0;animation:fadeUp 0.8s ease 2s forwards">
      Connecting top tech talent with leading companies across America
    </p>

    <!-- CTAs -->
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:14px;margin-bottom:60px;opacity:0;animation:fadeUp 0.8s ease 2.2s forwards">
      <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-primary">
        <i class="fas fa-users"></i> Find Talent
      </a>
      <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn-outline">
        <i class="fas fa-briefcase"></i> Find Jobs
      </a>
    </div>

    <!-- Scroll hint -->
    <div style="opacity:0;animation:fadeIn 1s ease 2.8s forwards;display:flex;flex-direction:column;align-items:center;gap:8px">
      <span style="font-size:11px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.3)">Scroll</span>
      <div style="width:1px;height:40px;background:linear-gradient(to bottom,rgba(6,182,212,0.5),transparent)"></div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  STATS                                                 -->
<!-- ═══════════════════════════════════════════════════════ -->
<section style="padding:80px 24px;background:linear-gradient(180deg, rgba(13,21,38,0.9) 0%, rgba(10,15,30,0.95) 100%);border-top:1px solid rgba(37,99,235,0.2);border-bottom:1px solid rgba(37,99,235,0.2)">
  <div style="max-width:900px;margin:0 auto;display:grid;grid-template-columns:repeat(2,1fr);gap:40px" class="md:grid-cols-4 reveal">
    <div style="text-align:center;padding:24px;border-right:1px solid rgba(37,99,235,0.1)">
      <div class="stat-num" data-target="500" data-suffix="+">0</div>
      <div style="margin-top:8px;font-size:14px;color:rgba(255,255,255,0.5);font-weight:500;letter-spacing:0.5px">Successful Placements</div>
    </div>
    <div style="text-align:center;padding:24px;border-right:1px solid rgba(37,99,235,0.1)">
      <div class="stat-num" data-target="200" data-suffix="+">0</div>
      <div style="margin-top:8px;font-size:14px;color:rgba(255,255,255,0.5);font-weight:500;letter-spacing:0.5px">Happy Clients</div>
    </div>
    <div style="text-align:center;padding:24px;border-right:1px solid rgba(37,99,235,0.1)">
      <div class="stat-num" data-target="15" data-suffix="+">0</div>
      <div style="margin-top:8px;font-size:14px;color:rgba(255,255,255,0.5);font-weight:500;letter-spacing:0.5px">Years Experience</div>
    </div>
    <div style="text-align:center;padding:24px">
      <div class="stat-num" data-target="98" data-suffix="%">0</div>
      <div style="margin-top:8px;font-size:14px;color:rgba(255,255,255,0.5);font-weight:500;letter-spacing:0.5px">Client Satisfaction</div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  SERVICES                                              -->
<!-- ═══════════════════════════════════════════════════════ -->
<section style="padding:100px 24px;background:#050810;position:relative;overflow:hidden">
  <div class="glow-orb" style="width:500px;height:500px;background:rgba(37,99,235,0.07);top:50%;left:50%;transform:translate(-50%,-50%)"></div>
  <div style="max-width:1200px;margin:0 auto;position:relative;z-index:1">
    <div style="text-align:center;margin-bottom:64px" class="reveal">
      <div class="section-label"><i class="fas fa-sparkles text-xs"></i> What We Offer</div>
      <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2rem,4vw,3rem);color:white;letter-spacing:-0.5px">
        Our <span class="grad-text">Services</span>
      </h2>
      <p style="margin-top:16px;color:rgba(255,255,255,0.45);max-width:480px;margin-left:auto;margin-right:auto;font-size:16px;line-height:1.7">
        Comprehensive IT staffing solutions tailored to your needs
      </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px">
      <?php
      $services = [
        ['fa-handshake','IT Contract Staffing','Flexible contract solutions for short-term and long-term projects with top-tier talent.','services.php#contract-staffing','#2563EB','#06B6D4'],
        ['fa-user-tie','Permanent Placement','Find the perfect long-term team members who align with your company culture and goals.','services.php#permanent-placement','#7C3AED','#2563EB'],
        ['fa-crown','Executive Search','Identify and recruit top-level executives and C-suite talent for leadership positions.','services.php#executive-search','#06B6D4','#7C3AED'],
        ['fa-project-diagram','Project-Based Hiring','Dedicated teams for specific projects with clear timelines and deliverables.','services.php#project-based','#2563EB','#06B6D4'],
        ['fa-laptop-house','Remote Talent Solutions','Access to global talent pool with remote work expertise and collaboration tools.','services.php#remote-talent','#7C3AED','#2563EB'],
        ['fa-users-cog','Staff Augmentation','Quickly scale your team with skilled professionals to meet project demands.','services.php#staff-augmentation','#06B6D4','#7C3AED'],
      ];
      foreach($services as $i=>$s): ?>
      <div class="glass service-card reveal" style="padding:36px;transition-delay:<?php echo $i*0.07; ?>s">
        <div class="icon-wrap" style="width:60px;height:60px;border-radius:16px;background:linear-gradient(135deg,<?php echo $s[4]; ?>22,<?php echo $s[5]; ?>22);border:1px solid <?php echo $s[4]; ?>33;display:flex;align-items:center;justify-content:center;margin-bottom:24px">
          <i class="fas <?php echo $s[0]; ?>" style="font-size:22px;background:linear-gradient(135deg,<?php echo $s[4]; ?>,<?php echo $s[5]; ?>);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent"></i>
        </div>
        <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:20px;color:white;margin-bottom:12px"><?php echo $s[1]; ?></h3>
        <p style="font-size:14px;color:rgba(255,255,255,0.45);line-height:1.75;margin-bottom:24px"><?php echo $s[2]; ?></p>
        <a href="<?php echo SITE_URL.'/'.$s[3]; ?>" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:600;color:#06B6D4;text-decoration:none;transition:gap 0.2s ease" class="learn-more-link">
          Learn More <i class="fas fa-arrow-right" style="font-size:11px"></i>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  WHY CHOOSE US                                         -->
<!-- ═══════════════════════════════════════════════════════ -->
<section style="padding:100px 24px;background:linear-gradient(180deg,#0A0F1E 0%,#050810 100%);position:relative;overflow:hidden">
  <div style="max-width:1200px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:center" class="lg-two-col">
    <!-- Left -->
    <div class="reveal">
      <div class="section-label"><i class="fas fa-award text-xs"></i> Why Us</div>
      <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2rem,3.5vw,2.8rem);color:white;letter-spacing:-0.5px;margin-bottom:40px">
        Why Choose <span class="grad-text">JP IT Staffing</span>
      </h2>
      <div style="display:flex;flex-direction:column;gap:8px">
        <?php
        $reasons = [
          ['fa-award','Industry Expertise','15+ years of specialized IT staffing experience across multiple industries and technologies.'],
          ['fa-bolt','Quick Turnaround','Average placement time of 2 weeks for contract and 4 weeks for permanent roles.'],
          ['fa-shield-alt','Quality Assurance','98% client satisfaction with comprehensive screening and vetting processes.'],
          ['fa-handshake','Partnership Approach','We work as an extension of your team, understanding your unique culture and requirements.'],
        ];
        foreach($reasons as $r): ?>
        <div class="why-item">
          <div style="width:44px;height:44px;border-radius:12px;background:rgba(37,99,235,0.12);border:1px solid rgba(37,99,235,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="fas <?php echo $r[0]; ?>" style="color:#06B6D4;font-size:16px"></i>
          </div>
          <div>
            <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:16px;color:white;margin-bottom:6px"><?php echo $r[1]; ?></h3>
            <p style="font-size:14px;color:rgba(255,255,255,0.45);line-height:1.65"><?php echo $r[2]; ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Right — Orbit visual -->
    <div class="reveal" style="position:relative;height:400px;display:flex;align-items:center;justify-content:center">
      <!-- Rings -->
      <div class="orbit-ring" style="width:340px;height:340px;top:50%;left:50%;transform:translate(-50%,-50%)"></div>
      <div class="orbit-ring" style="width:220px;height:220px;top:50%;left:50%;transform:translate(-50%,-50%);animation-direction:reverse;animation-duration:14s"></div>

      <!-- Center -->
      <div style="position:relative;z-index:2;width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#06B6D4);display:flex;align-items:center;justify-content:center;box-shadow:0 0 60px rgba(37,99,235,0.4)">
        <i class="fas fa-users" style="color:white;font-size:28px"></i>
        <!-- Pulse rings -->
        <div style="position:absolute;inset:0;border-radius:50%;border:2px solid rgba(37,99,235,0.4);animation:pulse-ring 2.5s ease-out infinite"></div>
        <div style="position:absolute;inset:0;border-radius:50%;border:2px solid rgba(6,182,212,0.3);animation:pulse-ring 2.5s ease-out 0.8s infinite"></div>
      </div>

      <!-- Orbit dots -->
      <?php $orbs=[
        ['fa-code','top:8%','left:50%','transform:translateX(-50%)','#2563EB'],
        ['fa-database','top:50%','right:5%','transform:translateY(-50%)','#06B6D4'],
        ['fa-cloud','bottom:8%','left:50%','transform:translateX(-50%)','#7C3AED'],
        ['fa-shield-alt','top:50%','left:5%','transform:translateY(-50%)','#2563EB'],
        ['fa-chart-line','top:22%','right:18%','','#06B6D4'],
        ['fa-lock','bottom:22%','left:18%','','#7C3AED'],
      ];
      foreach($orbs as $j=>$orb): ?>
      <div class="orbit-dot" style="width:52px;height:52px;background:<?php echo $orb[4]; ?>18;border:1px solid <?php echo $orb[4]; ?>44;position:absolute;<?php echo $orb[1];?>;<?php echo $orb[2];?>;<?php echo $orb[3]?>;animation-delay:<?php echo $j*0.8; ?>s">
        <i class="fas <?php echo $orb[0]; ?>" style="color:<?php echo $orb[4]; ?>;font-size:18px"></i>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  INDUSTRIES TICKER                                     -->
<!-- ═══════════════════════════════════════════════════════ -->
<section style="padding:80px 0;background:#050810;border-top:1px solid rgba(37,99,235,0.1)">
  <div style="text-align:center;margin-bottom:48px;padding:0 24px" class="reveal">
    <div class="section-label" style="margin:0 auto 16px"><i class="fas fa-building text-xs"></i> Industries</div>
    <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(1.8rem,3.5vw,2.5rem);color:white">
      Industries We <span class="grad-text">Serve</span>
    </h2>
  </div>

  <div class="ticker-outer">
    <div class="ticker-inner">
      <?php
      $industries = [
        ['fa-heartbeat','Healthcare IT'],['fa-university','Financial Services'],
        ['fa-shopping-cart','Retail & E-Commerce'],['fa-landmark','Government & Defense'],
        ['fa-industry','Manufacturing'],['fa-satellite','Telecommunications'],
        ['fa-graduation-cap','Education Technology'],['fa-lock','Cybersecurity'],
        ['fa-car','Automotive Tech'],['fa-flask','BioTech & Pharma'],
      ];
      // Doubled for seamless loop
      $all = array_merge($industries, $industries);
      foreach($all as $ind): ?>
      <div style="display:flex;align-items:center;gap:10px;padding:12px 24px;border-radius:12px;border:1px solid rgba(37,99,235,0.2);background:rgba(37,99,235,0.06);white-space:nowrap;margin-right:16px;flex-shrink:0">
        <i class="fas <?php echo $ind[0]; ?>" style="color:#06B6D4;font-size:15px"></i>
        <span style="color:white;font-size:14px;font-weight:500"><?php echo $ind[1]; ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  TESTIMONIALS                                          -->
<!-- ═══════════════════════════════════════════════════════ -->
<section id="testimonials" style="padding:100px 24px;background:linear-gradient(180deg,#050810,#0A0F1E)">
  <div style="max-width:800px;margin:0 auto">
    <div style="text-align:center;margin-bottom:64px" class="reveal">
      <div class="section-label" style="margin:0 auto 16px"><i class="fas fa-star text-xs"></i> Client Stories</div>
      <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2rem,4vw,3rem);color:white;letter-spacing:-0.5px">
        Client <span class="grad-text">Testimonials</span>
      </h2>
      <p style="margin-top:14px;color:rgba(255,255,255,0.4);font-size:16px">
        Hear what our clients have to say about their experience with JP IT Staffing
      </p>
    </div>

    <div class="reveal">
      <!-- Slider wrapper -->
      <div class="t-wrapper glass" style="border-radius:24px;padding:56px 48px;position:relative;overflow:hidden">
        <!-- Decorative quote mark -->
        <div style="position:absolute;top:24px;left:32px;font-family:'Syne',sans-serif;font-size:120px;font-weight:800;color:rgba(37,99,235,0.08);line-height:1;pointer-events:none">"</div>

        <?php if (!empty($testimonials)): ?>
          <?php foreach ($testimonials as $index => $testimonial): ?>
          <div class="t-slide <?php echo $index===0?'active':''; ?>" data-index="<?php echo $index; ?>">
            <!-- Stars -->
            <div style="display:flex;gap:4px;margin-bottom:28px;justify-content:center">
              <?php for($i=1;$i<=5;$i++): ?>
                <i class="fas fa-star" style="color:<?php echo $i<=$testimonial['rating']?'#FBBF24':'rgba(255,255,255,0.1)'; ?>;font-size:16px"></i>
              <?php endfor; ?>
            </div>
            <blockquote style="font-size:clamp(1rem,2.5vw,1.2rem);color:rgba(255,255,255,0.75);line-height:1.8;text-align:center;font-style:italic;margin-bottom:36px">
              "<?php echo htmlspecialchars($testimonial['message']); ?>"
            </blockquote>
            <div style="display:flex;align-items:center;justify-content:center;gap:16px">
              <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#2563EB,#06B6D4);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;color:white;font-size:16px">
                <?php echo strtoupper(substr($testimonial['client_name'],0,1).substr(strrchr($testimonial['client_name'],' '),1,1)); ?>
              </div>
              <div style="text-align:left">
                <div style="font-family:'Syne',sans-serif;font-weight:700;color:white;font-size:16px"><?php echo htmlspecialchars($testimonial['client_name']); ?></div>
                <div style="font-size:13px;color:rgba(255,255,255,0.4)"><?php echo htmlspecialchars($testimonial['role']); ?> · <span style="color:#06B6D4"><?php echo htmlspecialchars($testimonial['company']); ?></span></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <!-- Dots -->
      <div style="display:flex;justify-content:center;gap:8px;margin-top:24px">
        <?php foreach($testimonials as $index=>$t): ?>
        <button class="t-dot" data-index="<?php echo $index; ?>" style="height:4px;border-radius:100px;background:<?php echo $index===0?'#2563EB':'rgba(255,255,255,0.15)'; ?>;border:none;cursor:pointer;transition:all 0.3s ease;width:<?php echo $index===0?'32px':'12px'; ?>;padding:0"></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  LATEST JOBS                                           -->
<!-- ═══════════════════════════════════════════════════════ -->
<section id="latest-jobs" style="padding:100px 24px;background:#050810;position:relative;overflow:hidden">
  <div class="glow-orb" style="width:600px;height:600px;background:rgba(124,58,237,0.07);bottom:-200px;right:-100px"></div>
  <div style="max-width:1200px;margin:0 auto;position:relative;z-index:1">
    <div style="text-align:center;margin-bottom:64px" class="reveal">
      <div class="section-label" style="margin:0 auto 16px"><i class="fas fa-briefcase text-xs"></i> Open Roles</div>
      <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2rem,4vw,3rem);color:white;letter-spacing:-0.5px">
        Latest <span class="grad-text">Opportunities</span>
      </h2>
      <p style="margin-top:14px;color:rgba(255,255,255,0.4);font-size:16px">
        Explore our latest job openings and find your next career move
      </p>
    </div>

    <?php if (!empty($latestJobs)): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;margin-bottom:48px">
      <?php foreach ($latestJobs as $index => $job): ?>
      <div class="glass job-card reveal" style="padding:32px;transition-delay:<?php echo $index*0.1; ?>s;position:relative;overflow:hidden">
        <!-- Top accent -->
        <div style="position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,#2563EB,#06B6D4)"></div>

        <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px">
          <div style="width:48px;height:48px;border-radius:14px;background:linear-gradient(135deg,rgba(37,99,235,0.2),rgba(6,182,212,0.2));border:1px solid rgba(37,99,235,0.3);display:flex;align-items:center;justify-content:center">
            <i class="fas fa-briefcase" style="color:#06B6D4;font-size:18px"></i>
          </div>
          <span style="padding:5px 12px;border-radius:100px;background:rgba(37,99,235,0.12);border:1px solid rgba(37,99,235,0.25);font-size:11px;font-weight:600;color:#93c5fd;letter-spacing:0.5px">
            <?php echo htmlspecialchars($job['job_type']); ?>
          </span>
        </div>

        <h3 style="font-family:'Syne',sans-serif;font-weight:700;font-size:18px;color:white;margin-bottom:16px;line-height:1.3">
          <?php echo htmlspecialchars($job['title']); ?>
        </h3>

        <div style="display:flex;flex-direction:column;gap:8px;margin-bottom:20px">
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,0.45)">
            <i class="fas fa-map-marker-alt" style="color:#06B6D4;width:14px"></i>
            <?php echo htmlspecialchars($job['location']); ?>
          </div>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,0.45)">
            <i class="fas fa-layer-group" style="color:#06B6D4;width:14px"></i>
            <?php echo htmlspecialchars($job['experience']); ?>
          </div>
          <?php if (!empty($job['salary_range'])): ?>
          <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:rgba(255,255,255,0.45)">
            <i class="fas fa-dollar-sign" style="color:#06B6D4;width:14px"></i>
            <?php echo htmlspecialchars($job['salary_range']); ?>
          </div>
          <?php endif; ?>
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:6px;margin-bottom:24px">
          <?php $skills=explode(',',$job['skills']); ?>
          <?php foreach(array_slice($skills,0,3) as $skill): ?>
            <span class="skill-tag"><?php echo htmlspecialchars(trim($skill)); ?></span>
          <?php endforeach; ?>
          <?php if(count($skills)>3): ?>
            <span class="skill-tag">+<?php echo count($skills)-3; ?></span>
          <?php endif; ?>
        </div>

        <div style="display:flex;align-items:center;justify-content:space-between;padding-top:20px;border-top:1px solid rgba(255,255,255,0.06)">
          <span style="font-size:12px;color:rgba(255,255,255,0.3)">
            <?php echo isset($job['posted_date']) ? date('M d, Y', strtotime($job['posted_date'])) : ''; ?>
          </span>
          <a href="<?php echo SITE_URL; ?>/apply.php?job_id=<?php echo $job['id']; ?>" class="btn-primary" style="padding:9px 20px;font-size:13px;border-radius:10px">
            Apply Now
          </a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div style="text-align:center" class="reveal">
      <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn-primary" style="font-size:15px;padding:16px 40px">
        View All Jobs <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  CTA BANNER                                            -->
<!-- ═══════════════════════════════════════════════════════ -->
<section class="cta-section" style="padding:100px 24px">
  <div style="max-width:720px;margin:0 auto;text-align:center;position:relative;z-index:1" class="reveal">
    <div class="section-label" style="margin:0 auto 24px"><i class="fas fa-rocket text-xs"></i> Get Started Today</div>
    <h2 style="font-family:'Syne',sans-serif;font-weight:800;font-size:clamp(2rem,5vw,3.5rem);color:white;letter-spacing:-0.5px;line-height:1.1;margin-bottom:20px">
      Ready to <span class="grad-text">Hire or Get Hired</span>?
    </h2>
    <p style="font-size:17px;color:rgba(255,255,255,0.5);line-height:1.7;max-width:500px;margin:0 auto 44px">
      Join thousands of companies and professionals who have found their perfect match through JP IT Staffing
    </p>
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:14px;margin-bottom:48px">
      <a href="<?php echo SITE_URL; ?>/contact.php" class="btn-primary" style="padding:16px 36px;font-size:16px">
        <i class="fas fa-users"></i> Hire Talent
      </a>
      <a href="<?php echo SITE_URL; ?>/jobs.php" class="btn-outline" style="padding:15px 36px;font-size:16px">
        <i class="fas fa-briefcase"></i> Find a Job
      </a>
    </div>
    <!-- Contact links -->
    <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:32px">
      <a href="tel:<?php echo str_replace([' ','(',')','- '],'',(defined('SITE_PHONE')?SITE_PHONE:'+1-800-000-0000')); ?>" style="display:flex;align-items:center;gap:10px;font-size:14px;color:rgba(255,255,255,0.5);text-decoration:none;transition:color 0.2s ease" class="hover-white">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(37,99,235,0.15);border:1px solid rgba(37,99,235,0.25);display:flex;align-items:center;justify-content:center">
          <i class="fas fa-phone" style="color:#06B6D4;font-size:14px"></i>
        </div>
        <?php echo defined('SITE_PHONE')?SITE_PHONE:'+1 (800) 000-0000'; ?>
      </a>
      <a href="mailto:<?php echo defined('SITE_EMAIL')?SITE_EMAIL:'info@jpstaffing.com'; ?>" style="display:flex;align-items:center;gap:10px;font-size:14px;color:rgba(255,255,255,0.5);text-decoration:none;transition:color 0.2s ease">
        <div style="width:36px;height:36px;border-radius:10px;background:rgba(37,99,235,0.15);border:1px solid rgba(37,99,235,0.25);display:flex;align-items:center;justify-content:center">
          <i class="fas fa-envelope" style="color:#06B6D4;font-size:14px"></i>
        </div>
        <?php echo defined('SITE_EMAIL')?SITE_EMAIL:'info@jpstaffing.com'; ?>
      </a>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- ═══════════════════════════════════════════════════════ -->
<!--  ALL JAVASCRIPT                                        -->
<!-- ═══════════════════════════════════════════════════════ -->
<script>
document.addEventListener('DOMContentLoaded', function () {

  /* ── 1. CUSTOM CURSOR ── */
  const cur = document.getElementById('cursor');
  const ring = document.getElementById('cursor-ring');
  if (window.innerWidth > 768 && cur && ring) {
    let mx=0, my=0, rx=0, ry=0;
    document.addEventListener('mousemove', e => { mx=e.clientX; my=e.clientY; });
    (function animate() {
      rx += (mx - rx) * 0.18; ry += (my - ry) * 0.18;
      cur.style.left  = (mx - 5) + 'px'; cur.style.top  = (my - 5) + 'px';
      ring.style.left = (rx - 18) + 'px'; ring.style.top = (ry - 18) + 'px';
      requestAnimationFrame(animate);
    })();
    document.querySelectorAll('a,button').forEach(el => {
      el.addEventListener('mouseenter', () => { ring.style.transform='scale(1.6)'; ring.style.borderColor='rgba(37,99,235,0.6)'; });
      el.addEventListener('mouseleave', () => { ring.style.transform='scale(1)'; ring.style.borderColor='rgba(6,182,212,0.5)'; });
    });
  }

  /* ── 2. NAVBAR SCROLL ── */
  const nav = document.getElementById('site-nav');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  /* ── 3. PARTICLE CANVAS ── */
  const canvas = document.getElementById('jp-canvas');
  const ctx = canvas.getContext('2d');
  let W, H, particles = [];

  function resize() {
    W = canvas.width  = canvas.offsetWidth;
    H = canvas.height = canvas.offsetHeight;
  }
  resize();
  window.addEventListener('resize', resize, { passive: true });

  const COLORS = ['#2563EB','#06B6D4','#7C3AED'];
  class Particle {
    constructor() { this.reset(); }
    reset() {
      this.x  = Math.random() * W;
      this.y  = Math.random() * H;
      this.vx = (Math.random() - 0.5) * 0.4;
      this.vy = (Math.random() - 0.5) * 0.4;
      this.r  = Math.random() * 2 + 1;
      this.col = COLORS[Math.floor(Math.random()*COLORS.length)];
    }
    update() {
      this.x += this.vx; this.y += this.vy;
      if (this.x < 0 || this.x > W || this.y < 0 || this.y > H) this.reset();
    }
    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r, 0, Math.PI*2);
      ctx.fillStyle = this.col + 'CC';
      ctx.fill();
    }
  }

  let mouse = { x: -1000, y: -1000 };
  canvas.parentElement.addEventListener('mousemove', e => {
    const rect = canvas.getBoundingClientRect();
    mouse.x = e.clientX - rect.left;
    mouse.y = e.clientY - rect.top;
  }, { passive: true });

  for (let i = 0; i < 90; i++) particles.push(new Particle());

  (function loop() {
    ctx.clearRect(0, 0, W, H);
    particles.forEach(p => { p.update(); p.draw(); });
    // Lines
    for (let i = 0; i < particles.length; i++) {
      for (let j = i+1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx*dx + dy*dy);
        if (dist < 130) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = `rgba(37,99,235,${0.12 * (1 - dist/130)})`;
          ctx.lineWidth = 0.8;
          ctx.stroke();
        }
      }
      // Mouse attraction
      const mdx = particles[i].x - mouse.x;
      const mdy = particles[i].y - mouse.y;
      const md  = Math.sqrt(mdx*mdx + mdy*mdy);
      if (md < 150) {
        ctx.beginPath();
        ctx.moveTo(particles[i].x, particles[i].y);
        ctx.lineTo(mouse.x, mouse.y);
        ctx.strokeStyle = `rgba(6,182,212,${0.18 * (1 - md/150)})`;
        ctx.lineWidth = 1;
        ctx.stroke();
      }
    }
    requestAnimationFrame(loop);
  })();

  /* ── 5. SCROLL REVEAL ── */
  const reveals = document.querySelectorAll('.reveal');
  const revObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const delay = parseFloat(e.target.style.transitionDelay || 0) * 1000;
        setTimeout(() => e.target.classList.add('visible'), delay);
        revObs.unobserve(e.target);
      }
    });
  }, { threshold: 0.12 });
  reveals.forEach(el => revObs.observe(el));

  /* ── 6. COUNTER ANIMATION ── */
  const counters = document.querySelectorAll('.stat-num');
  const cntObs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const el = e.target;
      const target = +el.getAttribute('data-target');
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 2000;
      let startTime = null;
      (function step(ts) {
        if (!startTime) startTime = ts;
        const p = Math.min((ts - startTime) / duration, 1);
        const ease = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(ease * target) + suffix;
        if (p < 1) requestAnimationFrame(step);
      })(performance.now());
      cntObs.unobserve(el);
    });
  }, { threshold: 0.5 });
  counters.forEach(el => cntObs.observe(el));

  /* ── 7. TESTIMONIAL SLIDER ── */
  const slides = document.querySelectorAll('.t-slide');
  const dots   = document.querySelectorAll('.t-dot');
  let cur_slide = 0, timer;

  function goTo(idx) {
    slides[cur_slide].classList.remove('active');
    dots[cur_slide].style.background = 'rgba(255,255,255,0.15)';
    dots[cur_slide].style.width = '12px';
    cur_slide = idx;
    slides[cur_slide].classList.add('active');
    dots[cur_slide].style.background = '#2563EB';
    dots[cur_slide].style.width = '32px';
  }

  function next() { goTo((cur_slide + 1) % slides.length); }

  timer = setInterval(next, 5000);
  dots.forEach((d, i) => {
    d.addEventListener('click', () => { clearInterval(timer); goTo(i); timer = setInterval(next, 5000); });
  });

  /* ── 8. NAV HOVER UNDERLINE ── */
  document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('mouseenter', () => link.style.color = 'white');
    link.addEventListener('mouseleave', () => link.style.color = 'rgba(255,255,255,0.7)');
  });

  /* ── 9. RESPONSIVE TWO-COL ── */
  function handleResize() {
    const twocol = document.querySelector('.lg-two-col');
    if (twocol) {
      twocol.style.gridTemplateColumns = window.innerWidth < 1024 ? '1fr' : '1fr 1fr';
    }
  }
  handleResize();
  window.addEventListener('resize', handleResize, { passive: true });

});
</script>