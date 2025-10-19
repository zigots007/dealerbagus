<?php
/**
 * Navigation template using Tailwind_Navwalker.
 *
 * @package Sarasvati
 */

?>

<div id="mobile-menu" class="fixed xs:relative top-0 right-0 h-full w-[85%] xs:w-full max-w-sm xs:max-w-full bg-white xs:bg-secondary transform xs:transform-none translate-x-full transition-transform duration-300 ease-in-out z-50">
	<?php
	wp_nav_menu(
		array(
			'theme_location' => 'primary_menu',
			'container'      => false,
			'menu_class'     => 'menu',
			'walker'         => new Tailwind_Navwalker(),
			'fallback_cb'    => false,
		)
	);
	?>
</div>
