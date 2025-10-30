<?php
@ini_set('display_errors', 1);
@error_reporting(E_ALL);

/* === META / JSON === */
$page  = "noutati";
$slug  = pathinfo(__FILE__, PATHINFO_FILENAME);
$json  = __DIR__ . '/' . $slug . '.json';

$meta = array(
  'title'    => 'Un an de la înființare - Cărămidariu Druță Bunu SCA',
  'category' => 'Echipă',
  'date'     => '2024-07-02',
  'excerpt'  => 'Societatea civilă profesională de avocați Cărămidariu Druță Bunu sărbătorește un an de la înființare!',
  'image'    => '/photos/photos-noutati/logo-cdb.webp'
);

if (is_file($json)) {
  $raw = @file_get_contents($json);
  $j   = json_decode($raw, true);
  if (is_array($j)) {
    foreach ($j as $k => $v) {
      if ($v !== null && $v !== '') { $meta[$k] = $v; }
    }
  }
}

$title            = $meta['title'] . " – CDB Legal";
$meta_description = $meta['excerpt'];

/* === HEADER (NEATINS) === */
// === SEO general: canonical, OG/Twitter image, page type ===
$BASE_URL = 'https://cdb-legal.ro';

// Dacă lipsește imaginea din JSON, încarcă automat una pe baza slug-ului
if (empty($meta['image'])) {
  $possibleLocal = '/photos/photos-noutati/' . $slug . '.webp';
  if (is_file($_SERVER['DOCUMENT_ROOT'] . $possibleLocal)) {
    $meta['image'] = $possibleLocal;
  } else {
    $meta['image'] = '/logo.jpeg'; // fallback
  }
}

// Transformă imaginea relativă în link absolut (pentru OG și Twitter)
$meta_image = (strpos($meta['image'], 'http') === 0)
  ? $meta['image']
  : rtrim($BASE_URL, '/') . $meta['image'];

// Canonical și tipul paginii (folosite de header.php)
$canonical = $BASE_URL . '/Noutati-stiri/' . $slug . '.php';
$page_type = 'article';

// Asigură titlul și meta description (redundanță sigură)
$title            = $meta['title'] . " – CDB Legal";
$meta_description = $meta['excerpt'];

// Include header-ul (ACUM, în PHP)
include dirname(__DIR__) . '/header.php';
?>

