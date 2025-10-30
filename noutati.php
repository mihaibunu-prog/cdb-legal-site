<?php
@ini_set('display_errors', 1);
@error_reporting(E_ALL);

/* === META === */
$title = "Noutăți juridice – CDB Legal";
$meta_description = "Articole, comentarii și participări publice ale echipei CDB Legal – noutăți juridice din drept civil, penal, administrativ și al afacerilor.";
$page = "noutati";

/* === CONFIG === */
$POSTS_DIR_PATH = __DIR__ . '/Noutati-stiri';
$POSTS_DIR_URL  = '/Noutati-stiri';
$FALLBACK_IMG   = '/logo.jpeg';
$PER_PAGE       = 9;

$DEBUG = !empty($_GET['debug']); // noutati.php?debug=1

/* === COLECTARE === */
$items = [];
$errors = [];

if (!is_dir($POSTS_DIR_PATH)) {
  $errors[] = "NU găsesc directorul: $POSTS_DIR_PATH";
} else {
  $files = scandir($POSTS_DIR_PATH);
  foreach ($files as $f) {
    if (substr($f, -5) !== '.json') continue;

    $jsonPath = $POSTS_DIR_PATH . '/' . $f;
    $raw = @file_get_contents($jsonPath);
    if ($raw === false) { $errors[] = "Nu pot citi $jsonPath"; continue; }

    $meta = json_decode($raw, true);
    if (!is_array($meta)) { $errors[] = "JSON invalid în $jsonPath"; continue; }

    $slug = isset($meta['slug']) && $meta['slug'] !== '' ? $meta['slug'] : pathinfo($f, PATHINFO_FILENAME);
    $phpPath = $POSTS_DIR_PATH . '/' . $slug . '.php';
    if (!is_file($phpPath)) { $errors[] = "Lipsește fișierul PHP pereche pentru slug '$slug' ($phpPath)"; continue; }

    $date = isset($meta['date']) ? trim($meta['date']) : '1970-01-01';
    $ts = strtotime($date); if ($ts === false) $ts = 0;

    $items[] = [
      'title'   => isset($meta['title'])    ? (string)$meta['title']    : 'Fără titlu',
      'date'    => $date,
      'ts'      => $ts,
      'url'     => $POSTS_DIR_URL . '/' . $slug . '.php',
      'img'     => isset($meta['image'])    && $meta['image'] !== '' ? (string)$meta['image'] : $FALLBACK_IMG,
      'cat'     => isset($meta['category']) ? (string)$meta['category'] : 'Noutăți',
      'excerpt' => isset($meta['excerpt'])  ? (string)$meta['excerpt']  : ''
    ];
  }
}

/* === FILTRU categorie (optional, activat automat daca vine ?cat=) === */
$activeCat = '';
if (isset($_GET['cat'])) {
  $activeCat = trim($_GET['cat']);
  if ($activeCat !== '') {
    $filtered = [];
    foreach ($items as $it) {
      if (strcasecmp($it['cat'], $activeCat) === 0) $filtered[] = $it;
    }
    $items = $filtered;
  }
}

/* === SORTARE: cele mai noi primele === */
usort($items, function($a, $b){
  if ($a['ts'] === $b['ts']) return strcmp($b['title'], $a['title']);
  return ($a['ts'] < $b['ts']) ? 1 : -1;
});

/* === PAGINARE === */
$pageNo = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$total  = count($items);
$pages  = max(1, (int)ceil($total / $PER_PAGE));
if ($pageNo > $pages) $pageNo = $pages;
$offset = ($pageNo - 1) * $PER_PAGE;
$itemsPage = array_slice($items, $offset, $PER_PAGE);

/* === HEADER === */
if ($activeCat !== '') {
  $title = "Noutăți – " . $activeCat . " – CDB Legal";
  $meta_description = "Articole și anunțuri din categoria " . $activeCat . " publicate de CDB Legal.";
}

// Titlu/description pentru paginile >1 (evită duplicatele SEO)
if ($pageNo > 1) {
  $title .= " – Pagina " . $pageNo;
  $meta_description .= " (pagina " . $pageNo . ")";
}

include __DIR__ . '/header.php';
?>

<?php if ($DEBUG): ?>
<div style="background:#111;color:#fafafa;padding:12px; font:14px/1.4 monospace;">
  <strong>[DEBUG]</strong> items totale: <?= (int)$total ?> | pagina curentă: <?= (int)$pageNo ?> / <?= (int)$pages ?><br>
  Dir: <?= htmlspecialchars($POSTS_DIR_PATH) ?><br>
  <?php if ($activeCat !== ''): ?>
    <div>Filtru categorie activ: <em><?= htmlspecialchars($activeCat) ?></em></div>
  <?php endif; ?>
  <?php if ($errors): ?>
    <div style="color:#ffb4b4;margin-top:6px;">
      <strong>Erori detectate:</strong>
      <ul>
        <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Titlu pagină (bara) -->
