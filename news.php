<?php
	if (!defined('__APP__')) { die("Forbidden access"); }

	if (!isset($newsItems)) {
		$newsItems = array(
			1 => array('title' => 'US shoppers keep economy moving', 'image' => 'news/news1.jpg'),
			2 => array('title' => 'Construction workers push city projects forward', 'image' => 'news/news2.jpg'),
			3 => array('title' => 'Hotel booking sites probed by consumer watchdog', 'image' => 'news/news3.jpg'),
			4 => array('title' => 'Wall Street markets react to technology stocks', 'image' => 'news/news4.jpg'),
			5 => array('title' => 'Car production faces new industry challenges', 'image' => 'news/news5.jpg')
		);
	}

	$newsDescriptions = array(
		1 => 'Consumer spending remains one of the most important signals for economic growth, as shoppers continue to influence demand across many industries.',
		2 => 'Construction workers and infrastructure projects show how investment, planning and labour activity affect the wider economy.',
		3 => 'Online hotel booking services are being examined because customers need clear, accurate and fair information while comparing prices.',
		4 => 'Financial markets often react quickly to technology companies, earnings reports and expectations about future economic growth.',
		5 => 'The car industry is changing as manufacturers adapt production, technology and supply chains to new market conditions.'
	);

	$newsBodies = array(
		1 => array(
			'Consumer activity is an important part of the economy because it affects production, employment and business planning.',
			'When people buy more goods and services, companies often respond by increasing supply and investing in future growth.',
			'This article explains how everyday spending can influence larger economic trends.'
		),
		2 => array(
			'Construction projects require coordination between workers, suppliers, engineers and investors.',
			'Large projects can create jobs and support related industries, but they also depend on stable planning and financing.',
			'The construction sector is therefore an important indicator of economic confidence.'
		),
		3 => array(
			'Hotel booking websites help users compare accommodation, but the information must be presented clearly.',
			'Regulators are interested in whether prices, discounts and availability are shown in a way that helps customers make informed choices.',
			'Transparency is especially important when many users rely on online platforms before travelling.'
		),
		4 => array(
			'Stock markets often move after investors react to company results and expectations about future performance.',
			'Technology companies can have a strong influence on market indexes because of their size and growth potential.',
			'This article looks at how investor confidence can affect market movement.'
		),
		5 => array(
			'Car production is affected by labour, technology, supply chains and customer demand.',
			'Manufacturers must adjust to changes in materials, energy costs and new vehicle technologies.',
			'These changes can influence both factories and the wider economy.'
		)
	);

	print '
	<h1>NEWS</h1>
	<div class="news">';

	if (!isset($action) || !isset($newsItems[$action])) {
		foreach ($newsItems as $id => $item) {
			print '
		<a href="index.php?menu=' . $menu . '&action=' . $id . '"><img src="' . $item['image'] . '" alt="' . $item['title'] . '" title="' . $item['title'] . '"></a>
		<h2><a href="index.php?menu=' . $menu . '&action=' . $id . '">' . $item['title'] . '</a></h2>
		<p>' . $newsDescriptions[$id] . ' <a href="index.php?menu=' . $menu . '&action=' . $id . '">More ...</a></p>
		<time datetime="2026-06-' . sprintf('%02d', 10 + $id) . '">' . (10 + $id) . ' June 2026</time>
		<hr>';
		}
	}
	else {
		$item = $newsItems[$action];

		print '
		<h2>' . $item['title'] . '</h2>
		<figure class="img_news">
			<a href="' . $item['image'] . '" target="_blank"><img src="' . $item['image'] . '" alt="' . $item['title'] . '" title="' . $item['title'] . '"></a>
		</figure>
		<div style="clear:both;"></div>';

		foreach ($newsBodies[$action] as $paragraph) {
			print '
		<p>' . $paragraph . '</p>';
		}

		print '
		<p><strong>Cookie note:</strong> This news item is saved as one of the last viewed articles and displayed in the sidebar.</p>
		<time datetime="2026-06-' . sprintf('%02d', 10 + $action) . '">' . (10 + $action) . ' June 2026</time>
		<hr>
		<a href="index.php?menu=' . $menu . '">Back</a>';
	}

	print '
	</div>';
?>