<!-- Patch local pentru logo (fără să modificăm header.php) -->
<script>
(function(){
  try{
    var img = document.querySelector('.site-branding .logo-img');
    if(!img) return;
    var bad = img.getAttribute('src') || '';
    if (bad.indexOf('/Noutati-stiri/') !== -1 || bad.charAt(0) !== '/') {
      img.setAttribute('src', '/logo/CDB_Logo_Transparent.png');
    }
  }catch(e){}
})();
</script>
<?php
$ts   = strtotime($meta['date']);
if ($ts === false) $ts = time();
$date = strtoupper(date('M . d . Y', $ts)); // va afișa: JUL . 02 . 2024
?>
<?php
// === Back link din lista Noutăți (?from=/noutati.php?p=2&cat=...) ===
$backTo = '/noutati.php';
if (!empty($_GET['from'])) {
  $candidate = $_GET['from'];

  // Acceptăm DOAR întoarcere spre /noutati.php (cu p=..., cat=...)
  $u = parse_url($candidate);
  if (isset($u['path']) && strpos($u['path'], '/noutati.php') === 0) {
    $qs = isset($u['query']) ? $u['query'] : '';
    $backTo = '/noutati.php' . ($qs ? '?' . $qs : '');
  }
}
?>
<style>
/* ==== SCOPED DOAR PE PAGINA ARTICOLULUI ==== */
.single-news-hero{width:100%;overflow:hidden;background:#f3f3f3;border-radius:6px;}
.single-news-hero img{width:100%;height:auto;object-fit:contain;display:block;}

.single-news{max-width:1140px;margin:40px auto 80px;padding:0 24px;}
.single-news .meta{display:flex;gap:12px;align-items:center;margin:18px 0 12px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;opacity:.85;}
.single-news .meta .sep{margin:0 .6em;opacity:.9;}
.single-news .meta .cat a{color:inherit;text-decoration:none;}
.single-news .meta .cat a:hover{text-decoration:underline;}
.single-news h1{font-size:clamp(28px,4vw,44px);line-height:1.18;margin:.2em 0 .4em;font-weight:500;letter-spacing:-.01em;}
.single-news .lead{font-size:clamp(16px,2vw,18px);line-height:1.6;opacity:.95;margin-bottom:18px;}
.single-news p{font-size:18px;line-height:1.7;margin:16px 0;}
.single-news h2{font-size:clamp(22px,2.6vw,28px);margin:1.2em 0 .5em;font-weight:600;}
.single-news .back{display:inline-block;margin-top:28px;text-decoration:none;}
.pbmit-title-bar-wrapper + .single-news{margin-top:24px;}
/* META din articol: identic cu lista de noutăți */
.single-news .pbmit-meta-container{
  display:flex;
  align-items:center;
  gap:0;
  margin:26px 0 14px;
}
.single-news .pbmit-meta-container .pbmit-meta-line{
  font-size:13px;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:rgb(184,150,126);
  opacity:.95;
}
.single-news .pbmit-meta-container .pbmit-meta-category.pbmit-meta-line::before{
  content:"—";
  margin:0 .6em;
}
.single-news .pbmit-meta-container .pbmit-meta-category a{
  color:rgb(184,150,126);
  text-decoration:none;
}
.single-news .pbmit-meta-container .pbmit-meta-category a:hover{
  text-decoration:underline;
}
</style>

<section class="pbmit-title-bar-wrapper">
  <div class="container">
    <div class="pbmit-title-bar-content">
      <div class="pbmit-title-bar-content-inner text-center" style="min-height:40px;">
        <h1 class="pbmit-title" style="margin:0;padding:12px 0;"></h1>
      </div>
    </div>
  </div>
</section>

<div class="single-news">
  <div class="pbmit-animation-style1" style="text-align:center; margin: 12px 0 32px;">
    <img
      src="<?php echo htmlspecialchars($meta['image']); ?>"
      alt="Un an de la înființare - Cărămidariu Druță Bunu SCA"
      class="img-fluid"

      onerror="this.onerror=null;this.src='/logo.jpeg';"
    >
  </div>  <div class="pbmit-meta-container single-meta">
    <span class="pbmit-date-wrapper pbmit-meta-line">
      <span class="pbmit-post-date"><?= htmlspecialchars($date) ?></span>
    </span>
    <span class="pbmit-meta-category pbmit-meta-line">
      <a href="/noutati.php?cat=<?= urlencode($meta['category']) ?>">
        <?= htmlspecialchars($meta['category']) ?>
      </a>
    </span>
  </div>

  <h1><?php echo htmlspecialchars($meta['title']); ?></h1>


  <p>Plin de provocări, anul acesta ne-a oferit în permanență șansa de a ne dedica clienților noștri, prin servicii juridice de cea mai înaltă calitate, reflectate în succese pe măsură. A fost un an în care ne-am transformat din Cărămidariu Druță SCA în Cărămidariu Druță Bunu SCA, urmare a extinderii echipei, prin cooptarea domnului av. <strong>Mihai Bunu</strong> în calitate de avocat asociat și a doamnei av. stagiar <strong>Anisia Coroamă</strong> în calitate de avocat colaborator.</p>

  <p>Ne bucurăm să îi avem pe amândoi alături! Am arătat în acest an că argumente solide, construite logic și temeinic, pot oferi soluții pentru probleme juridice dintre cele mai dificile. Nu putem să promitem decât că vom continua să oferim servicii cel puțin de aceeași calitate, respectiv că ne vom extinde echipa cu profesioniști de primă clasă, astfel încât să ne consolidăm poziția pe piața avocaturii din vestul României.</p>

  <p>Ne bucurăm, de asemenea, să anunțăm că, la un an de la înființare, ne mutăm într-un spațiu nou, amenajat la cele mai înalte standarde, corespunzând creșterii constante de care ne-am bucurat într-un timp atât de scurt.</p>

  <a class="back" href="<?= htmlspecialchars($backTo) ?>">← Înapoi la Noutăți</a>
</div>
<?php
// === Normalizări pentru JSON-LD ===
$BASE_URL   = 'https://cdb-legal.ro';
$canonical  = $BASE_URL . '/Noutati-stiri/' . $slug . '.php';

// imagine absolută
$imgAbs = $meta['image'];
if (strpos($imgAbs, 'http') !== 0) {
  $imgAbs = rtrim($BASE_URL, '/') . $imgAbs;
}

// date ISO 8601 cu fus (Europe/Bucharest)
date_default_timezone_set('Europe/Bucharest');
$tsPub        = strtotime($meta['date'] . ' 00:00:00');
$isoPublished = date('c', $tsPub);
// dacă vrei, poți folosi ultima modificare a fișierului ca dateModified
$isoModified  = date('c', @filemtime(__FILE__) ?: $tsPub);
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "headline": <?= json_encode($meta['title'], JSON_UNESCAPED_UNICODE) ?>,
  "description": <?= json_encode($meta['excerpt'], JSON_UNESCAPED_UNICODE) ?>,
  "image": <?= json_encode($imgAbs, JSON_UNESCAPED_SLASHES) ?>,
  "inLanguage": "ro-RO",
  "articleSection": <?= json_encode($meta['category'], JSON_UNESCAPED_UNICODE) ?>,
  "isAccessibleForFree": true,
  "author": {
    "@type": "Organization",
    "name": "CDB Legal",
    "url": "https://cdb-legal.ro"
  },
  "publisher": {
    "@type": "Organization",
    "name": "CDB Legal",
    "logo": {
      "@type": "ImageObject",
      "url": "https://cdb-legal.ro/logo/CDB_Logo_Transparent.png"
    }
  },
  "datePublished": "<?= $isoPublished ?>",
  "dateModified": "<?= $isoModified ?>",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": <?= json_encode($canonical, JSON_UNESCAPED_SLASHES) ?>
  },
  "url": <?= json_encode($canonical, JSON_UNESCAPED_SLASHES) ?>
}
</script>
<?php include dirname(__DIR__) . '/footer.php'; ?>