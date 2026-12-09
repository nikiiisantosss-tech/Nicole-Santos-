<?php
$portfolio = [
    'name' => 'Nicole M. Santos',
    'degree' => 'Bachelor of Multimedia Arts',
    'section' => '3102',
    'age' => '20',
    'portrait' => 'BG PROFILE.jpe',
    'hero_line_1' => 'NICOLE',
    'hero_line_2' => 'SANTOS',
    'lyrics' => "Stop sending letters.\nLetters always get burned.\nIt's not like the movies.\nThey fed us on little white lies.",
    'song' => 'Motion Picture Soundtrack',
    'artist' => 'Radiohead',
    'five_years' => 'One of production crew on a film in Philippine Cinema. Hoping that stars align with me.',
    'hobby' => 'Watching movies and reading books.'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($portfolio['name']) ?> — Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400;1,500&family=Syne:wght@700;800&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-base: #111111;
      --bg-surface: rgba(18, 18, 19, 0.82);
      --bg-bar: rgba(12, 12, 13, 0.78);
      --border-line: rgba(255, 255, 255, 0.14);
      --border-soft: rgba(255, 255, 255, 0.08);
      --ink-main: #f3f2ee;
      --ink-dim: #b5b2ab;
      --ink-muted: #7c7972;
      --accent-gold: #d4af6a;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      scroll-behavior: smooth;
    }

    body {
      min-height: 100vh;
      background-color: var(--bg-base);
      color: var(--ink-main);
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      position: relative;
      overflow-x: hidden;
    }

    /* Full-bleed monochrome editorial portrait backdrop */
    .bg-portrait {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      overflow: hidden;
    }

    .bg-portrait img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center 22%;
      filter: grayscale(100%) contrast(1.22) brightness(0.42);
      transform: scale(1.03);
    }

    .bg-portrait::after {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 50% 35%, rgba(0, 0, 0, 0.15), rgba(0, 0, 0, 0.82) 78%),
        linear-gradient(180deg, rgba(10, 10, 10, 0.78) 0%, rgba(10, 10, 10, 0.35) 45%, rgba(10, 10, 10, 0.92) 100%);
    }

    /* Subtle film grain */
    body::before {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      opacity: 0.04;
      background-image: radial-gradient(#ffffff 0.65px, transparent 0.65px);
      background-size: 3px 3px;
      z-index: 2;
    }

    .page-shell {
      position: relative;
      z-index: 3;
      max-width: 1240px;
      margin: 0 auto;
      padding: 20px 28px 36px;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      justify-content: space-between;
    }

    /* Top editorial header bar */
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-bottom: 14px;
      border-bottom: 1px solid var(--border-soft);
      font-size: 0.82rem;
    }

    .brand-mark {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-weight: 600;
      letter-spacing: 0.04em;
      color: var(--ink-main);
      text-decoration: none;
    }

    .brand-badge {
      width: 30px;
      height: 30px;
      border-radius: 7px;
      border: 1px solid var(--border-line);
      background: var(--bg-bar);
      display: grid;
      place-items: center;
      font-family: 'Syne', sans-serif;
      font-size: 0.78rem;
      color: var(--accent-gold);
    }

    .nav-group {
      display: flex;
      align-items: center;
      gap: 22px;
      color: var(--ink-dim);
    }

    .nav-group a {
      color: inherit;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .nav-group a:hover {
      color: var(--ink-main);
    }

    .pill-tag {
      padding: 5px 12px;
      border-radius: 999px;
      border: 1px solid var(--border-line);
      background: var(--bg-bar);
      color: var(--accent-gold);
      font-size: 0.75rem;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }

    /* Secondary sub-strip like reference */
    .substrip {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding: 10px 0;
      border-bottom: 1px solid var(--border-soft);
      font-size: 0.76rem;
      color: var(--ink-muted);
    }

    .substrip-left,
    .substrip-right {
      display: flex;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }

    .substrip-left span.active {
      color: var(--ink-main);
      font-weight: 500;
    }

    /* Main editorial hero + index grid */
    .editorial-main {
      padding: 46px 0 32px;
    }

    .kicker {
      font-size: 0.74rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--ink-dim);
      margin-bottom: 10px;
    }

    .hero-display {
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: clamp(3.6rem, 11.2vw, 9.2rem);
      line-height: 0.88;
      letter-spacing: -0.04em;
      text-transform: uppercase;
      color: rgba(243, 242, 238, 0.92);
      margin-bottom: 34px;
      user-select: none;
    }

    .hero-display span {
      display: block;
    }

    /* Two-column editorial index + featured panels */
    .index-grid {
      display: grid;
      grid-template-columns: 240px 240px 1fr;
      gap: 36px;
      align-items: start;
      margin-bottom: 52px;
    }

    .index-col-title {
      font-size: 0.72rem;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--ink-muted);
      margin-bottom: 12px;
    }

    .index-list {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 7px;
      font-size: 0.84rem;
    }

    .index-list a {
      color: var(--ink-dim);
      text-decoration: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.16);
      padding-bottom: 1px;
      width: fit-content;
      transition: color 0.2s ease, border-color 0.2s ease;
    }

    .index-list a:hover {
      color: var(--accent-gold);
      border-color: var(--accent-gold);
    }

    .index-meta-row {
      display: flex;
      gap: 28px;
      margin-top: 14px;
      padding-top: 12px;
      border-top: 1px solid var(--border-soft);
    }

    .mini-stat-label {
      font-size: 0.66rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--ink-muted);
    }

    .mini-stat-val {
      font-family: 'Syne', sans-serif;
      font-size: 1.25rem;
      color: var(--accent-gold);
      margin-top: 2px;
    }

    /* Centerpiece Lyrics & Overview Panel */
    .center-feature {
      background: var(--bg-surface);
      backdrop-filter: blur(10px);
      border: 1px solid var(--border-line);
      border-radius: 16px;
      padding: 26px 28px;
    }

    .feature-label {
      font-size: 0.7rem;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--accent-gold);
      margin-bottom: 12px;
    }

    .lyric-quote {
      font-family: 'Cormorant Garamond', Georgia, serif;
      font-style: italic;
      font-size: 1.52rem;
      line-height: 1.45;
      color: var(--ink-main);
      white-space: pre-line;
      border-left: 2px solid var(--accent-gold);
      padding-left: 18px;
      margin-bottom: 12px;
    }

    .lyric-source {
      font-size: 0.82rem;
      color: var(--ink-dim);
      margin-bottom: 22px;
      padding-bottom: 18px;
      border-bottom: 1px solid var(--border-soft);
    }

    .overview-block + .overview-block {
      margin-top: 14px;
    }

    .overview-heading {
      font-size: 0.68rem;
      letter-spacing: 0.15em;
      text-transform: uppercase;
      color: var(--ink-muted);
      margin-bottom: 4px;
    }

    .overview-text {
      font-size: 0.92rem;
      line-height: 1.6;
      color: var(--ink-main);
    }

    /* Bottom editorial bar + statement */
    .bottom-section {
      border-top: 1px solid var(--border-soft);
      padding-top: 18px;
    }

    .bottom-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      font-size: 0.75rem;
      color: var(--ink-muted);
      margin-bottom: 28px;
      flex-wrap: wrap;
    }

    .identity-chip {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      color: var(--ink-dim);
    }

    .identity-chip img {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      object-fit: cover;
      filter: grayscale(100%) contrast(1.15);
      border: 1px solid var(--border-line);
    }

    .editorial-statement {
      max-width: 540px;
      margin: 0 auto;
      text-align: left;
      font-size: 1.25rem;
      line-height: 1.38;
      font-weight: 400;
      color: rgba(243, 242, 238, 0.9);
      padding-bottom: 14px;
      border-bottom: 2px solid var(--ink-main);
    }

    .footer-note {
      margin-top: 18px;
      text-align: center;
      font-size: 0.74rem;
      color: var(--ink-muted);
    }

    @media (max-width: 960px) {
      .index-grid {
        grid-template-columns: 1fr 1fr;
      }

      .center-feature {
        grid-column: 1 / -1;
      }
    }

    @media (max-width: 640px) {
      .page-shell {
        padding: 16px 18px 28px;
      }

      .nav-group {
        display: none;
      }

      .index-grid {
        grid-template-columns: 1fr;
        gap: 24px;
      }

      .editorial-statement {
        font-size: 1.05rem;
      }
    }
  </style>
