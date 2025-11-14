
<!doctype html>
<?php
// Fallback pentru $url ca să nu mai apară Notice și să nu strice link-urile
if (!isset($url) || $url === '') {
  $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
  $url = ($isHttps ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
}
?>
<html class="no-js" lang="ro">
  <head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-CN9693MCT3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-CN9693MCT3');
    </script>

    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
<?php
// === SEO defaults ===
$BASE_URL          = 'https://cdb-legal.ro';
$SITE_NAME         = 'Cărămidariu Druță Bunu SCA';
$ORG_LEGAL_NAME    = 'Cărămidariu Druță Bunu Societate Civilă de Avocați';
$DEFAULT_DESC      = 'Societate civilă de avocați din Timișoara – drept civil, penal, afaceri și administrativ.';
if (empty($title))            $title = $SITE_NAME;
if (empty($meta_description)) $meta_description = $DEFAULT_DESC;
if (empty($meta_image))       $meta_image = '/logo.jpeg'; // 1200×630 recomandat
if (empty($page_type))        $page_type = 'website';
if (empty($canonical))        $canonical = $BASE_URL . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (strpos($meta_image,'http') !== 0) $meta_image = rtrim($BASE_URL,'/') . $meta_image;
?>
<title><?= htmlspecialchars($title) ?></title>
<meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
<link rel="canonical" href="<?= htmlspecialchars($canonical) ?>"><?php
// === SEO: rel=prev / rel=next pentru paginarea din noutati ===
if (isset($page) && $page === 'noutati' && isset($pages) && $pages > 1) {
  $base = '/noutati.php';
  $catQ = isset($activeCat) && $activeCat !== '' ? '&cat=' . urlencode($activeCat) : '';

  // canonical personalizat pentru paginile >1
  echo '<link rel="canonical" href="' . htmlspecialchars($base . ($pageNo > 1 ? '?p=' . $pageNo . $catQ : ($catQ ? '?' . ltrim($catQ, '&') : ''))) . '">' . "\n";

  if ($pageNo > 1) {
    $prevUrl = $base . ($pageNo - 1 > 1 ? '?p=' . ($pageNo - 1) . $catQ : ($catQ ? '?' . ltrim($catQ, '&') : ''));
    echo '<link rel="prev" href="' . htmlspecialchars($prevUrl) . '">' . "\n";
  }
  if ($pageNo < $pages) {
    echo '<link rel="next" href="' . htmlspecialchars($base . '?p=' . ($pageNo + 1) . $catQ) . '">' . "\n";
  }
}
?>
<meta name="robots" content="index,follow">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


<!-- Open Graph -->
<meta property="og:type" content="<?= $page_type === 'article' ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= htmlspecialchars($SITE_NAME) ?>">
<meta property="og:title" content="<?= htmlspecialchars($title) ?>">
<meta property="og:description" content="<?= htmlspecialchars($meta_description) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonical) ?>">
<meta property="og:image" content="<?= htmlspecialchars($meta_image) ?>">
<meta property="og:locale" content="ro_RO">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($title) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($meta_description) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($meta_image) ?>">

<!-- Schema.org -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LegalService",
  "name": "<?= addslashes($SITE_NAME) ?>",
  "legalName": "<?= addslashes($ORG_LEGAL_NAME) ?>",
  "url": "<?= $BASE_URL ?>",
  "logo": "<?= rtrim($BASE_URL,'/') ?>/logo/CDB_Logo_Transparent.png",
  "image": "<?= rtrim($BASE_URL,'/') ?>/logo/CDB_Footer_Logo.svg",
  "email": "office@cdb-legal.ro",
  "telephone": "+40 722 873 173",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "B-dul Take Ionescu nr. 41, ap. 1 parter",
    "addressLocality": "Timișoara",
    "postalCode": "RO-300066",
    "addressCountry": "RO"
  },
  "areaServed": "Timișoara",
  "sameAs": [
    "https://www.facebook.com/cdblegal",
    "https://www.linkedin.com/company/cdb-legal"
  ]
}
</script>

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="/images/favicon.svg">

    <!-- CSS (root-relative) -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/fontawesome.css">
    <link rel="stylesheet" href="/css/flaticon.css">
    <link rel="stylesheet" href="/css/pbminfotech-base-icons.css">
    <link rel="stylesheet" href="/css/themify-icons.css">
    <link rel="stylesheet" href="/css/swiper.min.css">
    <link rel="stylesheet" href="/css/magnific-popup.css">
    <link rel="stylesheet" href="/css/aos.css">
    <link rel="stylesheet" href="/css/shortcode.css">
    <link rel="stylesheet" href="/css/base.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/responsive.css">
  <?php if (isset($page) && $page === 'acasa'): ?>
  <link rel="stylesheet" type="text/css" href="/revolution/rs6.css">
