<?php
/**
 * The template for displaying the footer
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package Sarasvati
 */

?>

<?php
$branches = array(
	array(
		'name'    => 'Cabang Rogojampi',
		'address' => 'Jl. Raya Petung No.200, Krajan, Kedaleman, Kec. Rogojampi, Kabupaten Banyuwangi, Jawa Timur 68462',
		'phone'   => '0852-3468-5232',
		'email'   => 'sjmshondabwi@gmail.com',
		'socials' => array(
			'facebook'  => '#',
			'instagram' => '#',
		),
	),
	array(
		'name'    => 'Cabang Pesanggaran',
		'address' => 'Jl. Suprobo No.53, Dusun Ringinmulyo, Pesanggaran, Kabupaten Banyuwangi, Jawa Timur 68488',
		'phone'   => '0812-4978-9381',
		'email'   => 'sjmshondasanggar@gmail.com',
		'socials' => array(
			'facebook'  => '#',
			'instagram' => '#',
		),
	),
	array(
		'name'    => 'Cabang Purwoharjo',
		'address' => 'Krajan, Purwoharjo, Banyuwangi Regency, East Java 68483',
		'phone'   => '0852-3468-5232',
		'email'   => 'sjmshondabwipurowharjo@gmail.com',
		'socials' => array(
			'facebook' => '#',
		),
	),
);
?>
	<!-- Footer Section Begin -->
	<footer class="bg-white pt-20 text-dark">
		<div class="container mx-auto p-4">
			<div class="flex flex-col lg:flex-row">
				<div class="flex flex-col justify-start gap-8">
					<div class="lg:row-start-1">
						<a href="<?php echo esc_url( get_site_url() ); ?>"><img src="<?php echo esc_url( CHILD_URI . '/assets/images/logosjms.png' ); ?>" alt="Dealer Motor Honda Banyuwangi"></a>
					</div>
					<div class="branches flex flex-row flex-wrap gap-8">
						<?php foreach ( $branches as $branch ) : ?>
						<div class="flex-grow basis-0 shrink">
							<div class="footer-left">
								<ul>
									<li class="font-semibold text-base mb-1"><?php echo esc_html( $branch['name'] ); ?></li>
									<li><?php echo esc_html( $branch['address'] ); ?></li>
									<li><?php echo esc_html( $branch['phone'] ); ?></li>
									<li><?php echo esc_html( $branch['email'] ); ?></li>
								</ul>
								<?php if ( ! empty( $branch['socials'] ) ) : ?>
									<div class="footer-social flex gap-3 mt-2">
										<?php if ( ! empty( $branch['socials']['facebook'] ) ) : ?>
											<a href="<?php echo esc_url( $branch['socials']['facebook'] ); ?>" target="_blank" class="text-gray-500 hover:text-blue-600">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16">
													<path d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951"></path>
												</svg>
											</a>
										<?php endif; ?>
										<?php if ( ! empty( $branch['socials']['instagram'] ) ) : ?>
											<a href="<?php echo esc_url( $branch['socials']['instagram'] ); ?>" target="_blank" class="text-gray-500 hover:text-pink-600">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
													<path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334"></path>
												</svg>
											</a>
										<?php endif; ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="footer-logo flex justify-center sm:justify-start">
					<a href="<?php echo esc_url( get_site_url() ); ?>">
						<img src="<?php echo esc_url( CHILD_URI . '/assets/images/oneheartsm.png' ); ?>" alt="Kredit Motor Honda Banyuwangi" class="max-w-[260px]">
					</a>
				</div>
			</div>
		</div>
		<div class="w-full border-t border-t-[#303030] mt-11">
			<div class="container mx-auto py-4 px-0">
				<div class="copyright-text text-dark text-center text-md">
					Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved. <i class="fa fa-heart-o" aria-hidden="true"></i> <a href="https://Ulirify.com" target="_blank">Made by Ulirify</a>
				</div>
			</div>
		</div>
	</footer>
	<!-- Footer Section End -->

	<?php wp_footer(); ?>
	</body>
</html>