<?php
$home = variable('node') == 'index';
?>
<!-- ======= Portfolio Section ======= -->
<section style="margin-top: 40px" id="portfolio" class="portfolio">
	<div class="container" data-aos="fade-up">

		<div class="section-title">
			<h2><?php echo $home ? '<a href="catalogue/">Available Books</a>' : 'SamataBooks Catalogue 2020'; ?></h2>
			<p><?php content('catalogue_sub_heading'); ?></p>
			<?php if (!$home) { ?><p><a href="<?php echo variable('url'); ?>catalogue/" class="btn btn-primary">Available Books</a> <a href="<?php echo variable('url'); ?>catalogue/all/" class="btn btn-info">All Books</a></p><?php } ?>
			<blockquote class="bg-body">Contact us with your chosen titles and we will send them to you immediately. Kindly note that shipping will be extra.</p>
		</div>

		<div id="post-area" class="masonry row">
			<?php
			$books = getSheet('catalogue', false)->getAllItemsAsObject(false, 'enrichItem');

			$available = getPageParameterAt() !== 'all';

			foreach ($books as $item) {
				$description = $item['description'];

				if ($available && $item['price'] == '') continue;
			?>
				<div class="post col-md-4 col-12 p-2">
					<div class="bg-body p-3">
						<h4 class="text-center"><?php echo $item['name']; ?></h4>
						<div class="pinbin-image"><img src="<?php echo getHtmlVariable('url') . $item['image']; ?>" class="img-fluid" alt="<?php echo $item['name']; ?>"></div>
						<div class="pinbin-category m-3 text-center fw-bold"><?php echo $item['sku']; ?><br><?php echo $item['price'] != NOPRICE ? 'Price: Rs ' . $item['price'] : 'Gone for Reprint'; ?></div>
						<hr />
						<div class="pinbin-copy">
							<?php echo $description; ?>
						</div>
					</div>
				</div>
			<?php } ?>

		</div>

	</div>
</section><!-- End Portfolio Section -->