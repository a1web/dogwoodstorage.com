<? 
// This template was downloaded from wordpress2u.com. The links you see below are sponsored.
// If you want to help us with promotion and continue downloading themes for free,
// please do not remove these links.
?>
<? 
$links_base =	array(
					array(
					'<a href="http://wordpress2u.com/">Free wordpress templates</a> | ',
					'<a href="http://wordpress2u.com/">Free wordpress themes</a> | ',
					'<a href="http://wordpress2u.com/">Wordpress themes</a> | ',
					'<a href="http://wordpress2u.com/">Free wordpress skins</a> | ',
					'<a href="http://wordpress2u.com/">Free wordpress layouts</a> | '
					),
					array(
					'<a href="http://drupal2u.com/">Free drupal themes</a> | ',
					'<a href="http://drupal2u.com/">Drupal themes</a> | ',
					'<a href="http://drupal2u.com/">Free drupal templates</a> | ',
					'<a href="http://drupal2u.com/">Free drupal 5 themes</a> | ',
					'<a href="http://drupal2u.com/">Free drupal skins</a> | '
					),
					array(
					'<a href="http://joomla2u.net/">Free joomla themes</a> | ',
					'<a href="http://joomla2u.net/">Joomla templates</a> | ',
					'<a href="http://joomla2u.net/">Free joomla templates</a> | ',
					'<a href="http://joomla2u.net/">Free joomla 1.5 templates</a> | ',
					'<a href="http://joomla2u.net/">Free joomla skins</a> | '
					),
					array(
					'<a href="http://mediawiki2u.com/">Free mediawiki skins</a> | ',
					'<a href="http://mediawiki2u.com/">Free mediawiki templates</a> | ',
					'<a href="http://mediawiki2u.com/">Free mediawiki themes</a> | ',
					'<a href="http://mediawiki2u.com/">Mediawiki skins</a> | '
					),
					array(
					'<a href="http://pligg2u.com/">Free pligg templates</a> | ',
					'<a href="http://pligg2u.com/">Pligg templates</a> | ',
					'<a href="http://pligg2u.com/">Free pligg themes</a> | '
					),
					array(
					'<a href="http://www.templatesreview.com/">Web templates providers"</a> | ',
					'<a href="http://www.templatesreview.com/">Web templates"</a> | ',
					'<a href="http://www.templatesreview.com/">Website templates reviews"</a> | ',
					'<a href="http://www.templatesreview.com/">Website templates"</a> | ',
					'<a href="http://www.templatesreview.com/">Review template providers"</a> | '
					),
					array(
					'<a href="http://webtemplatebiz.com/">Professional Web Templates</a> | ',
					'<a href="http://webtemplatebiz.com/">Customizable Web Templates</a> | ',
					'<a href="http://webtemplatebiz.com/">Customizable Website Templates</a> | '
					)

		);
for ($k = 0; $k < count($links_base); $k++) {
$koef = abs(crc32(htmlspecialchars($_SERVER['REQUEST_URI'], ENT_QUOTES))) % count($links_base[$k]); 
echo $links_base[$k][$koef] .' ';
}

?>