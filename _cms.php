<?php
if (false && $_SERVER['HTTP_HOST'] == 'samatabooks.in') {
	include_once 'index.html';
	die();
}

include_once '../../amadeus/framework/core.php';
include_once '_functions.php';

cs_var('live', endsWith(__DIR__,'-live'));
$local = $_SERVER['HTTP_HOST'] ==='localhost';

bootstrap(array(
	'name' => 'Samata Books',
	'no_name_link_in_header' => true,
	'byline' => 'Samatvam Yoga Uchyate',

	'version' => [
		'id' => '002',
		'date' => '25 Nov 2020',
	],

	'support_page_parameters' => true,

	'robots' => 'noindex',
	'contact_cta_link' => 'tel:+919444010706',
	'contact_cta_text' => 'Order a Book',

	'start_year' => '1977',
	'theme' => 'pinbin',

	'styles' => ['styles'],
	'scripts' => ['home'],
	//'head_hooks' => [__DIR__ . '/_ga.php', __DIR__ . '/_og-image.php', __DIR__ . '/_https.php'],
	'safeName' => 'samata',
	'url' => cs_var('live') ? ($local ? 'http://localhost/cs/doms/amadeus-sites/samatabooks-live/' : 'https://samatabooks.in/') //https://sites.panishq.com/lamprey-live/
		: ($local ? 'http://localhost/cs/doms/amadeus-sites/samatabooks/' : 'https://sites.panishq.com/samatabooks/'),
	'path' => __DIR__,
));

render();
?>