</head>
<body>
  <div class="bg-portrait" aria-hidden="true">
    <img src="<?= htmlspecialchars($portfolio['portrait']) ?>" alt="" />
  </div>

  <div class="page-shell">
    <div>
      <!-- Top Bar -->
      <header class="topbar">
        <a href="#" class="brand-mark">
          <span class="brand-badge">NS</span>
          <span><?= htmlspecialchars($portfolio['name']) ?></span>
        </a>

        <nav class="nav-group" aria-label="Primary Navigation">
          <a href="#profile">Profile</a>
          <a href="#lyrics">Lyrics</a>
          <a href="#overview">Overview</a>
        </nav>

        <span class="pill-tag"><?= htmlspecialchars($portfolio['degree']) ?></span>
      </header>

      <!-- Secondary Sub-strip -->
      <div class="substrip">
        <div class="substrip-left">
          <span class="active">Film &amp; Production</span>
          <span>Multimedia Arts</span>
          <span>Creative Direction</span>
        </div>
        <div class="substrip-right">
          <span>Section <?= htmlspecialchars($portfolio['section']) ?></span>
          <span>&bull;</span>
          <span>Age <?= htmlspecialchars($portfolio['age']) ?></span>
        </div>
      </div>

      <!-- Main Editorial Content -->
      <main class="editorial-main" id="profile">
        <p class="kicker">Personal Archive &mdash; <?= htmlspecialchars($portfolio['degree']) ?></p>

        <h1 class="hero-display">
          <span><?= htmlspecialchars($portfolio['hero_line_1']) ?></span>
          <span><?= htmlspecialchars($portfolio['hero_line_2']) ?></span>
        </h1>

        <div class="index-grid">
          <!-- Column 1: Profile & Details -->
          <div>
            <div class="index-col-title">Student Profile</div>
            <ul class="index-list">
              <li><a href="#profile"><?= htmlspecialchars($portfolio['name']) ?></a></li>
              <li><a href="#profile"><?= htmlspecialchars($portfolio['degree']) ?></a></li>
              <li><a href="#lyrics">Favorite Lyrics</a></li>
              <li><a href="#overview">Five Years From Now</a></li>
              <li><a href="#overview">Hobby</a></li>
            </ul>

            <div class="index-meta-row">
              <div>
                <div class="mini-stat-label">Section</div>
                <div class="mini-stat-val"><?= htmlspecialchars($portfolio['section']) ?></div>
              </div>
              <div>
                <div class="mini-stat-label">Age</div>
                <div class="mini-stat-val"><?= htmlspecialchars($portfolio['age']) ?></div>
              </div>
            </div>
          </div>

          <!-- Column 2: Soundtrack & Vision -->
          <div>
            <div class="index-col-title">Notes &amp; Vision</div>
            <ul class="index-list">
              <li><a href="#lyrics"><?= htmlspecialchars($portfolio['song']) ?></a></li>
              <li><a href="#lyrics"><?= htmlspecialchars($portfolio['artist']) ?></a></li>
              <li><a href="#overview">Philippine Cinema Goal</a></li>
              <li><a href="#overview">Movies &amp; Books</a></li>
            </ul>
          </div>

          <!-- Column 3: Exact Lyrics & Personal Overview -->
          <div class="center-feature">
            <div id="lyrics">
              <div class="feature-label">Favorite Lyrics</div>
              <blockquote class="lyric-quote"><?= htmlspecialchars($portfolio['lyrics']) ?></blockquote>
              <p class="lyric-source">
                <strong><?= htmlspecialchars($portfolio['song']) ?></strong> &mdash; <?= htmlspecialchars($portfolio['artist']) ?>
              </p>
            </div>

            <div id="overview">
              <div class="feature-label">Personal Overview</div>
              <div class="overview-block">
                <div class="overview-heading">Five Years From Now</div>
                <p class="overview-text"><?= htmlspecialchars($portfolio['five_years']) ?></p>
              </div>
              <div class="overview-block">
                <div class="overview-heading">Hobby</div>
                <p class="overview-text"><?= htmlspecialchars($portfolio['hobby']) ?></p>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>

    <!-- Bottom Editorial Strip -->
    <section class="bottom-section">
      <div class="bottom-meta">
        <div class="identity-chip">
          <img src="<?= htmlspecialchars($portfolio['portrait']) ?>" alt="<?= htmlspecialchars($portfolio['name']) ?>" />
          <span><?= htmlspecialchars($portfolio['name']) ?> &bull; <?= htmlspecialchars($portfolio['degree']) ?></span>
        </div>
        <span>Section <?= htmlspecialchars($portfolio['section']) ?> &bull; Age <?= htmlspecialchars($portfolio['age']) ?></span>
      </div>

      <p class="editorial-statement">
        <?= htmlspecialchars($portfolio['five_years']) ?>
      </p>

      <footer class="footer-note">
        <?= htmlspecialchars($portfolio['name']) ?> &bull; Portfolio
      </footer>
    </section>
  </div>
</body>
</html>