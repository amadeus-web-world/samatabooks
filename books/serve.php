<div style="padding: 30px;">
<?php
$book = getPageParameterAt();
$file = SITEPATH . '/content/books/' . $book . '.md';
if (disk_file_exists($file)) {
    renderAny($file);
} else {
    echo '***description to follow';
}
?>
</div>
