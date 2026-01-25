<?php
$sheet = getSheet('catalogue', 'featured');
$featured = $sheet->getAllItemsAsObject($sheet->group['Y'], 'enrichItem');

$sheet = getSheet('catalogue');
$books = $sheet->getAllItemsAsObject($sheet->group['book'], 'enrichItem');

disk_include_once(SITEPATH . '/code/home.php', ['featured' => $featured, 'books' => $books]);
