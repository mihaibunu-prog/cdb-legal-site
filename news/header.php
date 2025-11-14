<!doctype html>
<html class="no-js" lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="x-ua-compatible" content="ie=edge">
      <title><?=$title?></title>
      <meta name="robots" content="noindex, follow">
      <meta name="description" content="">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Favicon -->
      <link rel="shortcut icon" type="image/x-icon" href="images/favicon.svg">
      <!-- CSS
         ============================================ -->
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="css/bootstrap.min.css">
      <!-- Fontawesome -->
      <link rel="stylesheet" href="css/fontawesome.css">
      <!-- Flaticon -->
      <link rel="stylesheet" href="css/flaticon.css">
      <!-- optico Icons -->
      <link rel="stylesheet" href="css/pbminfotech-base-icons.css">
      <!-- Themify Icons -->
      <link rel="stylesheet" href="css/themify-icons.css">
      <!-- Slick -->
      <link rel="stylesheet" href="css/swiper.min.css">
      <!-- Magnific -->
      <link rel="stylesheet" href="css/magnific-popup.css">
      <!-- AOS -->
      <link rel="stylesheet" href="css/aos.css">
      <!-- Shortcode CSS -->
      <link rel="stylesheet" href="css/shortcode.css">
      <!-- Base CSS -->
      <link rel="stylesheet" href="css/base.css">
      <!-- Style CSS -->
      <link rel="stylesheet" href="css/style.css">
      <!-- Responsive CSS -->
      <link rel="stylesheet" href="css/responsive.css">
      <!-- REVOLUTION STYLE SHEETS -->
      <link rel="stylesheet" type="text/css" href="revolution/rs6.css">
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
                              <div class="site-branding">
                                 <h1 class="site-title">
                                    <a href="<?=$url?>/">
                                       <img class="logo-img" src="logo/CDB_Logo_Transparent.png" alt="Cărămidariu Druță">
                                    </a>
                                 </h1>
                              </div>
                              <div class="site-navigation">
                                 <nav class="main-menu navbar-expand-xl navbar-light">
                                    <div class="navbar-header">
                                       <!-- Toggle Button --> 
                                       <button class="navbar-toggler" type="button">
                                          <i class="pbmit-base-icon-menu-1"></i>
                                       </button>
                                    </div>
                                    <div class="pbmit-mobile-menu-bg"></div>
                                    <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                                       <div class="pbmit-menu-wrap">
											<span class="closepanel">
												<i class="pbmit-base-icon-close-circular-button-symbol"></i>
											</span>
											<ul class="navigation clearfix">
												<li <? if($page=="acasa") echo 'class="active"';?>>
													<a href="<?=$url?>/">Acasă</a>
												</li>
												<li <? if($page=="despre-noi") echo 'class="active"';?> > <a href="<?=$url?>/index.php?page=despre-noi">Despre noi</a></li>
												<li class="dropdown <? if($page=="dreptul-afacerilor" || $page=="dreptul-civil" || $page=="dreptul-administrativ") echo 'class="active"';?>">
													<a href="#">Specializări</a>
													<ul>
														<li><a href="<?=$url?>/index.php?page=dreptul-afacerilor">Dreptul afacerilor</a></li>
														<li><a href="<?=$url?>/index.php?page=dreptul-civil">Dreptul civil</a></li>
														<li><a href="<?=$url?>/index.php?page=dreptul-administrativ">Dreptul administrativ</a></li>
														<li><a href="<?=$url?>/index.php?page=dreptul-penal">Dreptul penal</a></li>
													</ul>
												</li>
												<li class="dropdown <? if($page=="av-dr-dan-adrian-caramidariu" || $page=="av-dr-maximilian-andrei-druta") echo 'class="active"';?> ">
													<a href="#">Avocați</a>
													<ul>
														<li><a href="<?=$url?>/index.php?page=av-dr-dan-adrian-caramidariu">Av. dr. Dan-Adrian CĂRĂMIDARIU</a></li>
														<li><a href="<?=$url?>/index.php?page=av-dr-maximilian-andrei-druta">Av. dr. Maximilian-Andrei DRUȚĂ</a></li>
														<li><a href="<?=$url?>/index.php?page=av-mihai-bunu">Av. Mihai BUNU</a></li>
														<li><a href="<?=$url?>/index.php?page=av-dorian-faur">Av. Dorian FAUR</a></li>
													</ul>
												</li>
												<li <? if($page=="publicatii") echo 'class="active"';?>> 
													<a href="<?=$url?>/index.php?page=publicatii">Publicații</a>
												</li>
												<li <? if($page=="contact") echo 'class="active"';?>><a href="<?=$url?>/index.php?page=contact">Contact</a></li>
											</ul>
                                       </div>
                                    </div>
                                 </nav>
                              </div>
                           </div>
                           <div class="pbmit-right-box">
                              <div class="menu-right-box d-flex align-items-center">
                                 <div class="pbmit-header-header-button">
                                    <a href="https://www.facebook.com/cdblegal" target="_blank" class=" pbmit-btn pbmit-btn-global">
                                       <span class="pbmit-header-button-text-1"><i class="fa fa-facebook"></i></span>				
                                    </a>
                                 </div>
                                 <div class="pbmit-header-header-button">
                                    <a href="https://www.linkedin.com/company/cdb-legal" target="_blank" rel="noopener" class=" pbmit-btn pbmit-btn-global">
                                       <span class="pbmit-header-button-text-1"><i class="fa fa-linkedin"></i></span>				
                                    </a>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
