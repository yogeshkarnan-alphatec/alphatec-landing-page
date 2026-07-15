<?php
/**
 * Default page template — for WP Pages that don't use a custom "Template Name".
 *
 * @package alphatec
 */
get_header();
?>
<header class="page-hero">
	<div class="wrap narrow">
		<?php while ( have_posts() ) : the_post(); ?>
			<p class="eyebrow">ALPHATEC</p>
			<h1><?php the_title(); ?></h1>
	</div>
</header>
<section style="padding-top:32px">
	<div class="wrap narrow">
		<article <?php post_class( 'prose reveal' ); ?>>
			<?php the_content(); ?>
		</article>
	</div>
</section>
		<?php endwhile; ?>
<?php get_footer(); ?>