<section class="pbmit-title-bar-wrapper">
  <div class="container">
    <div class="pbmit-title-bar-content">
      <div class="pbmit-title-bar-content-inner text-center" style="min-height:40px;">
        <h1 class="visually-hidden">
  <?= $activeCat !== '' ? 'Noutăți — ' . htmlspecialchars($activeCat) : 'Noutăți juridice' ?>
</h1>
      </div>
    </div>
  </div>
</section>

<!-- Conținut -->
<div class="page-content blog-grid">

  <section class="section-lg blog-section-home4">
  <style>
  /* ——— Imagine card: rezervă spațiul cu aspect-ratio (16:9) ——— */
.pbmit-featured-wrapper{
  aspect-ratio: 16 / 9;
  width: 100%;
  overflow: hidden;
  border-radius: 6px; /* opțional, dacă vrei colțuri rotunjite */
}
.pbmit-featured-wrapper img{
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  display: block;
}
  /* două rânduri pentru titlu, apoi min 3 rânduri de excerpt (poți ajusta) */
  .pbmit-post-title{min-height:2.8em; line-height:1.4;} /* ~2 rânduri */
  .pbminfotech-box-desc-text{min-height:4.2em; line-height:1.4;} /* ~3 rânduri */

  /* asigură înălțimi egale ale „cardului” */
  .pbmit-blog-style-1 .post-item,
  .pbmit-blog-style-1 .pbminfotech-box-content,
  .pbmit-blog-style-1 .pbmit-box-content-wrapper{
    display:flex; flex-direction:column; height:100%;
  }
  .pbmit-blog-style-1 .pbmit-box-content-wrapper{flex:1;}
  /* — Separator între articole pe mobil — */
.noutati-separator{
  border: 0;
  border-top: 1px solid #e0e0e0; /* gri deschis, elegant */
  width: 85%;
  margin: 25px auto;
  opacity: 0.85;
}
/* — Bandă separator full-bleed pe mobil — */
.noutati-strip{
  height: 20px;
  background: #e6e7e9;          /* gri deschis, vizibil dar discret */
  margin: 24px 0 12px;           /* respiro între articole */
  /* full-bleed: iese din container pe toată lățimea ecranului */
  width: 100vw;
  position: relative;
  left: 50%;
  right: 50%;
  margin-left: -50vw;
  margin-right: -50vw;
}
/* === Pagination minimalistă === */
.pagination{
  gap:8px;
}

.pagination .page-link{
  background:none;
  border:none;
  color:#1a2740;
  font-weight:500;
  padding:.4rem .7rem;
  font-size:16px;
  border-radius:6px;
  transition:color .2s, background .2s;
}

.pagination .page-link:hover{
  color:rgb(184,150,126); /* auriul tău */
  text-decoration:none;
  background:rgba(184,150,126,.1);
}

.pagination .page-item.active .page-link{
  color:#fff;
  background:rgb(184,150,126);
  border:none;
  font-weight:600;
}

.pagination .page-item.disabled .page-link{
  opacity:.4;
}
/* — Mărire spațiu alb deasupra fiecărui articol (între bandă și imagine) — */
@media (max-width: 767.98px) {
  .col-sm-12.col-md-4 {
    margin-top: 15px; /* ajustează 60–100px după gust */
  }

  /* dar nu vrem spațiu suplimentar la primul articol */
  .row > .col-sm-12:first-child {
    margin-top: 0;
  }
}
</style>
    <div class="container">

      <?php if (empty($items)): ?>
        <p>Nu există articole pentru criteriile curente.</p>
      <?php else: ?>
        <div class="row">
<?php
  $backBase   = '/noutati.php';
  $fromQS     = 'p=' . $pageNo . ($activeCat !== '' ? '&cat=' . urlencode($activeCat) : '');
  $fromParam  = $backBase . '?' . $fromQS;
?>
<?php foreach ($itemsPage as $i => $it): ?>
<?php
  // doar pentru primul card din listă (LCP)
  $isFirst = ($i === 0);
  $loadingAttr = $isFirst ? 'eager' : 'lazy';
  $fetchAttr   = $isFirst ? ' fetchpriority="high"' : '';
?>
          <div class="col-sm-12 col-md-4">
            <article class="pbmit-blog-style-1">
              <div class="post-item">
                <div class="pbmit-featured-container">
                  <div class="pbmit-featured-img-wrapper">
                    <div class="pbmit-featured-wrapper">
                      <a href="<?= htmlspecialchars($it['url'] . '?from=' . urlencode($fromParam)) ?>">
