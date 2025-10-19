<?php
/**
 * Header template for the Sarasvati theme.
 *
 * @package Sarasvati
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<!-- Page Preloder -->
	<div id="preloder">
		<div class="loader"></div>
	</div>

	<!-- Header Section Begin -->
	<header class="block">
		<div class="w-100 border-b border-b-[#e5e5e5]">
			<div class="container mx-auto">
				<div class="flex items-center justify-between">
					<div class="flex items-start sm:items-center gap-0 sm:gap-4 flex-col sm:flex-row">
						<?php
						$email_dealer = get_theme_settings( 'contacts', 'email_dealer' );
						$phone_number = get_theme_settings( 'contacts', 'whatsapp' );
						$facebook     = get_theme_settings( 'sosial_media', 'facebook' );
						$instagram    = get_theme_settings( 'sosial_media', 'instagram' );
						$tiktok       = get_theme_settings( 'sosial_media', 'tiktok' );

						if ( $instagram['url'] ) :
							?>
							<a class="border-r p-2 sm:p-4 item-top-header hover:text-blue-500" href="<?php echo esc_url( $instagram['url'] ); ?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
									<path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"/>
								</svg>
								<?php echo esc_html( $instagram['title'] ); ?>
							</a>
							<?php
						endif;
						if ( $phone_number ) :
							?>
							<a class="sm:border-l p-2 sm:p-4 item-top-header hover:text-blue-500" href="tel:<?php echo esc_url( $phone_number['url'] ); ?>">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-fill" viewBox="0 0 16 16">
									<path fill-rule="evenodd" d="M1.885.511a1.745 1.745 0 0 1 2.61.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.68.68 0 0 0 .178.643l2.457 2.457a.68.68 0 0 0 .644.178l2.189-.547a1.75 1.75 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.6 18.6 0 0 1-7.01-4.42 18.6 18.6 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877z"/>
								</svg>
								<?php echo esc_html( $phone_number['title'] ); ?>
							</a>
						<?php endif; ?>
					</div>
					<div class="flex items-center justify-evenly sm:justify-start gap-1 xs:gap-4 flex-row sm:border-l sm:border-l-[#e5e5e5] p-1 xs:p-4 py-0 sm:py-4">
						<?php

						if ( $facebook ) :
							?>
						<a class="text-black-500 hover:text-blue-500 cursor-pointer p-2 sm:p-0 flex-1" href="<?php echo esc_url( $facebook['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
								<path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"/>
							</svg>
						</a>
							<?php
						endif;
						if ( $email_dealer ) :
							?>
						<a class="text-black-500 hover:text-blue-500 cursor-pointer p-2 sm:p-0 flex-1" href="mailto:<?php echo esc_url( $email_dealer ); ?>" target="_blank" rel="noopener noreferrer">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope-fill" viewBox="0 0 16 16">
								<path d="M.05 3.555A2 2 0 0 1 2 2h12a2 2 0 0 1 1.95 1.555L8 8.414zM0 4.697v7.104l5.803-3.558zM6.761 8.83l-6.57 4.027A2 2 0 0 0 2 14h12a2 2 0 0 0 1.808-1.144l-6.57-4.027L8 9.586zm3.436-.586L16 11.801V4.697z"/>
							</svg>
						</a>
							<?php
						endif;
						if ( $tiktok['url'] ) :
							?>
						<a class="text-black-500 hover:text-blue-500 cursor-pointer p-2 sm:p-0 flex-1" href="<?php echo esc_url( $tiktok['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<svg fill="currentColor"  class="bi bi-tiktok" width="16px" height="16px" viewBox="0 0 32 32" version="1.1" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>tiktok</title> <path d="M16.656 1.029c1.637-0.025 3.262-0.012 4.886-0.025 0.054 2.031 0.878 3.859 2.189 5.213l-0.002-0.002c1.411 1.271 3.247 2.095 5.271 2.235l0.028 0.002v5.036c-1.912-0.048-3.71-0.489-5.331-1.247l0.082 0.034c-0.784-0.377-1.447-0.764-2.077-1.196l0.052 0.034c-0.012 3.649 0.012 7.298-0.025 10.934-0.103 1.853-0.719 3.543-1.707 4.954l0.020-0.031c-1.652 2.366-4.328 3.919-7.371 4.011l-0.014 0c-0.123 0.006-0.268 0.009-0.414 0.009-1.73 0-3.347-0.482-4.725-1.319l0.040 0.023c-2.508-1.509-4.238-4.091-4.558-7.094l-0.004-0.041c-0.025-0.625-0.037-1.25-0.012-1.862 0.49-4.779 4.494-8.476 9.361-8.476 0.547 0 1.083 0.047 1.604 0.136l-0.056-0.008c0.025 1.849-0.050 3.699-0.050 5.548-0.423-0.153-0.911-0.242-1.42-0.242-1.868 0-3.457 1.194-4.045 2.861l-0.009 0.030c-0.133 0.427-0.21 0.918-0.21 1.426 0 0.206 0.013 0.41 0.037 0.61l-0.002-0.024c0.332 2.046 2.086 3.59 4.201 3.59 0.061 0 0.121-0.001 0.181-0.004l-0.009 0c1.463-0.044 2.733-0.831 3.451-1.994l0.010-0.018c0.267-0.372 0.45-0.822 0.511-1.311l0.001-0.014c0.125-2.237 0.075-4.461 0.087-6.698 0.012-5.036-0.012-10.060 0.025-15.083z"></path> </g></svg>
						</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
		<!-- Desktop and Mobile Menu Container -->
		<div class="container mx-auto">
			<div class="grid grid-cols-2 grid-rows-1 xs:grid-cols-12 gap-4 items-center justify-between py-4 sm:py-8 border border-b border-b-[#e5e5e5] sm:border-0">
				
				<!-- Desktop Left Logo -->
				<div class="col-span-2 hidden xs:block">
					<a href="<?php echo esc_url( get_site_url() ); ?>">
						<?php
						$logo_merk = get_theme_settings( 'site_info', 'logo_merk' );
						if ( $logo_merk ) :
							?>
						<img src="<?php echo esc_url( $logo_merk['url'] ); ?>" alt="Logo" class="w-full h-auto max-w-[127px] max-h-[auto]">
						<?php endif; ?>
					</a>
				</div>
				
				<!-- Desktop Search Form -->
				<div class="col-span-1 xs:col-span-7 col-start-1 xs:col-start-4 hidden xs:block">
					<form class="relative" method="GET" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<input 
							type="text" 
							placeholder="Search..." 
							name="s"
							value="<?php echo get_search_query(); ?>"
							class="w-full px-4 py-2 pr-0 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-primary"
						>
						<button type="submit" class="absolute right-0 top-1/2 transform -translate-y-1/2 px-3 h-full bg-primary text-white rounded-r-lg border">
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
								<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
							</svg>
						</button>
					</form>
				</div>
				
				<!-- Right Logo -->
				<div class="col-span-1 xs:col-span-2 xs:col-start-12">
					<a href="<?php echo esc_url( get_site_url() ); ?>">
						<?php
						$logo_perusahaan = get_theme_settings( 'site_info', 'logo_perusahaan' );
						if ( $logo_perusahaan ) :
							?>
						<img src="<?php echo esc_url( $logo_perusahaan['url'] ); ?>" alt="Logo" class="w-full h-auto max-w-[127px]">
						<?php endif; ?>
					</a>
				</div>
				
				<!-- Mobile Menu Button -->
				<div class="col-span-1 xs:col-span-2 block xs:hidden justify-self-end">
					<button id="menu-toggle" class="text-gray-800 mr-8">
						<svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-list" viewBox="0 0 16 16">
							<path fill-rule="evenodd" d="M2.5 12a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5m0-4a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H3a.5.5 0 0 1-.5-.5"/>
						</svg>
					</button>
				</div>
			</div>
		</div>
		<div class="bg-white xs:bg-secondary w-full">
			<div class="container mx-auto">
				<div class="relative">
					<!-- Overlay -->
					<div id="menu-overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden"></div>

					<!-- Mobile Menu -->
					<?php get_template_part( 'templates/navigation' ); ?>
				</div>
			</div>
		</div>

		
	</header>
	<!-- Header End -->