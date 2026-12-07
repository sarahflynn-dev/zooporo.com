<?php
declare(strict_types=1);

require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/nav.php';

$menu        = render_menu();
$title       = SITE_NAME . ' - Home';
$description = "Zooporo's Portfolio & TOS";
$logo        = asset('images/zooporo-official-7.png');
$heroGif     = asset('images/minisayjo.gif');
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title><?= e($title) ?></title>
	<meta name="description" content="<?= e($description) ?>" />
	<meta name="keywords" content="art, games, game, videogame, music, animation, artwork, digital artwork, graphic design" />
	<link rel="canonical" href="<?= e(SITE_URL) ?>/" />
	<meta property="og:site_name" content="<?= e(SITE_NAME) ?>" />
	<meta property="og:title" content="<?= e(SITE_NAME) ?>" />
	<meta property="og:description" content="<?= e($description) ?>" />
	<meta property="og:image" content="<?= e(SITE_URL) ?>/assets/images/minisayjo.gif" />
	<meta property="og:image" content="<?= e(SITE_URL) ?>/assets/images/zooporo-official-7.png" />
	<meta property="og:url" content="<?= e(SITE_URL) ?>/" />
	<link rel="icon" type="image/png" href="<?= e($logo) ?>" />

	<link rel="stylesheet" href="<?= e(asset('css/sites.css')) ?>" />
	<link rel="stylesheet" href="<?= e(asset('css/social-icons.css')) ?>" media="screen,projection" />
	<link rel="stylesheet" href="<?= e(asset('css/fonts.css')) ?>" />
	<link rel="stylesheet" href="<?= e(asset('css/main_style.css')) ?>" />
	<style>
		#wsite-title { font-family: "Open Sans" !important; text-transform: uppercase !important; }
		.wsite-menu-default a { font-family: "Open Sans" !important; }
		@media screen and (min-width: 767px) {
			#wsite-title { font-size: 22px !important; }
			.wsite-menu-default a { font-size: 13px !important; }
		}
	</style>
	<script src="<?= e(asset('js/jquery-1.8.3.min.js')) ?>"></script>
</head>
<body class="header-page wsite-theme-light wsite-page-index">
<div class="wrapper">
	<div class="cento-header">
		<div class="container">
			<div class="logo"><span class="wsite-logo">
				<a href="/"><img src="<?= e($logo) ?>" alt="<?= e(SITE_NAME) ?>" /></a>
			</span></div>
			<a class="hamburger" aria-label="Menu" href="#"><span></span></a>
		</div>
		<div class="nav-wrap">
			<div class="container">
				<div class="nav desktop-nav"><?= $menu ?></div>
			</div>
		</div>
	</div>

	<div class="banner-wrap">
		<div class="wsite-elements wsite-not-footer wsite-header-elements">
			<div class="wsite-section-wrap">
				<div class="wsite-section wsite-header-section wsite-section-bg-color" style="height:auto;background-color:#fff;background-image:none;">
					<div class="wsite-section-content">
						<div class="container">
							<div class="banner"><div class="wsite-section-elements"></div></div>
						</div>
					</div>
					<div class=""></div>
				</div>
			</div>
		</div>
	</div>

	<div class="content-wrap">
		<div id="wsite-content" class="wsite-elements wsite-not-footer">
			<div class="wsite-section-wrap">
				<div class="wsite-section wsite-body-section wsite-background-1">
					<div class="wsite-section-content">
						<div class="container">
							<div class="wsite-section-elements">
								<div class="wsite-spacer" style="height:10px;"></div>

								<div><div class="wsite-multicol"><div class="wsite-multicol-table-wrap" style="margin:0 -15px;">
									<table class="wsite-multicol-table"><tbody class="wsite-multicol-tbody"><tr class="wsite-multicol-tr">
										<td class="wsite-multicol-col" style="width:44.526315789474%; padding:0 15px;">
											<div><div class="wsite-image wsite-image-border-none " style="padding-top:0px;padding-bottom:0px;margin-left:0px;margin-right:0px;text-align:right">
												<a><img src="<?= e($heroGif) ?>" alt="Picture" width="525" height="531" style="width:247px;max-width:100%;height:auto" /></a>
												<div style="display:block;font-size:90%"></div>
											</div></div>
										</td>
										<td class="wsite-multicol-col" style="width:55.473684210526%; padding:0 15px;">
											<div class="paragraph" style="text-align:left;"><font size="4">Hi, I'm Sayjay! I'm a creative business owner and illustrator.</font><br /><span><font size="4">On this site, you can find my ToS, my commission prices, my contacts, and more!<br /><br />Thank you for visiting! <strong><a href="<?= e(weebly('archive.html')) ?>" target="_blank" rel="noopener"><font color="#2a2a2a">Click here to see all of my artwork!</font></a></strong></font><br /><br /><strong><a href="https://ko-fi.com/zooporo/shop" target="_blank" rel="noopener"><font size="4">If you'd like to support me, check out my Ko-Fi!<br />&#8203;</font></a></strong></span></div>
											<div class="wsite-spacer" style="height:77px;"></div>
										</td>
									</tr></tbody></table>
								</div></div></div>

								<div><div class="wsite-multicol"><div class="wsite-multicol-table-wrap" style="margin:0 -15px;">
									<table class="wsite-multicol-table"><tbody class="wsite-multicol-tbody"><tr class="wsite-multicol-tr">
										<td class="wsite-multicol-col" style="width:50%; padding:0 15px;"><div class="wsite-spacer" style="height:50px;"></div></td>
										<td class="wsite-multicol-col" style="width:50%; padding:0 15px;"><div class="wsite-spacer" style="height:50px;"></div></td>
									</tr></tbody></table>
								</div></div></div>

								<div class="wsite-spacer" style="height:10px;"></div>
								<div class="wsite-spacer" style="height:50px;"></div>
								<div class="wsite-spacer" style="height:10px;"></div>

								<div style="text-align:center;"><div style="height:10px;overflow:hidden"></div>
									<span class="wsite-social wsite-social-default"><?php
									$links = social_links();
									foreach ($links as $i => $link):
										$pos   = $i === 0 ? 'first-child ' : ($i === count($links) - 1 ? 'last-child ' : '');
										$href  = $link['class'] === 'mail' ? obfuscate($link['url']) : e($link['url']);
										$blank = $link['class'] === 'mail' ? '' : ' target="_blank" rel="noopener"';
									?><a class="<?= $pos ?>wsite-social-item wsite-social-<?= e($link['class']) ?>" href="<?= $href ?>"<?= $blank ?> aria-label="<?= e($link['label']) ?>"><span class="wsite-social-item-inner"></span></a><?php endforeach; ?></span>
									<div style="height:10px;overflow:hidden"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="footer-wrap">
		<div class="container">
			<div class="footer"></div>
		</div>
	</div>
</div>

<div class="nav mobile-nav"><?= $menu ?></div>

<script src="<?= e(asset('js/plugins.js')) ?>"></script>
<script src="<?= e(asset('js/custom.js')) ?>"></script>
<script src="<?= e(asset('js/flyout.js')) ?>"></script>
</body>
</html>
