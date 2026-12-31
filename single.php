<?php
/**
 * Mall för enskilda nyhetsinlägg.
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

				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
			</div>
		</section>

		<section class="section-padding">
			<article <?php post_class( 'container news-article' ); ?>>

				<?php if ( has_post_thumbnail() ) : ?>
					<?php the_post_thumbnail( 'large' ); ?>
				<?php endif; ?>

				<?php the_content(); ?>

				<a class="button" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">
					Tillbaka till nyheter
				</a>

			</article>
		</section>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>