<?php get_header(); ?>

<main class="container mx-auto p-4">
   <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
       <h2 class="text-2xl font-bold"><?php the_title(); ?></h2>
       <div class="mt-2"><?php the_content(); ?></div>
   <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
