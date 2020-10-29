<?php
$home = cs_var('node') == 'index';
if (!$home) {
?>

<?php } ?>
    <!-- ======= Portfolio Section ======= -->
    <section style="margin-top: 40px" id="portfolio" class="portfolio">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2><?php echo $home ? '<a href="catalogue/">Featured Books</a>' : 'SamataBooks Catalogue 2020'; ?></h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>

<?php
$books = get_image_folder_2p('books', 'sku');

$cols = 'object';
$prices = tsv_to_array(file_get_contents('catalogue.tsv'), $cols);
?>
        <div class="row portfolio-container" data-aos="fade-up" data-aos-delay="300">
<?php
foreach ($books as $b) {
$price = 'Not Found';
foreach ($prices as $price_item) {
	if ($price_item[$cols->sku] == $b['sku']) {
		$price = $price_item[$cols->price];
		break;
	}
}
?>
          <div class="col-lg-4 col-md-6 portfolio-item filter-<?php echo $slug; ?>">
            <div class="<?php echo $home ? '' : 'portfolio-wrap'; ?>">
              <img src="<?php echo cs_var('url');?>books/<?php echo $b['file']; ?>" class="img-fluid" alt="<?php echo $b['name']; ?>">
              <div class="portfolio-info">
                <h4><?php echo $b['name']; ?></h4>
                <p><?php echo $b['sku']; ?></p>
                <p>Price: Rs <?php echo $price; ?>/-</p>
              </div>
            </div>
          </div>
<?php } ?>

        </div>

      </div>
    </section><!-- End Portfolio Section -->
