<!-- footer -->
<footer class="footer site-footer">
  <div class="footer-wrap pbmit-footer-big-area">
    <div class="container">
      <div class="row">
        <div class="col-md-12">
          <div class="pbmit-footer-logo">
            <img src="/logo/CDB_Footer_Logo.svg"
                 alt="Cărămidariu Druță - Societate profesională" loading="lazy">
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="pbmit-footer-widget-area">
    <div class="container">
      <div class="row">

        <div class="col-md-6 col-lg-2">
          <div class="widget pbmit">
            <h2 class="widget-title">Meniu</h2>
            <div class="textwidget">
              <ul>
                <li><a href="/">Acasă</a></li>
                <li><a href="/index.php?page=despre-noi">Despre noi</a></li>
                <li><a href="/index.php?page=contact">Contact</a></li>
              </ul>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="pbmit-two-widget">
            <div class="widget">
              <h3 class="widget-title">Specializări</h3>
              <div class="textwidget">
                <ul>
                  <li><a href="/index.php?page=dreptul-afacerilor">Dreptul afacerilor</a></li>
                  <li><a href="/index.php?page=dreptul-civil">Dreptul civil</a></li>
                  <li><a href="/index.php?page=dreptul-administrativ">Dreptul administrativ</a></li>
                  <li><a href="/index.php?page=dreptul-penal">Dreptul penal</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-3">
          <div class="widget">
            <h3 class="widget-title">Contact</h3>
            <div class="pbmit-contact-widget-lines">
              <div class="pbmit-contact-widget-line widget-address">
                <a href="mailto:office@cdb-legal.ro">office@cdb-legal.ro</a>
              </div>
              <div class="pbmit-contact-widget-line widget-address">
                RO-300066 Timișoara, B-dul Take Ionescu nr. 41, ap. 1 parter
              </div>
              <div class="pbmit-contact-widget-line widget-phone"><a href="tel:+40722873173">(+40) 722873173</a></div>
              <div class="pbmit-contact-widget-line widget-phone"><a href="tel:+40723155277">(+40) 723155277</a></div>
              <div class="pbmit-contact-widget-line widget-phone"><a href="tel:+40751165635">(+40) 751165635</a></div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4 text-lg-end ms-lg-auto">
          <div class="widget">
            <h2>UBI IUS.<br>IBI REMEDIUM.</h2>
          </div>
        </div>

      </div>
    </div>
  </div>

  <div class="pbmit-footer-section">
    <div class="container">
      <div class="pbmit-footer-text-inner">
        <div class="row">
          <div class="col-md-6">
            <div class="pbmit-footer-copyright-text-area">
              Copyright © 2023
              <a href="https://webtailor.ro">Cărămidariu Druță Bunu SCA</a>.
            </div>
          </div>
          <div class="col-md-6">
            <div class="pbmit-footer-menu-area">
              <div class="menu-copyright-menu-container">
                <ul class="pbmit-footer-menu">
                  <li class="menu-item"><a href="/">Acasă</a></li>
                  <li class="menu-item"><a href="/index.php?page=despre-noi">Despre noi</a></li>
                  <li class="menu-item"><a href="/index.php?page=contact">Contact</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style id="footer-marcellus">
    /* Folosește MarcellusRO doar pentru titlurile din footer */
    .footer.site-footer .widget-title,
    .footer.site-footer .widget > h2 {
      font-family: "MarcellusRO","Marcellus",serif !important;
      font-weight: 400 !important;
      letter-spacing: 0 !important;
    }
    /* mici corecții de spacing/aliniere */
    .pbmit-footer-logo img{max-width:320px;height:auto}
    @media (min-width: 992px){
      .pbmit-footer-widget-area .text-lg-end{ text-align:right !important; }
    }
  </style>
</footer>
<!-- footer End -->

<!-- ================== JS (ordine corectă) ================== -->
<!-- 1) jQuery – o SINGURĂ dată, înainte de toate celelalte -->
<script src="/js/jquery.min.js"></script>

<!-- 2) restul dependențelor -->
<script src="/js/popper.min.js"></script>
<script src="/js/bootstrap.min.js"></script>
<script src="/js/jquery.waypoints.min.js"></script>
<script src="/js/jquery.appear.js"></script>
<script src="/js/numinate.min.js"></script>
<script src="/js/swiper.min.js"></script>
<script src="/js/jquery.magnific-popup.min.js"></script>
<script src="/js/circle-progress.js"></script>
<script src="/js/jquery.countdown.min.js"></script>
<script src="/js/aos.js"></script>
<script src="/js/gsap.js"></script>
<script src="/js/ScrollTrigger.js"></script>
<script src="/js/SplitText.js"></script>
<script src="/js/cursor.js"></script>
<script src="/js/magnetic.js"></script>
<script src="/js/gsap-animation.js"></script>
<script src="/js/scripts.js"></script>

<!-- 3) Revolution Slider (după jQuery) -->
<script src="/revolution/rbtools.min.js"></script>
<script src="/revolution/rs6.min.js"></script>
<script src="/revolution/rslider.js"></script>

<!-- 4) Hotfix: pornește RS dacă init-ul standard nu a rulat -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jQuery && jQuery.fn && jQuery.fn.revolution) {
    var $ = jQuery;

    // Acasă
    if ($("#rev_slider_2_1").length && !$("#rev_slider_2_1").data('revapi')) {
      $("#rev_slider_2_1").show().revolution({ sliderLayout: "auto", delay: 9000 });
    }
    // Despre noi (dacă ai un alt ID, adaugă-l aici)
    if ($("#rev_slider_3_1").length && !$("#rev_slider_3_1").data('revapi')) {
      $("#rev_slider_3_1").show().revolution({ sliderLayout: "auto", delay: 9000 });
    }
  }
});
</script>
