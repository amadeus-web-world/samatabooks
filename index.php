<?php
include_once '_splash.php';
?>

  <main id="main">

<?php if (false) { ?>

  <!-- ======= Hero Section ======= -->
  <section id="hero-gradient" class="d-flex align-items-center gradient-bg" style="padding-top: 70px;">
    <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="text-center">
          <h1><?php content('hero_heading'); ?></h1>
          <hr />
          <h2><?php content('hero_sub_heading'); ?></h2>
          <br>
          <p><?php content('hero_cta_text'); ?></p>
        </div>
      </div>
    </div>
  </section><!-- End Hero -->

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
    
   

<?php
$partners = get_image_db('assets/img/partners/');
if ($partners) {?>
    <!-- ======= Partners Section ======= -->
    <section id="partners" class=" ">
      <div class="container">
      <div class="section-title">
          <h2>Our Partners</h2>
          <!-- <p><?php content('partners_intro') ?></p> TODO: uncomment -->
        </div>

      <div class="owl-carousel testimonials-carousel">
<?php
foreach ($partners as $person) {?>
        <div class="testimonial-item" style="padding: 10px;">
          <a href="<?php echo $person['link']; ?>" rel="noreferrer" target="_blank"><img src="assets/img/partners/<?php echo $person['file']; ?>" class="testimonial-img" alt="<?php echo $person['name']; ?>"></a>
          <p>
            <i class="bx bxs-quote-alt-left quote-icon-left"></i>
            <?php echo $person['about']; ?>
            <i class="bx bxs-quote-alt-right quote-icon-right"></i>
          </p>
        </div>
<?php } ?>

        </div>

      </div>
    </section><!-- Partners Section -->
<?php } ?>

<?php } ?>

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
