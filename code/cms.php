<?php

include_once '../amadeus/framework/entry.php';
include_once 'functions.php';

am_var('live', endsWith(__DIR__,'-live'));
$local = $_SERVER['HTTP_HOST'] ==='localhost';

bootstrap(array(
	'name' => 'Samata Books',
	'safeName' => 'samata',
	'byline' => 'Samatvam Yoga Uchyate',

	'version' => [
		'id' => '003',
		'date' => '14 May 2022',
	],

	'support_page_parameters' => true,

	'robots' => 'noindex',
	'contact_cta_link' => 'tel:+919444010706',
	'contact_cta_text' => 'Order a Book',

	'start_year' => '1977',
	//'theme' => 'pinbin',

	'styles' => ['styles'],
	'scripts' => ['home'],
	'url' => am_var('live') ? ($local ? 'http://localhost/live/samatabooks-live/' : 'https://samatabooks.in/')
		: ($local ? 'http://localhost/live/samatabooks/' : 'https://qa.samatabooks.in/'),
	'path' => SITEPATH,
));

render();
?>
