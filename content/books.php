<div style="padding: 30px;">
<?php
$book = am_var('page_parameter1');
$file = SITEPATH . '/content/books/' . $book . '.md';
if (file_exists($file)) {
    render_txt_or_md($file);
} else {
    echo '***description to follow';
}
?>
</div>
