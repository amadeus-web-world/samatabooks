<?php
$menu = [
  '' => 'Home',
  'catalogue/' => 'Books (Our Publication)',
  'about-founder/' => 'About Founder',
  'about-lalitha/' => 'About Shri Ma Lalitha',
  'about-authors/' => 'About Authors',
];
if (cs_var('select-menu')) {
	echo '<select onchange="location.href=this.value;">';

	$node = cs_var('node');
	if ($node == 'index') $node = ''; else $node .= '/';

	foreach ($menu as $slug => $text) {
		$selected = $node == $slug ? ' selected="selected"' : '';
		echo sprintf('<option value="%s"%s>%s</option>', cs_var('url') . $slug, $selected, $text);
	}

	echo '</select>';
	return;
}
?>
<ul><?php foreach ($menu as $slug => $text) {?>
  <li><a href="<?php echo cs_var('url') . $slug; ?>"><?php echo $text; ?></a></li><?php }?>
</ul>
