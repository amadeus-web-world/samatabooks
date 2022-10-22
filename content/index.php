<?php
$featured = get_sheet('catalogue', 'featured')->sections['Y'];

$sheet = get_sheet('catalogue');
$books = $sheet->sections['book'];

include am_var('theme_folder') . 'home.php';
?>
