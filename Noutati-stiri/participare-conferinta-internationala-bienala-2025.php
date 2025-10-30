<?php
@ini_set('display_errors', 1);
@error_reporting(E_ALL);

/* === META / JSON === */
$page  = "noutati";
$slug  = pathinfo(__FILE__, PATHINFO_FILENAME);
$json  = __DIR__ . '/' . $slug . '.json';

$meta = array(
  'title'    => 'Participare la Conferința internațională bienală „Sistemul juridic între stabilitate și reformă” – Ediția a XVI-a',
  'category' => 'Evenimente',
  'date'     => '2025-10-26',
  'excerpt'  => 'Trei dintre membrii echipei Cărămidariu Druță Bunu SCA au participat la conferința organizată la Universitatea din Craiova, ediția a XVI-a, abordând teme actuale din dreptul societăților și analiza economică a dreptului.',
  'image'    => '/photos/photos-noutati/2025-10-conferinta.webp'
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
$date = strtoupper(date('M . d . Y', $ts));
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
.single-news-hero{width:100%;overflow:hidden;background:#f3f3f3;border-radius:6px;}
.single-news-hero img{width:100%;height:auto;object-fit:contain;display:block;}

.single-news{max-width:1140px;margin:40px auto 80px;padding:0 24px;}
.single-news .meta{display:flex;gap:12px;align-items:center;margin:18px 0 12px;font-size:13px;letter-spacing:.08em;text-transform:uppercase;opacity:.85;}
.single-news h1{font-size:clamp(28px,4vw,44px);line-height:1.18;margin:.2em 0 .4em;font-weight:500;}
.single-news p{font-size:18px;line-height:1.7;margin:16px 0;}
.single-news ul{font-size:18px;line-height:1.7;margin:16px 0 16px 24px;}
.single-news strong{font-weight:600;}
.single-news em{font-style:italic;}
.single-news .back{display:inline-block;margin-top:28px;text-decoration:none;}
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
.single-news .pbmit-meta-container .pbmit-meta-category a:hover{text-decoration:underline;}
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
  <div class="single-news-hero pbmit-animation-style1" style="text-align:center; background:transparent;">
    <div class="pbmit-animation-style1-inner" style="display:inline-block; width:100%; max-width:1140px;">
      <img
        src="<?php echo htmlspecialchars($meta['image']); ?>"
        alt="Participare la Conferința internațională bienală «Sistemul juridic între stabilitate și reformă» – Ediția a XVI-a"
        class="img-fluid"
        style="display:block; width:100%; height:auto; object-fit:contain;"
        onerror="this.onerror=null;this.src='/logo.jpeg';"
      >
    </div>
  </div>

  <div class="pbmit-meta-container single-meta">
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

  <p>Trei dintre membrii echipei <strong>Cărămidariu Druță Bunu SCA</strong> au participat la <em>Conferința internațională bienală „Sistemul juridic între stabilitate și reformă”</em>, ediția a XVI-a, desfășurată la <strong>Universitatea din Craiova</strong> în data de <strong>24 octombrie 2025</strong>. Evenimentul, organizat de <strong>Facultatea de Drept a Universității din Craiova</strong>, în colaborare cu <strong>Facultatea de Drept a Universității de Vest din Timișoara</strong> și <strong>Wolters Kluwer România</strong>, a reunit profesioniști ai dreptului și cadre universitare într-un cadru de reflecție asupra direcțiilor de dezvoltare ale sistemului juridic românesc.</p>

<p>În cadrul secțiunii dedicate <strong>Dreptului societăților</strong> – <em>„35 de ani de aplicare a Legii nr. 31/1990: bilanț și perspective”</em>, a fost susținută următoarea intervenție:</p>

<ul style="list-style-type: disc; margin-left: 20px;">
  <li>
    <strong>Av. dr. Dan-Adrian Cărămidariu</strong> a abordat tema 
    <em>„Despre excluderea asociatului din societatea cu răspundere limitată din perspectiva analizei economice a dreptului. 
    Scurtă notă la Decizia nr. 733/2022 a Curții de Apel Timișoara”</em>, oferind o analiză critică asupra raționamentelor 
    economico-juridice care pot fundamenta excluderea asociatului și asupra echilibrului dintre libertatea contractuală 
    și eficiența economică în dreptul societar.
  </li>
</ul>

<p>În cadrul secțiunii dedicate <strong>Dreptului civil</strong> au fost susținute următoarele intervenții:</p>

<ul style="list-style-type: disc; margin-left: 20px;">
  <li>
    <strong>Av. dr. Maximilian-Andrei Druță</strong> a susținut prezentarea 
    <em>„(In)stabilitățile reparării prejudiciilor cauzate ca urmare a încheierii actelor juridice cu consimțământul viciat”</em>, 
    în care a examinat soluțiile jurisprudențiale recente și implicațiile teoretice privind stabilitatea efectelor actelor 
    juridice afectate de vicii de consimțământ.
  </li>
  <li>
  
    <strong>Av. dr. Alexandra Bob</strong>, împreună cu <strong>lect. univ. dr. Codruța Guzei-Mangu</strong>, a prezentat 
    comunicarea <em>„Ordinul de protecție vs. ordinul de protecție extins: reguli și proceduri”</em>, analizând diferențele 
    de regim juridic, mecanismele de aplicare și impactul noilor modificări legislative asupra protecției efective a 
    persoanelor vulnerabile.
  </li>
</ul>

<p>Participarea lor confirmă interesul constant pentru cercetarea aplicată și dialogul științific în domeniul dreptului, 
în linie cu preocuparea pentru claritate teoretică și relevanță practică în analiza instituțiilor juridice contemporane.</p>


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