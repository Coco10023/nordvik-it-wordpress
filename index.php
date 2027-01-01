<?php
/**
 * Temats huvudmall och reservmall för innehåll.
 *
 * @package Nordvik_IT
 */

get_header();
?>

<main class="container section-padding">

	<?php if ( is_search() ) : ?>

		<h1>Sökresultat för: <?php echo esc_html( get_search_query() ); ?></h1>

	<?php elseif ( is_archive() ) : ?>

		<h1><?php the_archive_title(); ?></h1>

	<?php else : ?>

		<h1>Inlägg</h1>

	<?php endif; ?>

	<?php if ( have_posts() ) : ?>

		<div class="news-grid">

			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>

				<article <?php post_class( 'news-card' ); ?>>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'medium_large' ); ?>
					<?php endif; ?>

					<div class="news-content">

						<h2>
							<a href="<?php the_permalink(); ?>">
								<?php the_title(); ?>
							</a>
						</h2>

						<?php the_excerpt(); ?>

						<a href="<?php the_permalink(); ?>">Läs mer &rarr;</a>

					</div>

				</article>

			<?php endwhile; ?>

		</div>

		<?php the_posts_pagination(); ?>

	<?php else : ?>

		<p>Inget innehåll hittades.</p>

	<?php endif; ?>

</main>

<?php get_footer(); ?>