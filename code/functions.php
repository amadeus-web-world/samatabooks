<?php
function item_r($col, $item, $return = false) {
	$cols = am_var('sectionColumns');

	if ($col == 'image')
		$r = '%url%content/books/' . str_replace(' ', '-', $item[$cols['name']]) . '(' . $item[$cols['sku']] . ').jpg';
	else
		$r = $item[$cols[$col]];

	$r = str_replace('|', '<br />', $r);
	$r = simplify_encoding($r);
	$r = replace_vars($r);
	if ($return) return $r;

	echo $r;
}
?>