<?php
// doar pentru primul articol, imaginea trebuie încărcată prioritar
if ($isFirst): ?>
  <img src="<?= htmlspecialchars($it['img']) ?>"
       srcset="<?= htmlspecialchars($it['img']) ?> 1200w, <?= htmlspecialchars($it['img']) ?> 600w"
       sizes="(max-width: 600px) 100vw, 600px"
       alt="<?= htmlspecialchars($it['title']) ?>"
       class="img-fluid"
       loading="eager"
       fetchpriority="high"
       decoding="async"
       width="1200" height="675"
       style="width:100%;height:auto;object-fit:cover;">
<?php else: ?>
  <img src="<?= htmlspecialchars($it['img']) ?>"
       srcset="<?= htmlspecialchars($it['img']) ?> 1200w, <?= htmlspecialchars($it['img']) ?> 600w"
       sizes="(max-width: 600px) 100vw, 600px"
       alt="<?= htmlspecialchars($it['title']) ?>"
       class="img-fluid"
       loading="lazy"
       decoding="async"
       width="1200" height="675"
       style="width:100%;height:auto;object-fit:cover;">
<?php endif; ?>
                      </a>
                    </div>
                  </div>
                </div>

                <div class="pbminfotech-box-content">
                  <div class="pbmit-meta-container">
                <span class="pbmit-post-date">
  <time datetime="<?= date('Y-m-d', (int)$it['ts']) ?>">
    <?= date('d M Y', (int)$it['ts']) ?>
  </time>
</span>
                    <span class="pbmit-meta-category pbmit-meta-line">
                      <a href="/noutati.php?cat=<?= urlencode($it['cat']) ?>">
                        <?= htmlspecialchars($it['cat']) ?>
                      </a>
                    </span>
                  </div>

                  <div class="pbmit-box-content-wrapper">
                    <h3 class="pbmit-post-title" style="min-height:2.6em;">
                      <a href="<?= htmlspecialchars($it['url'] . '?from=' . urlencode($fromParam)) ?>">
                        <?= htmlspecialchars($it['title']) ?>
                      </a>
                    </h3>

                    <?php if ($it['excerpt'] !== ''): ?>
                      <div class="pbminfotech-box-desc-text">
                        <?= htmlspecialchars($it['excerpt']) ?>
                      </div>
                    <?php endif; ?>

                    <div style="margin-top:10px;">
                   <a href="<?= htmlspecialchars($it['url'] . '?from=' . urlencode($fromParam)) ?>"
   class="pbmit-read-more-link"
   aria-label="Citește mai mult: <?= htmlspecialchars($it['title']) ?>">
  Citește mai mult →
</a>
                    </div>
                  </div>
                </div>

              </div>
                  </article>
       <div class="noutati-strip d-md-none" aria-hidden="true"></div>
</div>
          <?php endforeach; ?>
        </div>

        <!-- Paginare -->
        <?php if ($pages > 1): ?>
          <div class="row">
            <div class="col-12">
              <nav aria-label="pagination" style="margin-top:24px">
                <ul class="pagination justify-content-center">
                  <?php
                  // păstrăm ?cat= în link-urile de paginare
                  $catQ = $activeCat !== '' ? '&cat=' . urlencode($activeCat) : '';
                  for ($p = 1; $p <= $pages; $p++): ?>
                    <li class="page-item <?= ($p == $pageNo ? 'active' : '') ?>">
                      <a class="page-link" href="/noutati.php?p=<?= (int)$p . $catQ ?>"><?= (int)$p ?></a>
                    </li>
                  <?php endfor; ?>
                </ul>
              </nav>
            </div>
          </div>
        <?php endif; ?>

      <?php endif; ?>
    </div>
  </section>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    {
      "@type": "ListItem",
      "position": 1,
      "name": "Acasă",
      "item": "https://www.cdb-legal.ro/"
    },
    {
      "@type": "ListItem",
      "position": 2,
      "name": "Noutăți",
      "item": "https://www.cdb-legal.ro/noutati.php"
    }
  ]
}
</script>

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"ItemList",
  "itemListElement": [
    <?php
      $els = [];
      foreach ($itemsPage as $idx => $it) {
        $els[] = json_encode([
          '@type'    => 'ListItem',
          'position' => $offset + $idx + 1,
          'url'      => $it['url']
        ], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
      }
      echo implode(",", $els);
    ?>
  ]
}
</script>
</div>

<?php include __DIR__ . '/footer.php'; ?>