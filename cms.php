<?php
//addStyle('styles');
if (nodeIs(SITEHOME)) addScript('home');
if (is_live()) variable('cdn', 'https://businesses.joyfulearth.org/samatabooks/assets/cdn/');

variables([
	//TODO: 'sub-theme' => 'writer',
]);

DEFINE('NOPRICE', 'Not Available');

function enrichItem($item) {
	$item['image'] = replaceHtml('%cdn%books/' . str_replace(' ', '-', $item['name']) . '(' . $item['sku'] . ').jpg');
	$item['link'] = pageUrl(urlize($item['name']));
	$item['ajax'] = $item['link'] . 'embed/';

	$item['price'] = $item['price'] ? 'Indian Rupees: ' . $item['price'] : NOPRICE;

	//$r = pipeToBR($r);
	//$r = simplify_encoding($r);
	//$r = replace_vars($r);
	return $item;
}

function content($key) {
	
}