
      <!-- Title Bar -->
      <div class="pbmit-title-bar-wrapper">
         <div class="container">
            <div class="pbmit-title-bar-content">
               <div class="pbmit-title-bar-content-inner">
                  <div class="pbmit-tbar">
                     <div class="pbmit-tbar-inner container">
                        <h1 class="pbmit-tbar-title"></h1>
                     </div>
                  </div>
                  <div class="pbmit-breadcrumb">
                     <div class="pbmit-breadcrumb-inner">
                        <span><a title="" href="<?=$url?>/" class="home"><span></span></a></span>
                     </div>
                  </div>
               </div>
            </div> 
         </div> 
      </div>
      <!-- Title Bar End-->

      <!-- Contact Us Content -->
      <div class="page-content">  

         <!-- Contact -->
         <section class="contact-section-main">
            <div class="container">
               <div class="row g-0">
                  <div class="col-xl-4 col-md-12">
                     <div class="contacticon-box">
                        <p>Telefon</p>
                        <h2><a href="tel:+40722873173">(+40) 722873173</a></h2>
                        <h2><a href="tel:+40723155277">(+40) 723155277</a></h2>
                        <h2><a href="tel:+40751165635">(+40) 751165635</a></h2>
                     </div>
                  </div>
                  <div class="col-xl-4 col-md-12">
                     <div class="contacticon-box  icon-box-one">
                        <div>
                           <p>E-mail</p>
                           <h2><a href="mailto:office@cdlegal.ro">office@cdb-legal.ro</a></h2>
                           <br>
                           <p>Social media</p>
                           <h2><a style="padding-right: 30px" href="https://www.facebook.com/cdblegal" target="_blank"><i class="fa fa-facebook"></i></a>
                           <a href="https://www.facebook.com/cdblegal" target="_blank"><i class="fa fa-linkedin"></i></a>
                           </h2>
                           <h2></h2>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-4 col-md-12">
                     <div class="contacticon-box icon-box-two">
                        <p>Adresă</p>
                        <h2>RO-300066 Timișoara, B-dul Take Ionescu nr. 41, ap. 1 - Parter</h2>
                     </div>
                  </div>
               </div>
            </div>
         </section>
<!-- === FORMULAR CONTACT (nou) — început === -->
<section class="section-lgb">
  <div class="container">

    <?php if (!empty($_GET['sent']) && $_GET['sent']==='ok'): ?>
      <div class="alert alert-success mb-4" role="alert">
        Mulțumim! Mesajul a fost trimis. Revenim în curând.
      </div>
    <?php elseif (!empty($_GET['sent']) && $_GET['sent']==='err'): ?>
      <div class="alert alert-danger mb-4" role="alert">
        Eroare la trimitere. Vă rugăm încercați din nou sau sunați-ne.
      </div>
    <?php endif; ?>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="pbmit-heading animation-style2">
          <h2 class="pbmit-title">Oferim consultanță juridică specializată, adaptată fiecărui caz.</h2>
        </div>
        <p>Descrieți pe scurt situația și vă contactăm în cel mai scurt timp.</p>
      </div>

      <div class="col-lg-7">
      <style>
  /* Formular contact – culoare text vizibilă */
  .contact-form input,
  .contact-form textarea {
    color: #1a2740 !important;        /* aceeași culoare ca textul de lângă */
    background-color: #ffffff !important; /* fundal alb curat */

  }

  .contact-form input::placeholder,
  .contact-form textarea::placeholder {
    color: #8a8a8a !important;        /* gri plăcut pentru textul ajutător */
    opacity: 1;
  }

  .contact-form input:focus,
  .contact-form textarea:focus {
    border-color: #b8967e;            /* auriul temei tale */
    box-shadow: 0 0 0 0.1rem rgba(184,150,126,0.25);
    outline: none;
  }
</style>
        <form action="/send-contact.php" method="post" class="contact-form" id="contact-form" novalidate>
          <div class="row g-3">

            <div class="col-12">
              <input type="text" name="fullname" class="form-control" placeholder="Nume / Prenume*" required>
            </div>

            <div class="col-12">
              <input type="text" name="company" class="form-control" placeholder="Denumire persoană juridică (opțional)">
            </div>

            <div class="col-md-6">
              <input type="tel" name="phone" class="form-control" placeholder="Telefon*" required>
            </div>

            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email*" required>
            </div>

            <div class="col-12">
              <textarea name="issue" rows="5" class="form-control" placeholder="Problema pe scurt*" required></textarea>
            </div>

            <!-- Honeypot anti-bot -->
            <div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;">
              <input type="text" name="hp" tabindex="-1" autocomplete="off">
            </div>

            <!-- unde revenim după trimitere -->
           <input type="hidden" name="return" value="<?=$url?>/index.php?page=contact">

            <div class="col-12">
              <button type="submit" class="pbmit-btn">
                <span>Trimite mesaj</span>
              </button>
            </div>
          </div>
        </form>
      </div>

    </div>
  </div>
  <style>
/* Aliniază formularul cu partea stângă fără să afecteze textul */
.section-lgb .row {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-start; /* aliniere sus */
}

/* Doar formularul din dreapta urcă puțin mai sus */
.section-lgb .col-lg-7 {
  margin-top: -15px; /* ridică doar formularul, nu textul */
}

/* Mic reglaj pentru mobile */
@media (max-width: 991px) {
  .section-lgb .col-lg-7 {
    margin-top: 20px; /* lasă spațiu între text și formular pe ecran mic */
  }
}
</style>
</section>
<!-- === FORMULAR CONTACT (nou) — sfârșit === -->
         

         <section class="contact-section-map">
         <style>
  /* Dimensiune personalizată pentru harta Google */
  .contact-section-map iframe {
    width: 100%;
    height: 300px;        /* înălțime mai mică (poți ajusta 250–400px) */
    border: 0;
    border-radius: 10px;  /* opțional, colțuri ușor rotunjite */
  }

  @media (min-width: 992px) {
    .contact-section-map iframe {
      height: 400px;      /* pe desktop o facem puțin mai mare */
    }
  }
</style>
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2783.5457028792175!2d21.236844451917513!3d45.76025286251583!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4745677978db5059%3A0x4fa864e9b6beb8f7!2sBulevardul%20Take%20Ionescu%2041%2C%20Timi%C8%99oara%20300066!5e0!3m2!1sen!2sro!4v1741880538841!5m2!1sen!2sro" title="Cărămidariu Druță - Societate profesională" aria-label="Cărămidariu Druță - Societate profesională"></iframe>
         </section>
         <!-- Contact End -->

      </div>
      <!-- Contact Us Content End -->
     