<?php endif; ?>
    <!-- Header layout fixes (doar aici, fără să atingi restul) -->
    
    <style>
      /* containerul mare devine ancoră pt. cutia din dreapta */
      .site-header-menu .container > .row > .col-md-12 > .d-flex{
        position: relative;
      }

      /* Desktop (>=1200px): meniu pe un singur rând, fără wrap; rezervăm spațiu pt. dreapta */
      @media (min-width:1200px){
        .site-header .main-menu .navigation{
          display:flex; flex-wrap:nowrap; align-items:center; white-space:nowrap;
        }
        .site-header .main-menu .navigation > li{ float:none; flex:0 0 auto; }
        .site-header .site-navigation{ width:100%; min-width:0; padding-right:360px; }

        .site-header .pbmit-right-box{
          position:absolute; right:0; top:50%; transform:translateY(-50%);
          margin-left:0; z-index:3;
        }
      }

      /* Finisaje zona critică 1350–1200px: strângem marginile gradual */
      @media (min-width:1200px) and (max-width:1350px){
        .site-header .site-navigation ul.navigation > li > a{ margin:0 14px !important; }
        .site-header .site-navigation{ padding-right:340px; }
      }

     /* === Aliniază butonul hamburger complet la dreapta === */
@media (max-width:1199.98px){
  .site-header .navbar-header {
    margin-left: auto;       /* împinge-l în dreapta */
    display: flex;
    justify-content: flex-end;
  }

  .site-header .navbar-toggler {
    margin: 0;               /* elimină eventualele margini reziduale */
    padding: 8px;
    border: none;
    background: transparent;
  }

  /* iconița (cele trei linii) — mai vizibilă și centrată vertical */
  .site-header .navbar-toggler i {
    font-size: 24px;
    line-height: 1;
    display: inline-block;
  }
}
 /* === Thumbs/grilă Noutăți: toate la același raport 16:9 === */
.pbmit-featured-wrapper{
  aspect-ratio: 16 / 9;
  width: 100%;
  overflow: hidden;
  border-radius: 8px;
}
.pbmit-featured-wrapper img{
  width: 100%;
  height: 100% !important;
  object-fit: cover;
  object-position: center;
  display: block;
}


    </style>
    <style>
      .visually-hidden{
        position:absolute!important;
        width:1px!important;height:1px!important;
        padding:0!important;margin:-1px!important;overflow:hidden!important;
        clip:rect(0,0,0,0)!important;white-space:nowrap!important;border:0!important;
      }
    </style>
    
<?php if (PHP_SAPI === 'cli-server'): ?>
    <script>
      (() => {
        let lastSeen = null;
        const pollIntervalMs = 1500;

        const reload = () => {
          if (document.hidden) {
            const onVisible = () => {
              document.removeEventListener('visibilitychange', onVisible);
              window.location.reload();
            };
            document.addEventListener('visibilitychange', onVisible);
          } else {
            window.location.reload();
          }
        };

        const poll = async () => {
          try {
            const res = await fetch(`/livereload.php?_=${Date.now()}`, { cache: 'no-store' });
            if (!res.ok) {
              throw new Error(`Status ${res.status}`);
            }
            const data = await res.json();
            if (typeof data.timestamp === 'number') {
              if (lastSeen === null) {
                lastSeen = data.timestamp;
              } else if (data.timestamp > lastSeen) {
                reload();
                return;
              }
            }
          } catch (err) {
            console.warn('Live reload: polling failed', err);
          }
          window.setTimeout(poll, pollIntervalMs);
        };

        poll();
      })();
    </script>
<?php endif; ?>
  </head>
  <body>
    <!-- page wrapper -->
    <div class="page-wrapper <? if($page=="acasa") echo ' pbmit-bg-color-blackish';?> ">
      <!-- Header Main Area -->
      <header class="site-header header-style-2">
        <div class="site-header-menu">
          <div class="container">
            <div class="row">
              <div class="col-md-12 p-0">
                <div class="d-flex justify-content-between align-items-center">
                  <div class="d-flex justify-content-between align-items-center header-content">
                    <!-- Logo -->
                    <div class="site-branding">
                      <h1 class="site-title">
                        <a href="<?=$url?>/">
                          <img class="logo-img" src="/logo/CDB_Logo_Transparent.png"
     alt="Cărămidariu Druță Bunu SCA – Societate civilă de avocați din Timișoara">
                        </a>
                      </h1>
                    </div>

                    <!-- Nav -->
                    <div class="site-navigation">
                      <!-- schimbat în XL ca să țină layout-ul pe desktop -->
                      <nav class="main-menu navbar-expand-xl navbar-light">
                        <div class="navbar-header">
                          <button class="navbar-toggler" type="button" aria-controls="pbmit-menu" aria-expanded="false" aria-label="Deschide meniul">
                            <i class="pbmit-base-icon-menu-1"></i>
                          </button>
                        </div>
                        <div class="pbmit-mobile-menu-bg"></div>
                        <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                          <div class="pbmit-menu-wrap">
                            <span class="closepanel"><i class="pbmit-base-icon-close-circular-button-symbol"></i></span>
                   <ul class="navigation clearfix">
  <li <?= (isset($page)&&$page=="acasa") ? 'class="active"' : '' ?>>
    <a href="<?=$url?>/">Acasă</a>
  </li>

  <li <?= (isset($page)&&$page=="despre-noi") ? 'class="active"' : '' ?>>
    <a href="<?=$url?>/index.php?page=despre-noi">Despre noi</a>
  </li>

  <li <?= (isset($page)&&$page=="noutati") ? 'class="active"' : '' ?>>
    <a href="<?=$url?>/noutati.php">Noutăți</a>
  </li>

  <!-- SPECIALIZĂRI (cu submeniuri optimizate SEO) -->
  <!-- SPECIALIZĂRI (meniu complet, 1 nivel, în ordinea cerută) -->
  <?php
    $isSpec = isset($page) && in_array($page, array(
      'dreptul-afacerilor',
      'dreptul-civil',
      'dreptul-penal',
      'dreptul-administrativ',
      'dreptul-fiscal',
      'dreptul-muncii',
      'asigurari-sociale',
      'drept-contraventional',
      'gdpr'
    ));
  ?>
