<?php 
	# Stop Hacking attempt
	define('__APP__', TRUE);
	
	
	# Variables MUST BE INTEGERS
    if(isset($_GET['menu'])) { $menu   = (int)$_GET['menu']; }
	if(isset($_GET['action'])) { $action   = (int)$_GET['action']; }
	
	# Variables MUST BE STRINGS A-Z
    if(!isset($_POST['_action_']))  { $_POST['_action_'] = FALSE;  }
	
	if (!isset($menu)) { $menu = 1; }

	$newsItems = array(
		1 => array(
			'title' => 'US shoppers keep economy moving',
			'image' => 'news/news1.jpg'
		),
		2 => array(
			'title' => 'Construction workers push city projects forward',
			'image' => 'news/news2.jpg'
		),
		3 => array(
			'title' => 'Hotel booking sites probed by consumer watchdog',
			'image' => 'news/news3.jpg'
		),
		4 => array(
			'title' => 'Wall Street markets react to technology stocks',
			'image' => 'news/news4.jpg'
		),
		5 => array(
			'title' => 'Car production faces new industry challenges',
			'image' => 'news/news5.jpg'
		)
	);

	if ($menu == 2 && isset($action) && isset($newsItems[$action])) {
		$visitedNews = $newsItems[$action];
		$cookieTime = time() + (86400 * 30);
		$previousNews = array(
			1 => array(
				'title' => isset($_COOKIE['news_title_1']) ? $_COOKIE['news_title_1'] : '',
				'url' => isset($_COOKIE['news_url_1']) ? $_COOKIE['news_url_1'] : '',
				'image' => isset($_COOKIE['news_image_1']) ? $_COOKIE['news_image_1'] : ''
			),
			2 => array(
				'title' => isset($_COOKIE['news_title_2']) ? $_COOKIE['news_title_2'] : '',
				'url' => isset($_COOKIE['news_url_2']) ? $_COOKIE['news_url_2'] : '',
				'image' => isset($_COOKIE['news_image_2']) ? $_COOKIE['news_image_2'] : ''
			)
		);

		setcookie('news_title_1', $visitedNews['title'], $cookieTime);
		setcookie('news_url_1', 'index.php?menu=2&action=' . $action, $cookieTime);
		setcookie('news_image_1', $visitedNews['image'], $cookieTime);
		$_COOKIE['news_title_1'] = $visitedNews['title'];
		$_COOKIE['news_url_1'] = 'index.php?menu=2&action=' . $action;
		$_COOKIE['news_image_1'] = $visitedNews['image'];

		if ($previousNews[1]['title'] != '' && $previousNews[1]['title'] != $visitedNews['title']) {
			setcookie('news_title_2', $previousNews[1]['title'], $cookieTime);
			setcookie('news_url_2', $previousNews[1]['url'], $cookieTime);
			setcookie('news_image_2', $previousNews[1]['image'], $cookieTime);
			$_COOKIE['news_title_2'] = $previousNews[1]['title'];
			$_COOKIE['news_url_2'] = $previousNews[1]['url'];
			$_COOKIE['news_image_2'] = $previousNews[1]['image'];
		}

		if ($previousNews[2]['title'] != '' && $previousNews[2]['title'] != $visitedNews['title'] && $previousNews[2]['title'] != $previousNews[1]['title']) {
			setcookie('news_title_3', $previousNews[2]['title'], $cookieTime);
			setcookie('news_url_3', $previousNews[2]['url'], $cookieTime);
			setcookie('news_image_3', $previousNews[2]['image'], $cookieTime);
			$_COOKIE['news_title_3'] = $previousNews[2]['title'];
			$_COOKIE['news_url_3'] = $previousNews[2]['url'];
			$_COOKIE['news_image_3'] = $previousNews[2]['image'];
		}
	}
print '
<!DOCTYPE html>
<html>
	<head>
		
		<!-- CSS -->
		<link rel="stylesheet" href="style.css">
		<!-- End CSS -->
		<!-- meta elements -->
		<meta name="viewport" content="width=device-width; initial-scale=1.0; maximum-scale=1.0; user-scalable=0;">
        <meta http-equiv="content-type" content="text/html; charset=utf-8">
        <meta name="description" content="some description">
        <meta name="keywords" content="keyword 1, keyword 2, keyword 3, keyword 4, ...">
				
        <meta name="author" content="alen@tvz.hr">
		<!-- favicon meta -->
		<link rel="icon" href="favicon.ico" type="image/x-icon"/>
		<link rel="shortcut icon" href="favicon.ico" type="image/x-icon"/>
		<!-- end favicon meta -->
		<!-- end meta elements -->
		
		<!-- Google Fonts -->
		<link href="https://fonts.googleapis.com/css?family=Oswald" rel="stylesheet"> 
		<!-- End Google Fonts -->
		<title>Example page - HTML5</title>
	</head>
<body>
	<header>
		<div'; if ($menu > 1) { print ' class="hero-subimage"'; } else { print ' class="hero-image"'; }  print '></div>
		<nav>';
			include("menu.php");
		print '</nav>
	</header>
	<main' . (isset($_COOKIE['news_title_1']) ? ' class="cookie"' : '') .'>';
		
	
	# Homepage
	if (!isset($menu) || $menu == 1) { include("home.php"); }
	
	# News
	else if ($menu == 2) { include("news.php"); }
	
	# Contact
	else if ($menu == 3) { include("contact.php"); }
	
	# About us
	else if ($menu == 4) { include("about-us.php"); }
	
	
	print '
	</main>';
	if (!empty($_COOKIE['news_title_1']) || !empty($_COOKIE['news_title_2']) || !empty($_COOKIE['news_title_3'])) {
		print '
		<aside>
			<h2 style="text-align:center">ZADNJE PREGLEDANO</h2>';
		for ($i = 1; $i <= 3; $i++) {
			if (!empty($_COOKIE['news_title_' . $i]) && !empty($_COOKIE['news_url_' . $i])) {
				$cookieTitle = htmlspecialchars($_COOKIE['news_title_' . $i], ENT_QUOTES, 'UTF-8');
				$cookieUrl = htmlspecialchars($_COOKIE['news_url_' . $i], ENT_QUOTES, 'UTF-8');
				$cookieImage = !empty($_COOKIE['news_image_' . $i]) ? htmlspecialchars($_COOKIE['news_image_' . $i], ENT_QUOTES, 'UTF-8') : '';
				print '
			<article class="last-viewed-news">';
				if ($cookieImage != '') {
					print '
				<a href="' . $cookieUrl . '"><img src="' . $cookieImage . '" alt="' . $cookieTitle . '" title="' . $cookieTitle . '"></a>';
				}
				print '
				<a href="' . $cookieUrl . '">' . $cookieTitle . '</a>
			</article>';
			}
		}
		print '
		</aside>';
	}
	print '
	<footer>
		<p>Copyright &copy; ' . date("Y") . ' Alen Šimec</p>
	</footer>
</body>
</html>';
?>
