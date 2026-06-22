<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class('bg-stone-50 text-stone-900 font-sans antialiased'); ?>>
<?php wp_body_open(); ?>

<header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-stone-200">
	<div class="container mx-auto px-4 h-20 flex items-center justify-between">
		<div class="flex items-center space-x-3">
			<?php
if (has_custom_logo()) {
	the_custom_logo();
}
else {
	$logo_url = get_template_directory_uri() . '/assets/images/logo.jpg';
	echo '<a href="' . esc_url(home_url('/')) . '"><img src="' . esc_url($logo_url) . '" alt="Chatamari Newari Restuarant Logo" class="h-14 w-auto rounded-full border-2 border-orange-500 shadow-sm"></a>';
}
?>
			<a href="<?php echo esc_url(home_url('/')); ?>" class="text-2xl font-black bg-gradient-to-r from-orange-600 to-amber-500 bg-clip-text text-transparent uppercase tracking-tight">
				Chatamari The Newari Restuarant
			</a>
		</div>

		<nav class="hidden md:flex space-x-10 items-center">
			<?php
			$menu_items = array(
				'Home'    => home_url('/'),
				'About'   => home_url('/about'),
				'Gallery' => home_url('/gallery'),
				'Menu'    => home_url('/menu'),
				'Contact' => home_url('/contact'),
			);

			foreach ($menu_items as $label => $url) :
				$active_class = (home_url($_SERVER['REQUEST_URI']) == $url) ? 'text-orange-600 after:scale-x-100' : 'text-stone-600 after:scale-x-0';
			?>
				<a href="<?php echo esc_url($url); ?>" class="relative text-xs font-black uppercase tracking-[0.3em] transition-all duration-300 hover:text-orange-600 after:absolute after:-bottom-2 after:left-0 after:w-full after:h-[2px] after:bg-orange-600 after:transition-transform after:duration-500 hover:after:scale-x-100 <?php echo $active_class; ?>">
					<?php echo esc_html($label); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<div class="flex items-center space-x-4">
			<button class="md:hidden text-stone-900">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
					<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
				</svg>
			</button>
		</div>
	</div>
</header>

<main id="primary" class="site-main">
