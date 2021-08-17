<?php
$menu = [
  '' => 'Home',
  'catalogue/' => 'Books (Our Publication)',
  'about-founder/' => 'About Founder',
  'about-lalitha/' => 'Shri Ma Lalitha',
  'about-authors/' => 'Authors',
];

if (!function_exists('menu_cta')) {
function menu_cta() {
  echo sprintf('<a class="%s" href="tel:%s">%s</a>', cs_var('select-menu') ? 'menu-cta-select btn' : '', content('contact_phone', 0), cs_var('select-menu') ? 'CALL' : content('contact_cta', 0));
} }

if (!function_exists('menu_cta2')) {
function menu_cta2() {
  echo sprintf('<a class="%s" href="mailto:%s?subject=Contact %s">%s</a>', cs_var('select-menu') ? 'menu-cta-select btn' : '', content('contact_email', 0), cs_var('name'), cs_var('select-menu') ? 'MAIL' : content('contact_cta2', 0));
} }

if (cs_var('select-menu')) {
	echo '<select onchange="location.href=this.value;">';

	$node = cs_var('node');
	if ($node == 'index') $node = ''; else $node .= '/';

	foreach ($menu as $slug => $text) {
		$selected = $node == $slug ? ' selected="selected"' : '';
		echo sprintf('<option value="%s"%s>%s</option>' . cs_var('nl'), cs_var('url') . $slug, $selected, $text);
	}

	echo '</select>';
	menu_cta();
	echo '&nbsp;&nbsp;';
	menu_cta2();
	return;
}
?>
<ul><?php foreach ($menu as $slug => $text) {?>

  <li><a href="<?php echo cs_var('url') . $slug; ?>"><?php echo $text; ?></a></li><?php }?>
  <li><?php menu_cta(); ?></li>
  <li><?php menu_cta2(); ?></li>
</ul>
