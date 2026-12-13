<?php
# Show Greetings menu entries: one under Content Setup, one under Help.
$menuEntries = Array(
	Array(
		'text' => 'Show Greetings',
		'type' => 'content',
		'page' => 'content.php',
		'wrap' => 1
	),
	Array(
		'text' => 'Show Greetings - Help',
		'type' => 'help',
		'page' => 'about.php',
		'wrap' => 1
	)
);

# $plugin (this plugin's directory name) and $menu (the menu area) are set by FPP.
foreach ($menuEntries as $entry)
{
	if ($entry['type'] != $menu)
		continue;

	$nopage = '';
	if (isset($entry['wrap']) && ($entry['wrap'] == 0))
		$nopage = '&nopage=1';

	printf("<li><a href='plugin.php?plugin=%s&page=%s%s'>%s</a></li>\n",
		$plugin, $entry['page'], $nopage, $entry['text']);
}
?>
