<?php
/** Main fallback template. */
get_header();
?>
<main id="main" class="container section-pad">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
				<h1><?php the_title(); ?></h1>
				<div class="entry-content"><?php the_content(); ?></div>
			</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1><?php esc_html_e( 'Nothing found', 'bigfoot-bds' ); ?></h1>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
