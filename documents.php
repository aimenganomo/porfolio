<?php
require_once __DIR__ . '/config.php';
$db = get_db();
$docs = $db->query("SELECT * FROM documents WHERE status = 'published' ORDER BY updated_at DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Retours d'expérience, notes techniques et documents publiés par Aimé Nganomo.">
<title>Documents &amp; retours d'expérience — AimeNganomo Services</title>
<link rel="icon" type="image/png" href="assets/images/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav id="nav">
  <a class="logo" href="index.html">
    <img src="assets/images/logo.png" alt="Logo AimeNganomo Services">
    <span>AimeNganomo Services</span>
  </a>
  <div class="nav-links" id="navLinks">
    <a href="index.html#about">À propos</a>
    <a href="index.html#services">Services</a>
    <a href="documents.php">Documents</a>
    <a class="btn" href="index.html#contact">Contact</a>
  </div>
  <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
</nav>

<section style="padding-top:150px;">
  <div class="container">
    <div class="eyebrow">Documents</div>
    <h2 class="section-title">Retours d'expérience &amp; notes techniques</h2>
    <p class="section-lead">Analyses, rapports et documents que je choisis de rendre publics — notamment sur des incidents de sécurité réels que j'ai traités.</p>

    <div class="projects-grid">
      <?php if ($docs->num_rows === 0): ?>
        <p class="muted">Aucun document publié pour le moment.</p>
      <?php endif; ?>
      <?php while ($d = $docs->fetch_assoc()): ?>
        <div class="project-card">
          <div class="project-top">
            <span class="project-num"><?= h($d['category']) ?></span>
            <h3><?= h($d['title']) ?></h3>
          </div>
          <p><?= h($d['summary']) ?></p>
          <div class="project-tags">
            <?php if ($d['pdf_path']): ?><span class="tag">PDF joint</span><?php endif; ?>
          </div>
          <a class="project-link" href="document.php?slug=<?= urlencode($d['slug']) ?>">
            Lire le document
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
          </a>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<footer><div class="container">&copy; <?= date('Y') ?> <b>AimeNganomo Services</b> — Marc Emmanuel Aimé Nganomo.</div></footer>
<script src="assets/js/script.js"></script>
</body>
</html>
