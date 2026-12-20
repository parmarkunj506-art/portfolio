<?php
require_once __DIR__ . '/includes/db.php';
$projects = [];
try {
    $stmt = $pdo->query("SELECT title, description, tech_stack, project_url, image_url FROM projects WHERE is_featured = 1 ORDER BY id DESC LIMIT 6");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) { $projects = []; }
$sent = isset($_GET['sent']);
$error = isset($_GET['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Developer portfolio showcasing web development projects and skills.">
  <title>Kunj Parmar | Developer Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="page-glow glow-one"></div><div class="page-glow glow-two"></div>
<header class="site-header" id="top">
  <a class="logo" href="#top"><span class="logo-mark">&lt;/&gt;</span> KUNJ<span class="accent">.dev</span></a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span><span></span></button>
  <nav class="nav-links">
    <a href="#home" class="active">Home</a><a href="#about">About</a><a href="#skills">Skills</a><a href="#projects">Projects</a><a href="#contact" class="nav-cta">Let's talk <span>↗</span></a>
  </nav>
</header>
<main>
<section class="hero section" id="home">
  <div class="hero-copy reveal">
    <div class="availability"><span class="pulse-dot"></span> Available for opportunities</div>
    <p class="eyebrow">HELLO, I'M A DEVELOPER</p>
    <h1>Building digital<br>experiences that<br><span class="gradient-text">make an impact.</span></h1>
    <p class="hero-description">I turn ideas into fast, accessible and beautifully crafted web experiences. I enjoy solving problems with clean code and thoughtful design.</p>
    <div class="hero-actions"><a class="btn btn-primary" href="#projects">Explore my work <span>↗</span></a><a class="btn btn-ghost" href="#contact">Get in touch</a></div>
    <div class="social-proof"><div class="avatar-stack"><span>A</span><span>M</span><span>D</span></div><p><strong>Curious mind.</strong><br>Always learning, always building.</p></div>
  </div>
  <div class="hero-visual reveal delay-2">
    <div class="orbit orbit-a"></div><div class="orbit orbit-b"></div>
    <div class="code-window">
      <div class="window-bar"><div class="window-dots"><i></i><i></i><i></i></div><span>developer.js</span><span class="window-menu">•••</span></div>
      <div class="code-content">
        <div><span class="line-no">01</span><span class="purple">const</span> developer = {</div>
        <div><span class="line-no">02</span>&nbsp; name: <span class="green">'Kunj Parmar'</span>,</div>
        <div><span class="line-no">03</span>&nbsp; role: <span class="green">'Full-stack Dev'</span>,</div>
        <div><span class="line-no">04</span>&nbsp; skills: [<span class="green">'PHP'</span>, <span class="green">'JS'</span>],</div>
        <div><span class="line-no">05</span>&nbsp; passion: <span class="orange">true</span></div>
        <div><span class="line-no">06</span>};</div>
        <div class="code-cursor"><span class="line-no">07</span><span class="purple">return</span> <span class="blue">awesomeWork</span>();<b></b></div>
      </div>
    </div>
    <div class="float-card card-top"><span class="float-icon">✦</span><div><strong>Clean code</strong><small>Built with purpose</small></div></div>
    <div class="float-card card-bottom"><span class="float-icon purple-bg">⌘</span><div><strong>Creative ideas</strong><small>Made interactive</small></div></div>
    <div class="hero-badge">✳</div>
  </div>
  <a class="scroll-hint" href="#about"><span></span> SCROLL TO EXPLORE</a>
</section>
<section class="about section" id="about">
  <div class="section-heading reveal"><p class="eyebrow">A LITTLE ABOUT ME</p><h2>Turning curiosity into<br><span class="gradient-text">digital solutions.</span></h2></div>
  <div class="about-grid">
    <div class="about-copy reveal"><p class="large-copy">I'm a passionate web developer who loves creating useful things for the web.</p><p>I enjoy working across the front end and back end — from designing smooth interfaces to building reliable functionality. I'm currently growing my skills through hands-on projects and real-world challenges.</p><a class="text-link" href="#contact">Let's build something together <span>↗</span></a></div>
    <div class="stats-grid reveal delay-2"><div class="stat-card"><strong data-count="12">0</strong><span>Projects explored</span></div><div class="stat-card"><strong data-count="8">0</strong><span>Technologies learning</span></div><div class="stat-card"><strong data-count="100" data-suffix="%">0</strong><span>Curiosity level</span></div><div class="stat-card"><strong>∞</strong><span>Ideas to build</span></div></div>
  </div>
</section>
<section class="skills section" id="skills">
  <div class="section-heading reveal"><p class="eyebrow">WHAT I WORK WITH</p><h2>Tools behind the<br><span class="gradient-text">experience.</span></h2></div>
  <div class="skills-grid">
    <article class="skill-card reveal"><div class="skill-icon">⌘</div><h3>Frontend</h3><p>Creating responsive interfaces with a focus on usability and detail.</p><div class="tag-list"><span>HTML5</span><span>CSS3</span><span>JavaScript</span><span>Responsive UI</span></div></article>
    <article class="skill-card reveal delay-1"><div class="skill-icon violet">⚙</div><h3>Backend</h3><p>Building practical server-side features and structured applications.</p><div class="tag-list"><span>PHP</span><span>MySQL</span><span>REST basics</span><span>CRUD</span></div></article>
    <article class="skill-card reveal delay-2"><div class="skill-icon cyan">◇</div><h3>Workflow</h3><p>Learning, testing and improving projects with a reliable workflow.</p><div class="tag-list"><span>Git</span><span>GitHub</span><span>VS Code</span><span>XAMPP</span></div></article>
  </div>
</section>
<section class="projects section" id="projects">
  <div class="section-heading section-heading-row reveal"><div><p class="eyebrow">SELECTED WORK</p><h2>Things I've <span class="gradient-text">built.</span></h2></div><span class="project-count">01 — 06</span></div>
  <div class="projects-grid">
  <?php if ($projects): foreach ($projects as $i => $project): ?>
    <article class="project-card reveal">
      <a class="project-image" href="<?= htmlspecialchars($project['project_url'] ?: '#', ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener">
        <?php if ($project['image_url']): ?><img src="<?= htmlspecialchars($project['image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?>"><?php else: ?><div class="project-placeholder placeholder-<?= ($i % 3) + 1 ?>"><span><?= sprintf('%02d', $i + 1) ?></span><b><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></b></div><?php endif; ?>
        <span class="project-arrow">↗</span>
      </a>
      <div class="project-info"><div><h3><?= htmlspecialchars($project['title'], ENT_QUOTES, 'UTF-8') ?></h3><p><?= htmlspecialchars($project['description'], ENT_QUOTES, 'UTF-8') ?></p></div><div class="project-tech"><?= htmlspecialchars($project['tech_stack'], ENT_QUOTES, 'UTF-8') ?></div></div>
    </article>
  <?php endforeach; else: ?>
    <article class="project-card reveal"><div class="project-image"><div class="project-placeholder placeholder-1"><span>01</span><b>Student Portal</b></div><span class="project-arrow">↗</span></div><div class="project-info"><div><h3>Student Management</h3><p>A simple portal to manage student records and attendance.</p></div><div class="project-tech">PHP · MySQL</div></div></article>
    <article class="project-card reveal delay-1"><div class="project-image"><div class="project-placeholder placeholder-2"><span>02</span><b>Shop UI</b></div><span class="project-arrow">↗</span></div><div class="project-info"><div><h3>Commerce Concept</h3><p>A clean shopping experience with responsive product cards.</p></div><div class="project-tech">HTML · CSS · JS</div></div></article>
    <article class="project-card reveal delay-2"><div class="project-image"><div class="project-placeholder placeholder-3"><span>03</span><b>Task Flow</b></div><span class="project-arrow">↗</span></div><div class="project-info"><div><h3>Task Tracker</h3><p>A focused interface for organizing everyday tasks.</p></div><div class="project-tech">JavaScript</div></div></article>
  <?php endif; ?>
  </div>
</section>
<section class="contact section" id="contact">
  <div class="contact-panel reveal"><div class="contact-copy"><p class="eyebrow">HAVE A PROJECT IN MIND?</p><h2>Let's make<br>something <span class="gradient-text">great.</span></h2><p>Have an opportunity, a question, or just want to say hello? Send me a message.</p><a class="email-link" href="mailto:hello@example.com">hello@example.com ↗</a></div>
  <form class="contact-form" action="contact.php" method="POST">
    <?php if ($sent): ?><div class="form-message success">Thanks! Your message has been saved.</div><?php elseif ($error): ?><div class="form-message error">Please complete all fields and try again.</div><?php endif; ?>
    <label for="name">Kunj Parmar</label><input id="name" name="name" type="text" placeholder="kunj parmar" maxlength="100" required>
    <label for="email">parmarkunj506@gmail.com</label><input id="email" name="email" type="email" placeholder="parmarkunj506@gmail.com" maxlength="150" required>
    <label for="message">Your message</label><textarea id="message" name="message" rows="4" placeholder="Tell me a little about your idea..." maxlength="3000" required></textarea>
    <button class="btn btn-primary submit-btn" type="submit">Send message <span>↗</span></button>
  </form></div>
</section>
</main>
<footer class="footer"><a class="logo" href="#top"><span class="logo-mark">&lt;/&gt;</span> KUNJ<span class="accent">.dev</span></a><p>Designed & built with curiosity. © <?= date('Y') ?> Alex Morgan.</p><a href="#top" class="back-top">Back to top ↑</a></footer>
<script src="assets/js/main.js"></script>
</body></html>
