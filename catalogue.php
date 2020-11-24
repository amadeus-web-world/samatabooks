<?php
$home = cs_var('node') == 'index';
if (!$home) {
?>

<?php } ?>
    <!-- ======= Portfolio Section ======= -->
    <section style="margin-top: 40px" id="portfolio" class="portfolio">
      <div class="container" data-aos="fade-up">

        <div class="section-title">
          <h2><?php echo $home ? '<a href="catalogue/available/">Available Books</a>' : 'SamataBooks Catalogue 2020'; ?></h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
          <p><a href="<?php echo cs_var('url');?>catalogue/">Available Books</a> | <a href="<?php echo cs_var('url');?>catalogue/all/">All Books</a></p>
        </div>

<div id="post-area" class="masonry">
<?php
$books = get_image_folder_2p('books', 'sku');

$cols = 'object';
$prices = tsv_to_array(file_get_contents('catalogue.tsv'), $cols);

$available = cs_var('page_parameter1') !== 'all';

foreach ($books as $b) {
$price = 'Not Found';
$description = 'lorme ipssum dolor sit amet consectueru.';

foreach ($prices as $price_item) {
	if ($price_item[$cols->sku] == $b['sku']) {
		$price = $price_item[$cols->price];
		$description = $price_item[$cols->description];
		break;
	}
}

if ($available && $price == '') continue;
?>
          <div class="post">
            <div class="pinbin-image"><img src="<?php echo cs_var('url');?>books/<?php echo $b['file']; ?>" class="img-fluid" alt="<?php echo $b['name']; ?>"></div>
            <div class="pinbin-category"><?php echo $b['sku']; ?><br><?php if ($price) { ?>Price: Rs <?php echo $price; ?>/-<?php } else { echo 'Gone for Reprint'; } ?></div>
            <div class="pinbin-copy">
              <h4><?php echo $b['name']; ?></h4>
              <p><?php echo $description; ?></p>
            </div>
          </div>
<?php } ?>

</div>

      </div>
    </section><!-- End Portfolio Section -->
