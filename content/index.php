<?php
$featured = get_sheet('catalogue', 'featured')->sections['Y'];

$sheet = get_sheet('catalogue');
$books = $sheet->sections['book'];

include am_var('theme_folder') . 'home.php';
return;
?>
<?php read_contents('data/content.tsv'); ?>
  <main id="main">

  <section id="specials" class="section-bg">
    <div class="row content">
      <div class="col-sm-12" style=" text-align: center;">
        <img class="img-fluid border" src="<?php echo am_var('url');?>content/books/prabodhasudhakara.jpg" /><br /><br /><br />
      </div>
      <div class="col-sm-6">
        <img class="img-fluid border" src="<?php echo am_var('url');?>content/books/gita.jpg" /><br />
        <?php content('specials_gita') ?>
      </div>
      <div class="col-sm-6">
        <img class="img-fluid border" src="<?php echo am_var('url');?>content/books/yoga.jpg" /><br />
        <?php content('specials_yoga') ?>
      </div>
    </div>
  </section>

  <!-- ======= Hero Section ======= -->
  <section id="hero-gradient" class="d-flex align-items-center gradient-bg" style="padding-top: 70px;">
    <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="text-center">
          <a href="tel:<?php content('contact_phone') ?>">Contact <img src="<?php echo am_var('url');?>logo-samata.png" width="130" alt="Samata Books" /></a>
          or <a href="<?php content('contact_email') ?>">email us</a>
          <h1><?php content('hero_heading'); ?></h1>
          <hr />
          <h2><?php content('hero_sub_heading'); ?></h2>
          <br>
          <p><?php content('hero_cta_text'); ?></p>
        </div>
      </div>
    </div>
  </section><!-- End Hero -->

<?php run_site_code('splash.php'); ?>
<hr />

    <!-- ======= About Section ======= -->
    <section id="about" class="about section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>About Us</h2>
          <p><?php content('about_title_para') ?></p>
        </div>

        <div class="row content">
          <div class="col-lg-6">
            <?php content('about_left_section') ?>
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0">
            <p><?php content('about_right_section') ?>
          </div>
        </div>

      </div>
    </section><!-- End About Section -->

<?php include "catalogue.php"; ?>

    <!-- ======= Contact Section ======= -->
    <section id="contact" class="contact section-bg">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2>Contact</h2>
          <!-- <p><?php content('contact_intro') ?></p> -->
        </div>

   
        <div class="row mt-5">

          <div class="col-lg-4">
            <div class="info">
              <div class="address">
                <i class="icofont-google-map"></i>
                <h4>Location:</h4>
                <p><?php content('contact_address') ?></p>
              </div>

              <div class="email">
                <i class="icofont-envelope"></i>
                <h4>Email:</h4>
                <p><a href="mailto:<?php content('contact_email') ?>" target="_blank"><?php content('contact_email') ?></a></p>
              </div>

              <div class="phone">
                <i class="icofont-phone"></i>
                <h4>Call:</h4>
                <p><a href="tel:<?php content('contact_phone') ?>"><?php content('contact_phone') ?></a></p>
              </div>

            </div>

          </div>

          <div class="col-lg-8 mt-5 mt-lg-0">
            <?php content('contact_right'); ?>
          </div>

        </div>

      </div>
    </section><!-- End Contact Section -->
