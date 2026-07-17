<?php
require_once __DIR__ . '/config.php';

$slug = trim($_GET['slug'] ?? '');
$db = get_db();
$stmt = $db->prepare("SELECT * FROM documents WHERE slug = ? AND status = 'published' LIMIT 1");
$stmt->bind_param('s', $slug);
$stmt->execute();
$doc = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$doc) {
    http_response_code(404);
    echo "Document introuvable.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="<?= h($doc['summary']) ?>">
<title><?= h($doc['title']) ?> — AimeNganomo Services</title>
<link rel="icon" type="image/png" href="assets/images/favicon.png">
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<style>
  .doc-body{max-width:760px;}
  .doc-body p{color:var(--muted);margin-bottom:16px;}
  .doc-body h1,.doc-body h2,.doc-body h3{color:#fff;margin:26px 0 12px;}
  .doc-body ul,.doc-body ol{color:var(--muted);margin:0 0 16px 22px;}
  .pdf-viewer{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:20px;margin-top:30px;}
  .pdf-toolbar{display:flex;align-items:center;gap:14px;margin-bottom:14px;flex-wrap:wrap;}
  .pdf-toolbar button{background:var(--surface-2);border:1px solid var(--line);color:var(--text);padding:8px 14px;border-radius:8px;cursor:pointer;}
  .pdf-toolbar span{font-family:var(--font-mono);font-size:13px;color:var(--muted);}
  #pdfCanvas{width:100%;border-radius:8px;background:#fff;}
</style>
</head>
<body>
<nav id="nav">
  <a class="logo" href="index.html">
    <img src="assets/images/logo.png" alt="Logo AimeNganomo Services">
    <span>AimeNganomo Services</span>
  </a>
  <div class="nav-links" id="navLinks">
    <a href="documents.php">&larr; Tous les documents</a>
    <a class="btn" href="index.html#contact">Contact</a>
  </div>
  <button class="burger" id="burger" aria-label="Menu"><span></span><span></span><span></span></button>
</nav>

<section style="padding-top:150px;">
  <div class="container">
    <div class="eyebrow"><?= h($doc['category']) ?></div>
    <h1 class="section-title"><?= h($doc['title']) ?></h1>
    <p class="section-lead" style="max-width:760px;"><?= h($doc['summary']) ?></p>

    <div class="doc-body"><?= $doc['content_html'] ?></div>

    <?php if (!empty($doc['pdf_path'])): ?>
    <div class="pdf-viewer">
      <div class="pdf-toolbar">
        <button id="prevPage">&larr; Page précédente</button>
        <span id="pageInfo">Page 1 / ?</span>
        <button id="nextPage">Page suivante &rarr;</button>
        <button id="zoomOut">A-</button>
        <button id="zoomIn">A+</button>
        <a href="<?= h($doc['pdf_path']) ?>" download style="margin-left:auto;color:var(--accent-2);font-size:14px;">Télécharger le PDF</a>
      </div>
      <canvas id="pdfCanvas"></canvas>
    </div>
    <?php endif; ?>
  </div>
</section>

<footer><div class="container">&copy; <?= date('Y') ?> <b>AimeNganomo Services</b> — Marc Emmanuel Aimé Nganomo.</div></footer>

<script src="assets/js/script.js"></script>
<?php if (!empty($doc['pdf_path'])): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
  const url = <?= json_encode($doc['pdf_path']) ?>;
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

  let pdfDoc = null, pageNum = 1, scale = 1.2;
  const canvas = document.getElementById('pdfCanvas');
  const ctx = canvas.getContext('2d');

  function renderPage(num) {
    pdfDoc.getPage(num).then(page => {
      const viewport = page.getViewport({ scale });
      canvas.height = viewport.height;
      canvas.width = viewport.width;
      page.render({ canvasContext: ctx, viewport });
      document.getElementById('pageInfo').textContent = `Page ${num} / ${pdfDoc.numPages}`;
    });
  }

  pdfjsLib.getDocument(url).promise.then(doc => {
    pdfDoc = doc;
    renderPage(pageNum);
  });

  document.getElementById('prevPage').addEventListener('click', () => {
    if (pageNum <= 1) return;
    pageNum--; renderPage(pageNum);
  });
  document.getElementById('nextPage').addEventListener('click', () => {
    if (!pdfDoc || pageNum >= pdfDoc.numPages) return;
    pageNum++; renderPage(pageNum);
  });
  document.getElementById('zoomIn').addEventListener('click', () => { scale += 0.2; renderPage(pageNum); });
  document.getElementById('zoomOut').addEventListener('click', () => { scale = Math.max(0.4, scale - 0.2); renderPage(pageNum); });
</script>
<?php endif; ?>
</body>
</html>
