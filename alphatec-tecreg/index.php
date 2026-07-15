<?php
/**
 * Fallback template — used for the blog index and any view without a more specific template.
 *
 * @package alphatec
 */
get_header();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class( 'prose reveal' ); ?>>
					<p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
					<h1><?php the_title(); ?></h1>
					<div class="prose" style="margin-top:24px"><?php the_content(); ?></div>
				</article>
				<hr class="divider" style="margin:40px 0">
			<?php endwhile; ?>
			<div class="hero-cta"><?php posts_nav_link(); ?></div>
		<?php else : ?>
			<h1>Nothing here yet.</h1>
			<p class="lead">No content found. <a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:var(--red)">Return home</a>.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
