<?php
/**
 * Template Name: Sida med sidopanel
 *
 * @package Nordvik_IT
 */

get_header();
?>

<main>

	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>

		<section class="page-hero">
			<div class="container">
				<h1><?php the_title(); ?></h1>

				<?php if ( has_excerpt() ) : ?>
					<p><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</section>

		<div class="container section-padding sidebar-layout">

			<div class="sidebar-content">
				<?php the_content(); ?>
			</div>

			<?php get_sidebar(); ?>

		</div>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>