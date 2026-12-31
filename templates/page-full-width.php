<?php 
/**
 * Template Name: Fullbredd med sidhuvud
 * 
 * @package Nordvik_IT
 */

get_header();
?>

<main>

    <?php while ( have_posts() ) : ?>
        <?php the_post(); ?>

        <section class = "page-hero">
            <div class = "container">
                <h1><?php the_title(); ?></h1>

                <?php if ( has_excerpt() ) : ?>
                    <p><?php echo esc_html( get_the_excerpt() ); ?></p>
                <?php endif; ?>
            </div>
        </section>

        <?php the_content(); ?>
    <?php endwhile; ?>

</main>

<?php get_footer(); ?>