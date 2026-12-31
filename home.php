<?php 
/**
 * Mall för nyhetssidan.
 * 
 * @package Nordvik_IT
 */

get_header();

// Hämtar information om sidan som valts som inläggssida
$news_page_id = (int) get_option( 'page_for_posts');
?>

<main>

    <section class = "page-hero">
        <div class = "container">
            <h1>
                <?php echo esc_html( $news_page_id ? get_the_title( $news_page_id ) : 'Nyeheter' ); ?>
            </h1>

            <?php if ($news_page_id && has_excerpt( $news_page_id ) ) : ?>
                <p><?php echo esc_html( get_the_excerpt( $news_page_id ) ); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class = "news section-padding">
        <div class = "container">

                <?php if (have_posts() ) : ?>
                    <div class = "news-grid">

                        <?php while ( have_posts() ) : ?>
                            <?php the_post(); ?>

                            <article <?php post_class ( 'news-card' ); ?>>

                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'large' ); ?>
                            <?php endif; ?>

                            <div class = "news content">

                                <time datetime = "<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                    <?php echo esc_html( get_the_date() ); ?>
                                </time>

                                <h2><?php the_title(); ?></h2>

                                <?php the_excerpt(); ?>

                                <a class = "news-read-more" href = "<?php the_permalink(); ?>">
                                    Läs mer &rarr;
                                </a>

                            </div>

                        </article>

                    <?php endwhile; ?>
                </div>

                <?php the_posts_pagination(); ?>

                <?php else : ?>

                    <p>Det finns inga publicerade nyheter ännu.</p>
                <?php endif; ?>
        </div>
    </section>

</main>

<?php get_footer(); ?>