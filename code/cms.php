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
	'theme' => 'cv-writer',
	'folder' => 'content/',

	'styles' => ['styles'],
	'scripts' => ['home'], //'%app%themes/biz-land/assets/vendor/jquery/jquery.min'],
	'url' => am_var('live') ? ($local ? 'http://localhost/samatabooks-live/' : 'https://samatabooks.in/')
		: ($local ? 'http://localhost/samatabooks/' : 'https://qa2.samatabooks.in/'),
	'path' => SITEPATH,
));

load_amadeus_module('v2content');

render();
?>
