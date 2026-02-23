<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['email'])) {
    header('Location: login.html');
    exit;
}

$email = $_SESSION['email'];

// Fetch user details (replace column names with what you use in DB!)
$stmt = $conn->prepare("SELECT username, email, college, course, grad_year, skills, github, bio FROM users WHERE email=? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die('User not found. Please register.');
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>SkillSync — Dashboard</title>
<style>
:root{
  --bg1:#071028; --bg2:#0f172a; --accent:#60a5fa; --muted:#94a3b8;
}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Poppins,system-ui;background:linear-gradient(180deg,var(--bg1),var(--bg2));color:#e6eef8;min-height:100vh;display:flex}
/* Sidebar */
.sidebar{width:260px;padding:28px;background:linear-gradient(180deg,#04102a,#081a33);border-right:1px solid rgba(255,255,255,0.03);display:flex;flex-direction:column;align-items:flex-start;gap:18px}
.logo{font-weight:700;color:var(--accent);font-size:20px;display:flex;align-items:center;gap:10px}
.logo .mark{background:linear-gradient(90deg,#34d399,#60a5fa);width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 20px rgba(96,165,250,0.14)}
nav{width:100%;margin-top:6px}
.nav-link{display:flex;align-items:center;gap:12px;padding:12px;border-radius:10px;color:var(--muted);cursor:pointer;border:1px solid transparent}
.nav-link.active{background:rgba(96,165,250,0.12);color:#fff;box-shadow:0 6px 20px rgba(59,130,246,0.08)}
.nav-link:hover{color:#fff}
.profile-mini{margin-top:auto;font-size:14px;color:var(--muted)}
/* Main */
.main{flex:1;padding:30px;overflow:auto}
.topbar{display:flex;align-items:center;justify-content:space-between;gap:20px}
.hero{margin-top:22px;background:linear-gradient(90deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));padding:28px;border-radius:14px;display:flex;gap:20px;align-items:center}
.hero .left{flex:1}
.hero h1{color:var(--accent);font-size:28px;margin-bottom:6px}
.hero p{color:var(--muted);max-width:700px}
.hero .visual{width:340px;height:160px;border-radius:12px;background:linear-gradient(135deg,#0b1220,#132130);display:flex;align-items:center;justify-content:center;color:#94a3b8}
/* Grid for content sections */
.grid{display:grid;grid-template-columns:1fr 420px;gap:20px;margin-top:24px}
/* Roadmap layout */
.card{background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));padding:18px;border-radius:12px}
.selector{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
select,input{padding:10px;border-radius:8px;border:none;background:rgba(255,255,255,0.03);color:#fff}
.btn{background:linear-gradient(90deg,#3b82f6,#60a5fa);padding:10px 14px;color:#001;border-radius:10px;border:none;cursor:pointer;font-weight:700}
.flow{margin-top:18px;padding:12px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01));border-radius:12px;height:420px;overflow:auto}
.step{position:relative;padding:14px 18px;margin:12px 0;border-radius:10px;background:rgba(255,255,255,0.03);display:flex;justify-content:space-between;align-items:center;gap:12px}
.step {
  margin: 22px 0;
  background: linear-gradient(180deg,rgba(96,165,250,0.02),rgba(96,165,250,0.08));
  border-radius: 10px;
  padding: 18px 22px;
  box-shadow: 0 2px 18px rgba(96,165,250,0.10);
}
.step h2, .step h3 {
  color: var(--accent);
  margin-bottom: 10px;
}
.dot {
  width: 14px;
  height: 14px;
  border-radius: 8px;
  background: #60a5fa;
  display: inline-block;
  margin-right: 12px;
  vertical-align: middle;
}
.step ul {
  margin-left: 32px;
  color: #e6eef8;
}
.resource-link {
  margin: 4px 0;
  display: inline-block;
  background: linear-gradient(90deg,#3b82f6,#6366f1);
  color: #fff;
  border-radius: 8px;
  padding: 7px 14px;
  text-decoration: none;
}
.resource-link:hover {
  transform: translateY(-2px);
  background: linear-gradient(90deg,#2563eb,#4f46e5);
}
#profile-progress-bar {
  font-weight:600;
  color:#fff;
  letter-spacing:1px;
  text-align:right;
  padding-right:12px;
  box-sizing:border-box;
  line-height:16px;
}
/* ---- Home: modern hero & cards ---- */
.hero-modern {
  display:flex;
  gap:28px;
  align-items:flex-start;
  padding:24px;
  margin-bottom:20px;
}
.hero-left{flex:1; padding:18px 12px}
.eyebrow{color:var(--muted); font-size:13px; margin-bottom:6px}
.hero-title{font-size:34px;color:var(--accent); margin:6px 0 10px; line-height:1.05}
.hero-sub{color:#cfdff7; max-width:680px; margin-bottom:16px}

/* CTA row */
.hero-ctas{display:flex; gap:12px; margin-bottom:16px}
.btn { border: none; cursor:pointer; border-radius:12px; padding:10px 14px; font-weight:700; }
.btn.primary { background: linear-gradient(90deg,#2563eb,#60a5fa); color:#001; }
.btn.ghost { background: rgba(255,255,255,0.03); color:#dbeafe; border:1px solid rgba(255,255,255,0.03); }
.btn.small { padding:8px 10px; border-radius:10px; }

/* hero right glass panel */
.hero-right { width:420px; display:flex; flex-direction:column; gap:14px }
.glass-card { padding:14px; border-radius:12px; background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); box-shadow: 0 8px 28px rgba(2,6,23,0.6); }

/* quick summary */
.summary-top{display:flex;justify-content:space-between;align-items:center}
.kicker{font-weight:700;color:#7dd3fc}
.visual-pill{font-size:28px;padding:8px;background:linear-gradient(90deg,#0b1220,#132130); border-radius:10px}

/* stats */
.stats-row{display:flex;gap:12px;margin-top:12px}
.stat{flex:1;text-align:center}
.stat-num{font-weight:800;color:var(--accent);font-size:20px}
.stat-label{color:var(--muted);font-size:12px}

/* mini progress */
.progress-mini{margin-top:12px}
.progress-track{background:rgba(255,255,255,0.03);height:10px;border-radius:10px;overflow:hidden;margin:8px 0}
.progress-fill{height:100%;background:linear-gradient(90deg,#10b981,#60a5fa);width:0%}
.progress-text{font-size:13px;color:var(--muted)}

/* feature list */
.feature-list{margin-top:10px;display:flex;gap:12px;color:#cfe7ff; list-style:none; padding:0}

/* Home grid */
.home-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;margin-top:18px}
.card{padding:18px;border-radius:12px;background:linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.01));box-shadow:0 8px 28px rgba(2,6,23,0.6)}
.card h4{color:var(--accent);margin-bottom:6px}
.card p{color:var(--muted);font-size:14px}

/* Responsive */
@media(max-width:1100px){
  .hero-modern{flex-direction:column}
  .hero-right{width:100%}
  .home-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:700px){
  .home-grid{grid-template-columns:1fr}
  .hero-title{font-size:24px}
}

/* Roadmap container basics */
#roadmap-output { 
  color: #e2e8f0;
  padding: 20px;
  background: rgba(255,255,255,0.03); 
  border-radius: 12px;
  max-height: 520px;
  overflow-y: auto;
}
/* Better-looking native select + options */
.selector select {
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  background: linear-gradient(90deg,#0b1220,#0f172a);
  color: #9bc2f1ff;           /* visible text color */
  border: 1px solid rgba(255,255,255,0.04);
  padding: 10px 14px;
  border-radius: 8px;
  min-width: 320px;
  outline: none;
}
/* ---------- Profile: polished layout & visuals (paste and replace previous profile CSS) ---------- */

.profile-grid {
  display: grid;
  grid-template-columns: 300px 1fr;
  gap: 28px;
  align-items: start;
  width: 100%;
}

/* Left card */
.profile-left {
  padding: 28px;
  border-radius: 14px;
  background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.02));
  box-shadow: 0 8px 30px rgba(2,6,23,0.6);
  display: flex;
  flex-direction: column;
  align-items: center;
  min-height: 420px;
  justify-content: flex-start;
}

/* Avatar */
.avatar-wrap { text-align:center; margin-bottom: 14px; }
.avatar {
  width: 140px;
  height: 140px;
  border-radius: 20px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:48px;
  background: linear-gradient(135deg,#071428,#0b1726);
  border: 1px solid rgba(255,255,255,0.03);
  box-shadow: 0 12px 36px rgba(2,6,23,0.6);
}

/* Avatar CTA */
#pickAvatarBtn {
  margin-top:12px;
  padding:8px 12px;
  border-radius:10px;
  background:linear-gradient(90deg,#3b82f6,#60a5fa);
  border:none;color:#001;font-weight:700;cursor:pointer;
}

/* Stats row */
.profile-stats {
  display:flex;
  width:100%;
  justify-content:space-between;
  margin-top:20px;
  gap:12px;
}
.stat { text-align:center; flex:1; min-width:64px }
.stat-num { font-weight:800; color:var(--accent); font-size:20px }
.stat-label { color:var(--muted); font-size:12px }

/* badges */
.badges { display:flex; gap:8px; flex-wrap:wrap; margin-top:14px; width:100%; justify-content:flex-start }
.badge {
  background: linear-gradient(90deg,#3b82f6,#6366f1);
  color: #fff;
  padding:6px 12px;
  border-radius:999px;
  font-size:12px;
  box-shadow: 0 8px 20px rgba(59,130,246,0.06);
}

/* Right card */
.profile-right {
  padding: 26px;
  border-radius: 14px;
  background: linear-gradient(180deg, rgba(255,255,255,0.01), rgba(255,255,255,0.02));
  box-shadow: 0 12px 40px rgba(2,6,23,0.5);
}

/* Use a two-column grid for rows — label / input alignment */
.profile-right .row {
  display: grid;
  grid-template-columns: 210px 1fr 210px 1fr; /* label + input, label + input */
  gap: 14px;
  align-items: center;
  margin-bottom: 14px;
}

/* For single-column rows (like Skills / Bio / Achievements) */
.profile-right .row.single {
  grid-template-columns: 210px 1fr;
}

/* field labels */
.profile-right .row label {
  color: #dbeafe;
  font-weight: 700;
  font-size: 15px;
}

/* inputs and textarea */
.profile-right input[type="text"],
.profile-right input[type="email"],
.profile-right input[type="number"],
.profile-right input[type="url"],
.profile-right textarea {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.03);
  padding: 10px 12px;
  border-radius: 10px;
  color: #e6eef8;
  width: 100%;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.01);
}

/* bigger text area */
.profile-right textarea { min-height: 100px; resize: vertical; }

/* small override for the Year input width */
#gradField { width: 120px; }

/* Achievements area */
.achievements-controls { display:flex; gap:10px; align-items:center }
.achievements-controls input { flex:1 }
.achievements-list { display:flex; gap:8px; flex-wrap:wrap; margin-top:10px }
.achievement-item {
  background: rgba(96,165,250,0.06);
  color: #dbeafe;
  padding: 8px 10px;
  border-radius: 10px;
  display:flex; gap:8px; align-items:center;
}

/* Save button style */
.profile-right .btn {
  background: linear-gradient(90deg,#2563eb,#60a5fa);
  border-radius: 12px;
  padding: 12px 18px;
  font-weight:700;
  border:none;
  cursor:pointer;
  color:#001;
}

/* small responsive tweaks */
@media (max-width:1000px) {
  .profile-grid { grid-template-columns: 1fr; }
  .profile-right .row { grid-template-columns: 1fr; }
  .profile-right .row.single { grid-template-columns: 1fr; }
  .profile-stats { gap: 8px; }
  .avatar { width:110px;height:110px;font-size:40px; }
}

/* Attempt to style options (browser support varies) */
.selector select option {
  background: linear-gradient(180deg,#0f172a,#0b1220);
  color: #101618ff;
  padding: 6px 8px;
}

/* Hover / selected appearance for chromium-based browsers */
.selector select::-ms-expand { display: none; }
.selector select:focus { box-shadow: 0 6px 24px rgba(59,130,246,0.08); }

/* If the native dropdown still renders a white panel in the browser,
   this small pseudo-element improves the look of the closed select */
.selector { position: relative; display:inline-block; }
.selector:after {
  content: '▾';
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  color: #030303ff;
  pointer-events: none;
}
/* Tracker styles */
#trackersList .tracker-card {
  padding:12px;border-radius:10px;background:rgba(255,255,255,0.02);display:flex;justify-content:space-between;align-items:center;
}
.tracker-stage { padding:10px;border-radius:10px;margin-bottom:8px;background:rgba(255,255,255,0.02);display:flex;gap:12px;align-items:flex-start }
.tracker-stage h4 { margin:0;color:var(--accent) }
.stage-steps { margin-left:6px; display:flex;flex-direction:column; gap:6px; }
.stage-step { display:flex; gap:10px; align-items:center; background:rgba(255,255,255,0.01); padding:8px;border-radius:8px }
.unlock-badge { display:inline-block;padding:8px 10px;border-radius:999px;background:linear-gradient(90deg,#3b82f6,#6366f1);color:#fff;font-weight:700;margin-top:8px }

/* Header */
.roadmap-header h2 { color:#60a5fa; margin:0 0 6px; }
.roadmap-header .summary { color:#bcd2f7; margin-bottom:14px; }

/* Stages layout */
.stages-wrap { display:flex; flex-direction:column; gap:14px; }
.stage-card { display:flex; gap:16px; align-items:flex-start; padding:14px; border-radius:12px; background:linear-gradient(180deg, rgba(96,165,250,0.02), rgba(96,165,250,0.04)); box-shadow: 0 4px 20px rgba(0,0,0,0.35); border:1px solid rgba(96,165,250,0.05); }

/* left column timeline */
.stage-left { width:180px; display:flex; gap:12px; align-items:center; }
.stage-left .dot { width:14px; height:14px; border-radius:8px; background:#60a5fa; flex:0 0 14px; box-shadow:0 0 8px rgba(96,165,250,0.15); }
.stage-left .stage-name { font-weight:700; color:#dbeafe; line-height:1.1; }
.stage-left .duration { font-size:0.85rem; color:#93c5fd; margin-top:6px; }

/* right column */
.stage-right { flex:1; color:#cfe7ff; }
.stage-right .goal { color:#e6f2ff; margin-bottom:8px; }
.section h4 { margin:8px 0 6px; color:#bde0ff; font-size:0.95rem; }
.section ul { margin:0 0 8px 18px; color:#dbeafe; }
.section .project { margin-bottom:8px; color:#e7f5ff; }

/* collapse */
.collapse-btn { background:transparent; border:1px solid rgba(96,165,250,0.12); color:#bfe0ff; padding:6px 10px; border-radius:8px; cursor:pointer; margin-top:8px; }
.stage-card:not(.expanded) .section, .stage-card:not(.expanded) .projects { max-height:70px; overflow:hidden; transition:max-height .3s ease; }
.stage-card.expanded .section, .stage-card.expanded .projects { max-height:2000px; }

/* career tips */
.career-tips { margin-top:18px; padding:12px; border-radius:10px; background: rgba(255,255,255,0.02); border:1px solid rgba(255,255,255,0.02); }
.career-wrapper select {
  font-weight:600;
  background: linear-gradient(90deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.02);
}

#customCareerInput::placeholder {
  color: rgba(255,255,255,0.35);
}

#addCareerBtn {
  background: linear-gradient(90deg,#3b82f6,#60a5fa);
  border-radius:10px;
  color:#001;
  font-weight:700;
  border:none;
  cursor:pointer;
}

#addCareerBtn:hover {
  transform: translateY(-2px);
  box-shadow:0 8px 20px rgba(59,130,246,0.08);
}

.step .left{display:flex;gap:14px;align-items:center}
.step .dot{width:12px;height:12px;border-radius:50%;background:#60a5fa;box-shadow:0 6px 16px rgba(96,165,250,0.14)}
.step a{color:#7dd3fc;text-decoration:none}
.resource-link{display:block;padding:10px;margin:8px 0;background:linear-gradient(90deg,#3b82f6,#6366f1);color:#fff;border-radius:8px;text-decoration:none;transition:0.3s}
.resource-link:hover{transform:translateY(-3px);background:linear-gradient(90deg,#2563eb,#4f46e5)}
.hint{font-size:13px;color:var(--muted);margin-top:8px}
/* History list */
.history-list{display:flex;flex-direction:column;gap:10px}
.history-item{padding:12px;border-radius:8px;background:rgba(255,255,255,0.02);display:flex;justify-content:space-between;align-items:center}
.history-item .meta{color:var(--muted);font-size:13px}
/* Profile box */
.profile-card{padding:18px;border-radius:12px;background:linear-gradient(180deg,rgba(255,255,255,0.02),rgba(255,255,255,0.01))}
.contact-form input,.contact-form textarea{width:100%;padding:12px;margin-bottom:10px;border-radius:8px;border:none;background:rgba(255,255,255,0.03);color:#fff}
.contact-form button{width:100%;padding:12px;border-radius:8px;border:none;background:#10b981;color:#fff;font-weight:700}
footer{color:var(--muted);text-align:center;margin-top:30px}
@media(max-width:1000px){.grid{grid-template-columns:1fr}.sidebar{display:none}}
</style>
</head>
<body>
<div class="sidebar">
  <div class="logo"><div class="mark">SS</div>SkillSync</div>
  <nav>
    <div class="nav-link active" data-target="home" onclick="nav(this)">🏠 Home</div>
    <div class="nav-link" data-target="roadmap" onclick="nav(this)">🗺 Roadmap</div>
    <div class="nav-link" data-target="tracker" onclick="nav(this)">📋 Tracker</div>
    <div class="nav-link" data-target="history" onclick="nav(this)">📜 History</div>
    <div class="nav-link" data-target="profile" onclick="nav(this)">👤 Profile</div>
    <div class="nav-link" data-target="contact" onclick="nav(this)">✉️ Contact</div>
    <div style="height:20px"></div>
    <div style="cursor:pointer;color:#ef4444;padding:10px;border-radius:8px" onclick="location.href='logout.php'">Logout</div>
  </nav>
  <div class="profile-mini">Signed in as <br><strong><?php echo $user['username']; ?></strong></div>
</div>

<div class="main">
  <div class="topbar">
    <div style="display:flex;gap:12px;align-items:center">
      <div>
        <div style="font-size:13px;color:var(--muted)">Welcome back</div>
        <div style="font-weight:700;font-size:18px"><?php echo $user['username']; ?></div>
      </div>
    </div>
    <div style="color:var(--muted)">AI Roadmap Generator • Pro</div>
  </div>

  <!-- HOME (REPLACE the old #home block with this) -->
<div id="home" class="section active">
  <div class="hero hero-modern">
    <div class="hero-left">
      <div class="eyebrow">Welcome back</div>
      <h1 class="hero-title">Build your career — one roadmap at a time</h1>
      <p class="hero-sub">
        Pick a path, generate a learning blueprint using AI, and track progress with interactive milestones.
      </p>

      <div class="hero-ctas">
        <button class="btn primary" onclick="goTo('roadmap')">Generate a roadmap</button>
        <button class="btn ghost" onclick="goTo('profile')">Customize profile</button>
      </div>

      <ul class="feature-list">
        <li>⚡ Instant AI-generated plans</li>
        <li>📚 Stage-wise learning + mini-projects</li>
        <li>💾 Save & revisit roadmaps</li>
      </ul>
    </div>

    <div class="hero-right">
      <div class="glass-card quick-summary">
        <div class="summary-top">
          <div>
            <div class="kicker">AI • Data • Web • Cloud</div>
            <div class="muted">Interactive learning paths & suggested resources</div>
          </div>
          <div class="visual-pill">🚀</div>
        </div>

        <div class="stats-row">
          <div class="stat">
            <div class="stat-num" data-target="12" id="stat-roadmaps">0</div>
            <div class="stat-label">Roadmaps</div>
          </div>
          <div class="stat">
            <div class="stat-num" data-target="8" id="stat-projects">0</div>
            <div class="stat-label">Projects</div>
          </div>
          <div class="stat">
            <div class="stat-num" data-target="5" id="stat-badges">0</div>
            <div class="stat-label">Badges</div>
          </div>
        </div>

        <div class="progress-mini">
          <div class="progress-label">Profile completeness</div>
          <div class="progress-track"><div id="mini-progress-bar" class="progress-fill" style="width:0%"></div></div>
          <div class="progress-text" id="mini-progress-text">Complete your profile for tailored suggestions</div>
        </div>
      </div>

      <div class="glass-card promo-card">
        <h3>Pro tip</h3>
        <p>Start with fundamentals for 4–6 weeks, then build a mini-project every stage to lock skills.</p>
        <div style="margin-top:12px"><button class="btn small" onclick="goTo('roadmap')">Try AI Roadmap</button></div>
      </div>
    </div>
  </div>

  <!-- quick actions + cards -->
  <div class="grid home-grid">
    <div class="card">
      <h4>Quick start</h4>
      <p>Choose a career path in the Roadmap section to generate a step-by-step plan.</p>
      <div style="margin-top:12px"><button class="btn primary" onclick="goTo('roadmap')">Generate a roadmap</button></div>
    </div>

    <div class="card">
      <h4>Your Profile</h4>
      <p><strong><?php echo htmlspecialchars($user['username']); ?></strong><br><span class="muted">Member since signup</span></p>
      <div style="margin-top:12px"><button class="btn" onclick="goTo('profile')">View profile</button></div>
    </div>

    <div class="card">
      <h4>Roadmap History</h4>
      <p>Access previously generated roadmaps and restore or delete them from your history.</p>
      <div style="margin-top:12px"><button class="btn" onclick="goTo('history')">View history</button></div>
    </div>

    <div class="card">
      <h4>Support & Feedback</h4>
      <p>Found an issue or want a feature? Send feedback via the Contact page.</p>
      <div style="margin-top:12px"><button class="btn ghost" onclick="goTo('contact')">Contact us</button></div>
    </div>
  </div>
</div>

  <!-- Roadmap -->
  <div id="roadmap" class="section" style="display:none">
    <h2 style="color:var(--accent)">AI Roadmap Generator</h2>
    <div class="card">
      <div class="selector">
        <div class="career-wrapper" style="display:flex;gap:12px;align-items:flex-start;flex-wrap:wrap">
         <select id="careerSelect" style="min-width:320px;padding:10px;border-radius:10px;border:none;background:rgba(0,0,0,0.35);color:#fff">
        <!-- options will be auto-added by JS -->
         </select>
      <div style="display:flex;gap:8px;align-items:center;">
    <input id="customCareerInput" placeholder="Add custom path (e.g., Blockchain Dev)" style="padding:8px;border-radius:10px;border:none;background:rgba(255,255,255,0.03);color:#fff;min-width:220px">
    <button id="addCareerBtn" class="btn" style="padding:9px 12px">Add</button>
     </div>
    </div>
      <button class="btn" onclick="generateAIRoadmap()">Generate with AI</button>
      </div>
      <div id="roadmap-output" class="flow"></div>
      <div class="hint">Click a technology to open the branch tree with resources.</div>
    </div>
  </div>
<!-- Tracker section -->
<div id="tracker" class="section" style="display:none">
  <h2 style="color:var(--accent)">Learning Tracker</h2>
  <div class="card">
    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
      <button class="btn primary" onclick="showImportModal()">Import from History</button>
      <input id="trackerTitle" placeholder="Tracker title (e.g., Backend Roadmap)" style="padding:10px;border-radius:10px;border:none;background:rgba(255,255,255,0.03);color:#fff;flex:1" />
      <button class="btn" onclick="saveCurrentRoadmapAsTracker()">Save tracker</button>
    </div>

    <div style="margin-top:16px;display:flex;gap:18px">
      <div style="flex:1;min-width:320px">
        <h3>Your Trackers</h3>
        <div id="trackersList" style="display:flex;flex-direction:column;gap:12px;margin-top:10px"></div>
      </div>

      <div style="flex:2">
        <h3 id="trackerViewerTitle">Select a tracker to view</h3>
        <div id="trackerViewer" style="margin-top:12px"></div>

        <div style="margin-top:12px">
          <div style="height:18px;background:rgba(255,255,255,0.03);border-radius:8px;overflow:hidden">
            <div id="trackerCompletionBar" style="height:100%;width:0%;background:linear-gradient(90deg,#10b981,#60a5fa)"></div>
          </div>
          <div id="trackerCompletionText" style="margin-top:6px;color:var(--muted)">Completion: 0%</div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- Import modal (hidden) -->
<div id="importModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);align-items:center;justify-content:center;z-index:9999">
  <div style="width:900px;max-width:95%;background:linear-gradient(180deg,#071028,#0f172a);border-radius:12px;padding:16px">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h3 style="margin:0;color:var(--accent)">Import from History</h3>
      <button onclick="closeImportModal()" class="btn">Close</button>
    </div>
    <div id="historyImportList" style="margin-top:12px;max-height:420px;overflow:auto"></div>
  </div>
</div>

  <!-- History -->
  <div id="history" class="section" style="display:none">
    <h2 style="color:var(--accent)">History</h2>
    <div class="card">
      <div id="historyContainer" class="history-list">
        <div style="color:var(--muted)">Loading your history...</div>
      </div>
    </div>
  </div>

  <!-- Profile -->
  <!-- PROFILE (REPLACE OLD) -->
<div id="profile" class="section" style="display:none">
  <h2 style="color:var(--accent)">Profile</h2>

  <div class="card profile-card profile-grid">
    <!-- LEFT: Avatar / summary -->
    <div class="profile-left">
      <div class="avatar-wrap">
        <div id="avatarDisplay" class="avatar">🚀</div>
        <button id="pickAvatarBtn" class="btn" style="margin-top:10px;padding:8px 12px">Change Avatar</button>
      </div>

      <div class="profile-stats">
        <div class="stat">
          <div class="stat-num" id="stat-roadmaps">0</div>
          <div class="stat-label">Roadmaps</div>
        </div>
        <div class="stat">
          <div class="stat-num" id="stat-projects">0</div>
          <div class="stat-label">Projects</div>
        </div>
        <div class="stat">
          <div class="stat-num" id="stat-badges">0</div>
          <div class="stat-label">Badges</div>
        </div>
      </div>

      <div style="margin-top:16px">
        <h4 style="margin-bottom:8px;color:#bfe0ff">Badges</h4>
        <div id="badges" class="badges">
          <!-- badges injected here -->
        </div>
      </div>
    </div>

    <!-- RIGHT: Editable profile + showcase -->
    <div class="profile-right">
      <form id="profileForm" onsubmit="event.preventDefault(); saveProfile();">
        <div class="row single">
          <label>Name</label>
          <input id="nameField" name="username" type="text" value="<?php echo htmlspecialchars($user['username']); ?>" />
          <label>Email</label>
          <input id="emailField" name="email" type="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled />
        </div>

        <div class="row single">
          <label>College</label>
          <input id="collegeField" name="college" type="text" value="<?php echo htmlspecialchars($user['college']); ?>" />
          <label>Course/Branch</label>
          <input id="courseField" name="course" type="text" value="<?php echo htmlspecialchars($user['course']); ?>" />
        </div>

        <div class="row single">
          <label>Year of Graduation</label>
          <input id="gradField" name="grad_year" type="number" value="<?php echo htmlspecialchars($user['grad_year']); ?>" />
          <label>Github</label>
          <input id="githubField" name="github" type="url" value="<?php echo htmlspecialchars($user['github']); ?>" />
        </div>

        <div class="row single">
          <label>Skills (comma separated)</label>
          <input id="skillsField" name="skills" type="text" value="<?php echo htmlspecialchars($user['skills']); ?>" placeholder="e.g., HTML,CSS,JS" />
        </div>

        <div class="row single">
          <label>Bio</label>
          <textarea id="bioField" name="bio" rows="3"><?php echo htmlspecialchars($user['bio']); ?></textarea>
        </div>

        <!-- Achievements / Showcase -->
        <div class="row showcase">
          <label>Achievements</label>

          <div class="achievements-controls">
            <input id="achievementInput" placeholder="Add an achievement (e.g., 'Won Hackathon 2024')" />
            <button type="button" id="addAchievementBtn" class="btn" style="padding:8px 10px">Add</button>
          </div>

          <div id="achievementsList" class="achievements-list">
            <!-- achievements rendered here -->
          </div>
        </div>

        <div style="margin-top:12px;display:flex;gap:12px;align-items:center">
          <button class="btn" type="button" onclick="saveProfile()">Save profile</button>
          <div id="profile-save-msg" style="color:var(--muted)"></div>
        </div>
      </form>
    </div>
  </div>
</div>

  <!-- Contact -->
  <div id="contact" class="section" style="display:none">
    <h2 style="color:var(--accent)">Contact Us</h2>
    <div class="card contact-form">
      <form id="contactForm" onsubmit="sendContact(event)">
        <input id="contactName" placeholder="Your name" required />
        <input id="contactEmail" type="email" placeholder="Email" required />
        <textarea id="contactMessage" rows="5" placeholder="Message" required></textarea>
        <button type="submit">Send message</button>
      </form>
    </div>
  </div>

  <footer>© 2025 SkillSync</footer>
</div>

<script>
// Suggested career categories + items
const SUGGESTED_CAREERS = {
  "Frontend & Web": ["Frontend Developer","UI Engineer","Web Performance Engineer","Accessibility Engineer","Mobile Web Developer"],
  "Backend & Systems": ["Backend Developer","API Engineer","Platform Engineer","Site Reliability Engineer (SRE)","Database Engineer"],
  "Fullstack / Product": ["Full Stack Developer","Product Engineer","Technical Lead"],
  "Data & AI": ["AI Engineer","Machine Learning Engineer","Data Scientist","MLOps Engineer","Data Engineer"],
  "Cloud & DevOps": ["Cloud Architect","DevOps Engineer","Infrastructure Engineer","Platform SRE"],
  "Mobile": ["Android Developer","iOS Developer","Cross-platform Mobile Dev (Flutter/React Native)"],
  "Security / Privacy": ["Security Engineer","Application Security Engineer","Penetration Tester","Cloud Security Engineer"],
  "Research & Specialized": ["AI Researcher","Computer Vision Engineer","NLP Engineer","Robotics Engineer","Blockchain Developer"],
  "Tools & QA": ["Test Automation Engineer","Developer Tools Engineer","Build & Release Engineer","Performance Testing Engineer"]
};

// Local storage key
const LS_CAREERS_KEY = 'skillSync_custom_careers_v1';

// Populate all categories + custom ones
function populateCareerSelect(){
  const select = document.getElementById('careerSelect');
  if(!select) return;

  let custom = JSON.parse(localStorage.getItem(LS_CAREERS_KEY) || '[]');
  select.innerHTML = '';

  const placeholder = document.createElement('option');
  placeholder.value = '';
  placeholder.textContent = '-- Choose Your Career Path --';
  select.appendChild(placeholder);

  // Popular first
  const popular = ["Frontend Developer","Backend Developer","Full Stack Developer","AI Engineer","Cloud Architect"];
  const ogPopular = document.createElement('optgroup');
  ogPopular.label = 'Popular';
  popular.forEach(c=>{
    let o = document.createElement('option'); o.value=c; o.textContent=c;
    ogPopular.appendChild(o);
  });
  select.appendChild(ogPopular);

  // Other categories
  Object.keys(SUGGESTED_CAREERS).forEach(cat=>{
    let og = document.createElement('optgroup');
    og.label = cat;
    SUGGESTED_CAREERS[cat].forEach(item=>{
      let o = document.createElement('option'); o.value=item; o.textContent=item;
      og.appendChild(o);
    });
    select.appendChild(og);
  });

  // Custom
  if(custom.length){
    let ogCustom = document.createElement('optgroup');
    ogCustom.label = 'Custom';
    custom.forEach(item=>{
      let o = document.createElement('option'); o.value=item; o.textContent=item;
      ogCustom.appendChild(o);
    });
    select.appendChild(ogCustom);
  }

  // Add "Other"
  let other = document.createElement('option');
  other.value = '__other__';
  other.textContent = 'Other: Add custom career path...';
  select.appendChild(other);
}

function addCustomCareer(name){
  if(!name.trim()) return;
  let custom = JSON.parse(localStorage.getItem(LS_CAREERS_KEY) || '[]');
  if(!custom.includes(name)){
    custom.unshift(name);
    localStorage.setItem(LS_CAREERS_KEY, JSON.stringify(custom.slice(0,40)));
  }
  populateCareerSelect();
  document.getElementById('careerSelect').value = name;
}

document.addEventListener('DOMContentLoaded', ()=>{
  populateCareerSelect();

  document.getElementById('addCareerBtn').onclick = ()=>{
    let name = document.getElementById('customCareerInput').value.trim();
    if(name.length) addCustomCareer(name);
    document.getElementById('customCareerInput').value = '';
  };

  document.getElementById('careerSelect').onchange = ()=>{
    if(document.getElementById('careerSelect').value === '__other__'){
      document.getElementById('customCareerInput').focus();
    }
  };
});

  // Small helpers for Home: animated counters and mini progress update
function animateCounters() {
  document.querySelectorAll('.stat-num').forEach(el => {
    const target = parseInt(el.getAttribute('data-target') || el.textContent || '0', 10);
    let cur = 0;
    const step = Math.max(1, Math.floor(target / 30));
    const id = setInterval(() => {
      cur += step;
      if(cur >= target) { el.textContent = target; clearInterval(id); }
      else el.textContent = cur;
    }, 20);
  });
}

function updateMiniProgressBar() {
  const bar = document.getElementById('mini-progress-bar');
  const text = document.getElementById('mini-progress-text');
  // Try to compute from profile-progress-bar if exists
  const mainBar = document.getElementById('profile-progress-bar');
  let percent = 0;
  if(mainBar) {
    percent = parseInt(mainBar.style.width || mainBar.textContent || '0'.replace('%','')) || 0;
  } else {
    percent = 20; // fallback
  }
  const fill = Math.min(100, percent);
  if(bar) bar.style.width = fill + '%';
  if(text) text.textContent = fill >= 80 ? 'Great! Profile looks complete.' : 'Complete your profile for tailored suggestions';
}

// call when homepage shows
function refreshHomeWidgets() {
  animateCounters();
  updateMiniProgressBar();
}

// Run on load and when switching to Home
document.addEventListener('DOMContentLoaded', () => {
  // initial run
  refreshHomeWidgets();
});

// ensure called when user navigates back to Home via your nav
function goTo(sectionId) {
  // existing goTo function may already exist — prefer using that
  if(typeof window.goTo === 'function') {
    window.goTo(sectionId);
  } else {
    document.querySelectorAll('.section').forEach(s => s.style.display = 'none');
    document.getElementById(sectionId).style.display = 'block';
    window.scrollTo({top:0, behavior:'smooth'});
  }
  // if home selected, refresh widgets
  if(sectionId === 'home' || (!sectionId && document.getElementById('home').style.display !== 'none')) {
    setTimeout(refreshHomeWidgets, 250);
  }
}

function nav(el){
  document.querySelectorAll('.nav-link').forEach(n=>n.classList.remove('active'));
  el.classList.add('active');
  const t = el.getAttribute('data-target');
  document.querySelectorAll('.section').forEach(s=>s.style.display='none');
  document.getElementById(t).style.display='block';
  window.scrollTo({top:0,behavior:'smooth'});
}
function goTo(id){
  document.querySelectorAll('.nav-link').forEach(n=>n.classList.remove('active'));
  document.querySelector(`.nav-link[data-target="${id}"]`).classList.add('active');
  document.querySelectorAll('.section').forEach(s=>s.style.display='none');
  document.getElementById(id).style.display='block';
}

function escapeHtml(unsafe){
  if(!unsafe && unsafe!==0) return '';
  return String(unsafe)
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'","&#039;");
}

// Helper: escape HTML for errors
function escapeHtml(s){ return String(s).replace(/[&<>"]/g, c=> ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c])); }

// ✅ Main: generate and render using JSON roadmap
// -----------------------------
// Robust roadmap generation + rendering
// Paste this whole block into your main <script> and remove older broken versions.
// -----------------------------

// small-safe escapeHtml (use your existing if present)
function escapeHtml(str){
  if(str === null || str === undefined) return '';
  return String(str)
    .replaceAll('&','&amp;')
    .replaceAll('<','&lt;')
    .replaceAll('>','&gt;')
    .replaceAll('"','&quot;')
    .replaceAll("'",'&#039;');
}

// Helper: remove triple backticks / code fences and trim
function stripCodeFences(s){
  if(!s || typeof s !== 'string') return s;
  s = s.replace(/^\s*```(?:json)?\s*/i, '');
  s = s.replace(/\s*```\s*$/i, '');
  return s.trim();
}

// Helper: extract first balanced JSON object from text (returns string or null)
function extractFirstJSONObject(s){
  if(!s || typeof s !== 'string') return null;
  const start = s.indexOf('{');
  if(start === -1) return null;
  let depth = 0;
  let inString = false;
  let escapeNext = false;
  for(let i = start; i < s.length; i++){
    const ch = s[i];
    if(escapeNext){
      escapeNext = false;
      continue;
    }
    if(ch === '\\') { escapeNext = true; continue; }
    if(ch === '"' ) { inString = !inString; continue; }
    if(inString) continue;
    if(ch === '{') depth++;
    else if(ch === '}') depth--;
    if(depth === 0){
      return s.slice(start, i + 1);
    }
  }
  return null;
}

// Main: generate and render using JSON roadmap
async function generateAIRoadmap(){
  const career = document.getElementById('careerSelect')?.value?.trim();
  const outputDiv = document.getElementById('roadmap-output');
  if(!outputDiv){
    console.error('Missing #roadmap-output element');
    return;
  }
  if(!career){
    alert('Please choose a career path.');
    return;
  }

  outputDiv.innerHTML = `<div class="loading">⏳ Generating roadmap for <b>${escapeHtml(career)}</b> — please wait...</div>`;

  // Build prompt (you can move to backend instead if you prefer)
  const prompt = `
Generate a structured, clean, and beginner-friendly learning roadmap for the career: "${career}".
Return ONLY valid JSON using the schema: 
{ "title", "summary", "stages":[{ "name","duration","goal","core_skills","tools","projects":[{title,desc,level}], "resources"}], "career_tips", "suggestions" }.
IMPORTANT: no markdown, no surrounding text. Ensure the response is valid JSON.
  `.trim();

  // Hold parsed JSON here so we can optionally save it
  let parsedJson = null;

  try {
    const resp = await fetch('generate_roadmap_gemini.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ prompt })
    });

    const text = await resp.text();

    // Try parsing through wrapper or raw content
    try {
      // 1) If backend returned a JSON object wrapper like { success: true, result: "..." }
      const wrapper = JSON.parse(text);
      if(wrapper && typeof wrapper === 'object' && wrapper.result){
        const cleaned = stripCodeFences(wrapper.result);
        const objText = extractFirstJSONObject(cleaned) || cleaned;
        parsedJson = JSON.parse(objText);
      } else if(wrapper && (wrapper.title || wrapper.stages)){
        // Looks like already the roadmap JSON
        parsedJson = wrapper;
      } else {
        // fallback: try to find JSON inside the raw text
        const cleaned = stripCodeFences(text);
        const objText = extractFirstJSONObject(cleaned) || cleaned;
        parsedJson = JSON.parse(objText);
      }
    } catch (parseErr) {
      // second attempt: strip fences and pick first {...}
      try {
        const cleaned = stripCodeFences(text);
        const objText = extractFirstJSONObject(cleaned) || cleaned;
        parsedJson = JSON.parse(objText);
      } catch(finalErr){
        // show raw if parsing fails
        outputDiv.innerHTML = `<p class="error">Error parsing JSON from AI. Raw response shown below:<pre>${escapeHtml(text)}</pre></p>`;
        console.error('Parsing failed:', parseErr, finalErr);
        return;
      }
    }

    // If we have valid JSON, render it
    if(parsedJson && (parsedJson.stages || parsedJson.title)){
      renderRoadmapFromJSON(parsedJson, outputDiv);
    } else {
      outputDiv.innerHTML = `<p class="error">AI returned no valid roadmap JSON. Raw: <pre>${escapeHtml(text)}</pre></p>`;
      console.warn('Parsed but missing expected keys:', parsedJson);
      return;
    }

    // Save generated roadmap to history (only after successful parse and render)
    try {
      await fetch('save_history.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'save',
          career: career,
          roadmap: parsedJson
        })
      }).then(r=>r.json()).then(res=>{
        if(res && res.success){
          // refresh history UI if implemented
          if(typeof loadHistory === 'function') loadHistory();
        } else {
          // optional: console.warn('Save failed', res);
        }
      });
    } catch(saveErr){
      console.warn('Failed to save history:', saveErr);
    }

  } catch(networkErr){
    outputDiv.innerHTML = `<p class="error">Network error: ${escapeHtml(networkErr.message || String(networkErr))}</p>`;
    console.error('Network error while generating:', networkErr);
  }
}

// Render JSON into styled cards and make toggles functional
function renderRoadmapFromJSON(json, container){
  container.innerHTML = ''; // clear

  // Header
  const header = document.createElement('div');
  header.className = 'roadmap-header';
  header.innerHTML = `<h2>${escapeHtml(json.title || 'Roadmap')}</h2><p class="summary">${escapeHtml(json.summary || '')}</p>`;
  container.appendChild(header);

  // Stages container
  const stagesWrap = document.createElement('div');
  stagesWrap.className = 'stages-wrap';

  (Array.isArray(json.stages) ? json.stages : []).forEach((stage, idx) => {
    const card = document.createElement('div');
    card.className = 'stage-card';
    card.setAttribute('data-idx', idx);

    // Left column: dot + name
    const left = document.createElement('div');
    left.className = 'stage-left';
    left.innerHTML = `<div class="dot"></div>
                      <div class="stage-name">
                        <strong>${escapeHtml(stage.name || '')}</strong>
                        <div class="duration">${escapeHtml(stage.duration || '')}</div>
                      </div>`;

    // Right column: content
    const right = document.createElement('div');
    right.className = 'stage-right';

    if(stage.goal){
      right.appendChild(createSectionNode('Goal', document.createTextNode(stage.goal)));
    }

    // Core skills
    if(Array.isArray(stage.core_skills) && stage.core_skills.length){
      const ul = document.createElement('ul');
      ul.className = 'skills';
      stage.core_skills.forEach(s => {
        const li = document.createElement('li');
        li.textContent = s;
        ul.appendChild(li);
      });
      right.appendChild(createSectionNode('Core Skills', ul));
    }

    // Tools
    if(Array.isArray(stage.tools) && stage.tools.length){
      const ul = document.createElement('ul');
      ul.className = 'tools';
      stage.tools.forEach(t => {
        const li = document.createElement('li');
        li.textContent = t;
        ul.appendChild(li);
      });
      right.appendChild(createSectionNode('Tools', ul));
    }

    // Projects
    if(Array.isArray(stage.projects) && stage.projects.length){
      const projectsDiv = document.createElement('div');
      projectsDiv.className = 'projects';
      stage.projects.forEach(p => {
        const proj = document.createElement('div');
        proj.className = 'project';
        proj.innerHTML = `<b>${escapeHtml(p.title || 'Project')}</b>
                          <p>${escapeHtml(p.desc || '')}</p>
                          ${p.level ? `<small style="color:var(--muted)">Level: ${escapeHtml(p.level)}</small>` : ''}`;
        projectsDiv.appendChild(proj);
      });
      right.appendChild(createSectionNode('Mini Projects', projectsDiv));
    }

    // Resources
    if(Array.isArray(stage.resources) && stage.resources.length){
      const ul = document.createElement('ul');
      ul.className = 'resources';
      stage.resources.forEach(r => {
        const li = document.createElement('li');
        // allow simple text or "Name - url" strings
        li.innerHTML = escapeHtml(String(r));
        ul.appendChild(li);
      });
      right.appendChild(createSectionNode('Resources', ul));
    }

    // Collapse toggle — works per card
    const toggle = document.createElement('button');
    toggle.className = 'collapse-btn';
    toggle.textContent = 'Expand';
    toggle.addEventListener('click', () => {
      const expanded = card.classList.toggle('expanded');
      toggle.textContent = expanded ? 'Collapse' : 'Expand';
    });
    right.appendChild(toggle);

    card.appendChild(left);
    card.appendChild(right);
    stagesWrap.appendChild(card);
  });

  container.appendChild(stagesWrap);

  // Career tips
  if(Array.isArray(json.career_tips) && json.career_tips.length){
    const tips = document.createElement('div');
    tips.className = 'career-tips';
    tips.innerHTML = `<h3>Career Tips</h3><ul>${json.career_tips.slice(0,8).map(t=>`<li>${escapeHtml(t)}</li>`).join('')}</ul>`;
    container.appendChild(tips);
  }

  // Suggestions
  if(Array.isArray(json.suggestions) && json.suggestions.length){
    const sug = document.createElement('div');
    sug.className = 'career-tips';
    sug.innerHTML = `<h3>Suggestions / Improvements</h3><ul>${json.suggestions.map(s=>`<li>${escapeHtml(s)}</li>`).join('')}</ul>`;
    container.appendChild(sug);
  }

  // Ensure any CSS .expanded rules control the collapse/expand behavior visually.
}

// Helper: create section wrapper node (title + contentNode)
function createSectionNode(title, contentNode){
  const wrapper = document.createElement('div');
  wrapper.className = 'section';
  const heading = document.createElement('h4');
  heading.textContent = title;
  wrapper.appendChild(heading);
  wrapper.appendChild(contentNode);
  return wrapper;
}



// load history via AJAX
// === Replace your old loadHistory() with this ===
function loadHistory(){
  fetch('fetch_history.php')
    .then(r => r.json())
    .then(data => {
      const container = document.getElementById('historyContainer');
      container.innerHTML = '';

      if (!Array.isArray(data) || data.length === 0) {
        container.innerHTML = '<div style="color:var(--muted)">No history yet.</div>';
        return;
      }

      data.forEach(item => {
        // Safely parse roadmap_json if it's a string
        let roadmapData = null;
        try {
          roadmapData = typeof item.roadmap_json === 'string'
            ? JSON.parse(item.roadmap_json)
            : item.roadmap_json;
        } catch (e) {
          roadmapData = null;
        }

        // Build history item DOM (no innerHTML injection)
        const wrapper = document.createElement('div');
        wrapper.className = 'history-item';
        wrapper.style.display = 'flex';
        wrapper.style.justifyContent = 'space-between';
        wrapper.style.alignItems = 'center';

        // Left column: title + date
        const left = document.createElement('div');
        left.innerHTML = `
          <div style="font-weight:700">${escapeHtml(item.career_path || 'Unknown Path')}</div>
          <div class="meta">${item.created_at ? new Date(item.created_at).toLocaleString() : ''}</div>
        `;

        // Right column: buttons
        const right = document.createElement('div');
        right.style.display = 'flex';
        right.style.gap = '8px';

        const openBtn = document.createElement('button');
        openBtn.className = 'btn';
        openBtn.style.padding = '8px 10px';
        openBtn.textContent = 'Open';
        openBtn.addEventListener('click', () => {
          if (!roadmapData) {
            alert('Saved roadmap is not valid JSON.');
            return;
          }
          // Render the saved roadmap and navigate to roadmap tab
          renderRoadmapFromJSON(roadmapData, document.getElementById('roadmap-output'));
          goTo('roadmap');
        });

        const deleteBtn = document.createElement('button');
        deleteBtn.className = 'btn';
        deleteBtn.style.background = '#ef4444';
        deleteBtn.style.color = '#fff';
        deleteBtn.style.padding = '8px 10px';
        deleteBtn.textContent = 'Delete';
        deleteBtn.addEventListener('click', () => deleteHistory(item.id));

        right.appendChild(openBtn);
        right.appendChild(deleteBtn);

        wrapper.appendChild(left);
        wrapper.appendChild(right);

        container.appendChild(wrapper);
      });
    })
    .catch(err => {
      console.error('Fetch error:', err);
      const container = document.getElementById('historyContainer');
      container.innerHTML = '<div style="color:var(--muted)">Could not load history.</div>';
    });
}

// === Replace your old deleteHistory() with this ===
function deleteHistory(id){
  if(!confirm('Delete this record?')) return;

  fetch('save_history.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({action:'delete', id:id})
  })
  .then(r => r.json())
  .then(resp => {
    if(resp && resp.success){
      loadHistory();
    } else {
      alert('Delete failed');
    }
  })
  .catch(err => {
    console.error('Delete error', err);
    alert('Delete failed (network error)');
  });
}
// --------------- Tracker UI & AJAX ---------------
let TRACKERS = []; // cached trackers
let CURRENT_TRACKER = null;

async function loadTrackers(){
  const res = await fetch('fetch_trackers.php');
  TRACKERS = await res.json();
  const list = document.getElementById('trackersList');
  list.innerHTML = '';
  if(!TRACKERS.length){ list.innerHTML = '<div style="color:var(--muted)">No trackers yet. Import a roadmap to start.</div>'; return; }
  TRACKERS.forEach(t=>{
    const div = document.createElement('div');
    div.className = 'tracker-card';
    div.innerHTML = `<div><strong>${escapeHtml(t.title)}</strong><div style="font-size:12px;color:var(--muted)">${t.created_at}</div></div>
      <div style="display:flex;gap:8px">
        <button class="btn small" onclick='openTrackerViewer(${t.id})'>Open</button>
        <button class="btn small" style="background:#ef4444;color:#fff" onclick='deleteTracker(${t.id})'>Delete</button>
      </div>`;
    list.appendChild(div);
  });
}

async function openTrackerViewer(id){
  const t = TRACKERS.find(x=>x.id==id);
  if(!t) return;
  CURRENT_TRACKER = t;
  document.getElementById('trackerViewerTitle').textContent = t.title;
  renderTrackerViewer(t);
}

function renderTrackerViewer(tr){
  const container = document.getElementById('trackerViewer');
  container.innerHTML = '';
  const roadmap = tr.roadmap || {};
  const stages = roadmap.stages || [];

  // Ensure progress structure exists
  const progress = tr.progress || {};

  stages.forEach((stage, si)=>{
    const stageDiv = document.createElement('div');
    stageDiv.className = 'tracker-stage';
    const left = document.createElement('div');
    left.innerHTML = `<h4>${escapeHtml(stage.name || 'Stage '+(si+1))}</h4><div style="color:var(--muted);font-size:13px">${escapeHtml(stage.duration||'')}</div>`;
    const right = document.createElement('div');
    right.style.flex = '1';

    // Build steps list: prefer explicit list (projects) or core_skills
    const steps = [];
    if (Array.isArray(stage.projects) && stage.projects.length) {
      stage.projects.forEach(p => steps.push(p.title || p));
    } else if (Array.isArray(stage.core_skills) && stage.core_skills.length) {
      stage.core_skills.forEach(s=> steps.push(s));
    } else {
      steps.push(stage.goal || 'Complete this stage');
    }

    const stepsWrap = document.createElement('div');
    stepsWrap.className = 'stage-steps';

    steps.forEach((stepText, stepIdx)=>{
      const key = `${si}_${stepIdx}`;
      const checked = (progress[si] && progress[si][stepIdx]) ? true : false;
      const step = document.createElement('label');
      step.className = 'stage-step';
      step.innerHTML = `<input type="checkbox" ${checked ? 'checked' : ''} onchange="trackerToggle(${tr.id}, ${si}, ${stepIdx}, this.checked)" /> 
        <div style="flex:1">${escapeHtml(stepText)}</div>`;
      stepsWrap.appendChild(step);
    });

    right.appendChild(stepsWrap);
    stageDiv.appendChild(left);
    stageDiv.appendChild(right);
    container.appendChild(stageDiv);
  });

  updateTrackerCompletionUI();
}

// called when checkbox toggled
function trackerToggle(trackerId, stageIndex, stepIndex, checked){
  if(!CURRENT_TRACKER || CURRENT_TRACKER.id != trackerId) {
    // find and set current
    CURRENT_TRACKER = TRACKERS.find(t => t.id==trackerId);
  }
  if(!CURRENT_TRACKER.progress) CURRENT_TRACKER.progress = {};
  if(!CURRENT_TRACKER.progress[stageIndex]) CURRENT_TRACKER.progress[stageIndex] = {};
  CURRENT_TRACKER.progress[stageIndex][stepIndex] = !!checked;
  // update UI immediately
  updateTrackerCompletionUI();
  // debounce save
  if (window.__trackerSaveTimeout) clearTimeout(window.__trackerSaveTimeout);
  window.__trackerSaveTimeout = setTimeout(()=> saveTrackerProgress(CURRENT_TRACKER.id, CURRENT_TRACKER.progress), 700);
}

async function saveTrackerProgress(id, progress){
  const res = await fetch('update_tracker.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({id, progress})
  });
  const json = await res.json();
  if(json.success){
    // update local cache updated_at if returned? Reload list
    await loadTrackers();
    // keep CURRENT_TRACKER reference
    CURRENT_TRACKER = TRACKERS.find(t=>t.id==id) || CURRENT_TRACKER;
  } else {
    console.error('Save failed', json);
  }
}

async function deleteTracker(id){
  if(!confirm('Delete tracker?')) return;
  const res = await fetch('delete_tracker.php', {
    method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify({id})
  });
  const j = await res.json();
  if(j.success) loadTrackers();
  else alert('Delete failed');
}

// compute percent and update progress bar UI
function updateTrackerCompletionUI(){
  if(!CURRENT_TRACKER) return;
  const progress = CURRENT_TRACKER.progress || {};
  const roadmap = CURRENT_TRACKER.roadmap || {};
  const stages = roadmap.stages || [];
  let total = 0, done = 0;
  stages.forEach((s, si)=>{
    let stepsCount = 0;
    if (Array.isArray(s.projects) && s.projects.length) stepsCount = s.projects.length;
    else if (Array.isArray(s.core_skills) && s.core_skills.length) stepsCount = s.core_skills.length;
    else stepsCount = 1;
    for (let j=0;j<stepsCount;j++){
      total++;
      if (progress[si] && progress[si][j]) done++;
    }
  });
  const percent = total? Math.round(done/total*100) : 0;
  document.getElementById('trackerCompletionBar').style.width = percent + '%';
  document.getElementById('trackerCompletionText').textContent = `Completion: ${percent}%`;
  // show badge/unlock at 100%
  if (percent >= 100) {
    if (!document.getElementById('trackerBadge')) {
      const b = document.createElement('div');
      b.id='trackerBadge';
      b.className='unlock-badge';
      b.textContent = 'Completed — Badge unlocked 🏆';
      document.getElementById('trackerViewer').prepend(b);
      // small celebration (simple)
      confettiMini();
    }
  } else {
    const b = document.getElementById('trackerBadge');
    if (b) b.remove();
  }
}

function confettiMini(){
  // very small confetti effect: create colored dots and fade them
  const cwrap = document.createElement('div');
  cwrap.style.position='fixed'; cwrap.style.left='50%'; cwrap.style.top='20%'; cwrap.style.transform='translateX(-50%)'; cwrap.style.pointerEvents='none';
  document.body.appendChild(cwrap);
  for(let i=0;i<18;i++){
    const d=document.createElement('div');
    d.style.width='8px'; d.style.height='8px'; d.style.borderRadius='50%';
    d.style.background = ['#60a5fa','#fbbf24','#34d399','#f472b6'][i%4];
    d.style.position='absolute'; d.style.left=(Math.random()*200-100)+'px';
    d.style.top='0'; d.style.opacity='0.95';
    d.style.transition='transform 900ms cubic-bezier(.2,.7,.2,1), opacity 900ms';
    cwrap.appendChild(d);
    setTimeout(()=> d.style.transform='translateY(200px) rotate('+ (Math.random()*360) +'deg) scale(.6)',20);
    setTimeout(()=> d.style.opacity='0',900);
  }
  setTimeout(()=> cwrap.remove(), 1200);
}

// Save currently loaded roadmap into trackers (called from UI Save tracker button)
// We assume you have `currentDisplayedRoadmap` variable when a roadmap generated; fallback to last history item.
let currentDisplayedRoadmap = null; // you must set this when generating roadmap in your existing code (where you parse JSON)
async function saveCurrentRoadmapAsTracker(){
  const roadmap = currentDisplayedRoadmap || (window.LAST_GENERATED_ROADMAP || null);
  if(!roadmap){ alert('No roadmap in context — generate or import from history first'); return; }
  const title = document.getElementById('trackerTitle').value.trim() || (roadmap.title || 'My Roadmap');
  const res = await fetch('save_tracker.php', {
    method:'POST', headers:{'Content-Type':'application/json'},
    body: JSON.stringify({title, roadmap})
  });
  const j = await res.json();
  if(j.success) { await loadTrackers(); alert('Tracker saved'); }
  else alert('Save failed');
}

// Import modal: show history and allow import
async function showImportModal(){
  // load history from your existing fetch_history.php or reuse loadHistory() (which populates UI). we'll fetch raw
  const res = await fetch('fetch_history.php');
  const data = await res.json();
  const wrap = document.getElementById('historyImportList'); wrap.innerHTML = '';
  if(!Array.isArray(data) || !data.length){ wrap.innerHTML = '<div style="color:var(--muted)">No history available.</div>'; document.getElementById('importModal').style.display='flex'; return; }
  data.forEach(item=>{
    const el = document.createElement('div');
    el.style.padding='8px'; el.style.borderRadius='8px'; el.style.marginBottom='8px'; el.style.background='rgba(255,255,255,0.02)';
    el.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center">
        <div><strong>${escapeHtml(item.career_path || 'Roadmap')}</strong><div style="font-size:12px;color:var(--muted)">${item.created_at || ''}</div></div>
        <div style="display:flex;gap:8px">
          <button class="btn small" onclick='importHistoryAsTracker(${JSON.stringify(escapeHtml(JSON.stringify(item.roadmap_json)) )})'>Import</button>
        </div>
      </div>`;
    // Note: we will just set button to import by id below (because JSON string escaping in HTML can be messy)
    wrap.appendChild(el);
  });

  // instead, create listing with import buttons bound by index
  wrap.innerHTML = '';
  data.forEach((item, idx)=>{
    const el = document.createElement('div');
    el.style.padding='8px'; el.style.borderRadius='8px'; el.style.marginBottom='8px'; el.style.background='rgba(255,255,255,0.02)';
    el.innerHTML = `<div style="display:flex;justify-content:space-between;align-items:center">
      <div><strong>${escapeHtml(item.career_path || 'Roadmap')}</strong><div style="font-size:12px;color:var(--muted)">${item.created_at || ''}</div></div>
      <div style="display:flex;gap:8px">
        <button class="btn small" onclick='importHistoryByIndex(${idx})'>Import</button>
      </div>
    </div>`;
    wrap.appendChild(el);
  });

  // store history in a global var for import
  window.__TRACKER_HISTORY = data;
  document.getElementById('importModal').style.display='flex';
}

function closeImportModal(){ document.getElementById('importModal').style.display='none'; }

function importHistoryByIndex(idx){
  const item = (window.__TRACKER_HISTORY || [])[idx];
  if(!item) return;
  // item.roadmap_json could be string; try parse
  let roadmap = item.roadmap_json;
  try{ roadmap = typeof roadmap === 'string' ? JSON.parse(roadmap) : roadmap; }catch(e){}
  // set global currentDisplayedRoadmap and pre-fill title
  currentDisplayedRoadmap = roadmap;
  document.getElementById('trackerTitle').value = item.career_path || (roadmap.title || 'Imported Roadmap');
  closeImportModal();
  alert('Imported roadmap into tracker builder. Click Save tracker to persist.');
}

// helper: escapeHtml (if you don't have global one)
function escapeHtml(unsafe){
  if(unsafe === null || unsafe === undefined) return '';
  return String(unsafe).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// initialize trackers view when opening section
document.addEventListener('DOMContentLoaded', ()=>{
  // whenever the page initially loads, prepare trackers list
  if(document.getElementById('tracker')) loadTrackers();
});


  // contact
  function sendContact(e){
    e.preventDefault();
    const name = document.getElementById('contactName').value;
    const email = document.getElementById('contactEmail').value;
    const message = document.getElementById('contactMessage').value;
    fetch('contact.php',{
      method:'POST',
      headers:{'Content-Type':'application/json'},
      body: JSON.stringify({name,email,message})
    }).then(r=>r.json()).then(resp=>{
      if(resp.success){
        alert('Message sent — we will respond soon');
        document.getElementById('contactForm').reset();
      } else alert('Send failed');
    });
  }

// Profile progress calculation
function calculateProfileProgress() {
  // You'll want more fields in real deployment!
  const name = document.getElementById('nameField') ? document.getElementById('nameField').value.trim() : '';
  const bio = document.getElementById('bioField') ? document.getElementById('bioField').value.trim() : '';

  // Define which fields are required
  const profileFields = [
    {field: name, label: 'Name'},
    {field: bio, label: 'Bio'}
    // Add more fields here (e.g., email, LinkedIn, etc.), if needed!
  ];

  let completed = 0;
  profileFields.forEach(f => { if (f.field && f.field.length > 0) completed++; });
  const percent = Math.floor((completed / profileFields.length) * 100);

  // Update progress bar
  const bar = document.getElementById('profile-progress-bar');
  const msg = document.getElementById('profile-progress-msg');
  if (!bar || !msg) return;

  bar.style.width = percent + "%";
  bar.textContent = percent + "%";
  if(percent < 100) {
    msg.innerHTML = `
      <span style="color:#facc15;font-weight:600">Complete your profile for better suggestions!</span>
      ${profileFields.filter(f=>!f.field).map(f=>`<br>- Missing: <span style="color:#ef4444">${f.label}</span>`).join('')}
    `;
  } else {
    msg.innerHTML = `<span style="color:#10b981;font-weight:600">Great! Your profile is complete.</span>`;
  }
}

// Call on profile section reload and after profile save!
function refreshProfileProgressOnPageLoad() {
  calculateProfileProgress();
  // Attach event handlers
  const nameField = document.getElementById('nameField');
  const bioField = document.getElementById('bioField');
  if(nameField) nameField.oninput = calculateProfileProgress;
  if(bioField) bioField.oninput = calculateProfileProgress;
}

// Patch saveProfile to recalculate bar after update
const oldSaveProfile = window.saveProfile;
window.saveProfile = function() {
  if(oldSaveProfile) oldSaveProfile();
  setTimeout(() => {
    // Recalc after async save returns
    calculateProfileProgress();
  }, 400);
}

// When DOM is ready, refresh the progress state
document.addEventListener('DOMContentLoaded', ()=> {
  loadHistory();
  refreshProfileProgressOnPageLoad();
  calculateProfileProgress();
});

  // save profile
function saveProfile(){
  const payload = {
    username: document.getElementById('nameField').value.trim(),
    bio: document.getElementById('bioField').value.trim(),
    college: document.getElementById('collegeField').value.trim(),
    course: document.getElementById('courseField').value.trim(),
    grad_year: document.getElementById('gradField').value || null,
    skills: document.getElementById('skillsField').value.trim(),
    github: document.getElementById('githubField').value.trim()
  };

  fetch('update_profile.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify(payload)
  }).then(r=>r.json()).then(resp=>{
    const msg = document.getElementById('profile-save-msg');
    if(resp.success){
      msg.textContent = 'Saved ✓';
      setTimeout(()=> msg.textContent = '', 2000);
      // refresh profile progress
      calculateProfileProgress();
    } else {
      alert('Update failed: ' + (resp.error || 'Unknown'));
    }
  }).catch(err => alert('Network error'));
}
// Render skill chips and badges at load
function renderProfileExtras(){
  // avatar
  const avatar = "<?php echo isset($user['avatar']) ? htmlspecialchars($user['avatar']) : '🚀'; ?>";
  document.getElementById('avatarDisplay').textContent = avatar;

  // badges example (server-side generate badges or client-side)
  const badges = ['Starter','Contributor']; // you can populate dynamically
  const badgesWrap = document.getElementById('badges');
  badgesWrap.innerHTML = '';
  badges.forEach(b => {
    const el = document.createElement('div');
    el.className = 'badge';
    el.textContent = b;
    badgesWrap.appendChild(el);
  });

  // render skills into chips (visual only)
  const skillsRaw = document.getElementById('skillsField').value || '';
  updateSkillChips(skillsRaw);
  // achievements from server if present
  const initialAchievements = <?php echo json_encode([]); ?>;
  initialAchievements.forEach(a => addAchievementToDOM(a));
}

// Skill chips
function updateSkillChips(skillsRaw){
  const containerId = 'skillsField';
  const val = skillsRaw || document.getElementById(containerId).value || '';
  // optional: show chips somewhere — simple approach: overwrite field placeholder with chips below
  // For now we'll keep input but you can extend to show chips UI
}

// Achievements management
function addAchievementToDOM(text){
  if(!text || !text.trim()) return;
  const list = document.getElementById('achievementsList');
  const item = document.createElement('div');
  item.className = 'achievement-item';
  item.textContent = text;
  const remove = document.createElement('span');
  remove.className = 'remove';
  remove.textContent = '✖';
  remove.style.marginLeft = '8px';
  remove.addEventListener('click', ()=> { list.removeChild(item); });
  item.appendChild(remove);
  list.appendChild(item);
}

document.getElementById('addAchievementBtn').addEventListener('click', ()=>{
  const input = document.getElementById('achievementInput');
  if(!input.value.trim()) return;
  addAchievementToDOM(input.value.trim());
  input.value = '';
});

// Avatar picker simple modal (emoji list)
document.getElementById('pickAvatarBtn').addEventListener('click', ()=>{
  const list = ['🚀','🧠','💻','⚙️','📈','🔒','🎯','🌐','🤖'];
  const modal = document.createElement('div');
  modal.style.position='fixed';
  modal.style.left='0'; modal.style.top='0'; modal.style.right='0'; modal.style.bottom='0';
  modal.style.background='rgba(0,0,0,0.5)'; modal.style.display='flex'; modal.style.alignItems='center'; modal.style.justifyContent='center';
  const box = document.createElement('div');
  box.style.background='#071028'; box.style.padding='18px'; box.style.borderRadius='10px';
  box.style.display='flex'; box.style.flexWrap='wrap'; box.style.gap='8px';
  list.forEach(e => {
    const b = document.createElement('button');
    b.className='btn';
    b.textContent = e;
    b.style.fontSize='20px';
    b.style.padding='10px';
    b.addEventListener('click', ()=>{
      document.getElementById('avatarDisplay').textContent = e;
      document.body.removeChild(modal);
    });
    box.appendChild(b);
  });
  const cancel = document.createElement('button');
  cancel.textContent = 'Cancel'; cancel.className='btn'; cancel.style.marginLeft='12px';
  cancel.addEventListener('click', ()=> document.body.removeChild(modal));
  const wrap = document.createElement('div');
  wrap.appendChild(box);
  wrap.appendChild(cancel);
  modal.appendChild(wrap);
  document.body.appendChild(modal);
});

// NEW saveProfile : sends achievements + avatar
function saveProfile(){
  const achievements = Array.from(document.getElementById('achievementsList').children).map(n => n.firstChild.textContent);
  const payload = {
    username: document.getElementById('nameField').value.trim(),
    bio: document.getElementById('bioField').value.trim(),
    college: document.getElementById('collegeField').value.trim(),
    course: document.getElementById('courseField').value.trim(),
    grad_year: document.getElementById('gradField').value || null,
    skills: document.getElementById('skillsField').value.trim(),
    github: document.getElementById('githubField').value.trim(),
    avatar: document.getElementById('avatarDisplay').textContent,
    achievements: achievements
  };

  fetch('update_profile.php',{
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify(payload)
  }).then(r => r.json()).then(resp => {
    const msg = document.getElementById('profile-save-msg');
    if(resp.success){
      msg.textContent = 'Saved ✓';
      setTimeout(()=> msg.textContent = '',2000);
      // optionally update sidebar name
      document.querySelector('.profile-mini strong').textContent = payload.username;
    } else {
      alert('Save failed: ' + (resp.error || 'Unknown'));
    }
  }).catch(err => {
    alert('Network error');
  });
}


document.addEventListener('DOMContentLoaded', ()=> {
  renderProfileExtras();
  loadHistory();
  refreshProfileProgressOnPageLoad();
  calculateProfileProgress();
});

</script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
</body>
</html>