<li class="dropdown <?= $isSpec ? 'active' : '' ?>">
  <a href="#">Specializări</a>
  <ul>
    <li><a href="<?=$url?>/index.php?page=dreptul-afacerilor">Dreptul afacerilor</a></li>
    <li><a href="<?=$url?>/index.php?page=dreptul-civil">Dreptul civil</a></li>
    <li><a href="<?=$url?>/index.php?page=dreptul-penal">Dreptul penal</a></li>
    <li><a href="<?=$url?>/index.php?page=dreptul-administrativ">Dreptul administrativ</a></li>
<li><a href="<?=$url?>/index.php?page=dreptul-fiscal">Drept fiscal</a></li>
    <li><a href="<?=$url?>/index.php?page=dreptul-muncii">Dreptul muncii</a></li>
    <li><a href="<?=$url?>/index.php?page=asigurari-sociale">Asigurări sociale</a></li>
    <li><a href="<?=$url?>/index.php?page=drept-contraventional">Drept contravențional</a></li>
    <li><a href="<?=$url?>/index.php?page=gdpr">Protecția datelor (GDPR)</a></li>
  </ul>
</li>

  <!-- Avocați -->
  <li class="dropdown <?= (isset($page) && strpos($page,'av-')===0) ? 'active' : '' ?>">
    <a href="#">Avocați</a>
    <ul>
      <li><a href="<?=$url?>/index.php?page=av-dr-dan-adrian-caramidariu">Av. dr. Dan-Adrian CĂRĂMIDARIU</a></li>
      <li><a href="<?=$url?>/index.php?page=av-dr-maximilian-andrei-druta">Av. dr. Maximilian-Andrei DRUȚĂ</a></li>
      <li><a href="<?=$url?>/index.php?page=av-mihai-bunu">Av. Mihai BUNU</a></li>
     <li><a href="<?=$url?>/index.php?page=av-dr-alexandra-bob">Av. dr. Alexandra BOB</a></li>
      <li><a href="<?=$url?>/index.php?page=av-dorian-faur">Av. Dorian FAUR</a></li>
    </ul>
  </li>

  <li <?= (isset($page)&&$page=="publicatii") ? 'class="active"' : '' ?>>
    <a href="<?=$url?>/index.php?page=publicatii">Publicații</a>
  </li>

  <li <?= (isset($page)&&$page=="contact") ? 'class="active"' : '' ?>>
    <a href="<?=$url?>/index.php?page=contact">Contact</a>
  </li>
</ul>
                          </div>
                        </div>
                      </nav>
                    </div>
                  </div>

                  <!-- Dreapta: butoane -->
                  <div class="pbmit-right-box">
                    <div class="menu-right-box d-flex align-items-center">
                      <div class="pbmit-header-header-button">
                        <a href="https://www.facebook.com/cdblegal" target="_blank" rel="noopener" class="pbmit-btn pbmit-btn-global" aria-label="Facebook">
                          <span class="pbmit-header-button-text-1"><i class="fa fa-facebook"></i></span>
                        </a>
                      </div>
                      <div class="pbmit-header-header-button">
                        <a href="https://www.linkedin.com/company/cdb-legal" target="_blank" rel="noopener" class="pbmit-btn pbmit-btn-global" aria-label="LinkedIn">
                          <span class="pbmit-header-button-text-1"><i class="fa fa-linkedin"></i></span>
                        </a>
                      </div>
                    </div>
                  </div>
                  <!-- /dreapta -->
                </div>
              </div>
            </div>
          </div>
        </div>
      </header>
