<?php
/**
 * Main index template file.
 */

get_header(); ?>

<main id="primary" class="site-main container" style="padding: 60px 20px;">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 40px;">
                <header class="entry-header">
                    <h2 class="entry-title" style="font-size: 28px; margin-bottom: 15px; color: var(--color-primary);"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                </header>
                <div class="entry-content">
                    <?php the_excerpt(); ?>
                </div>
            </article>
            <?php
        endwhile;
        the_posts_navigation();
    else :
        ?>
        <p>Aucun article trouvé.</p>
        <?php
    endif;
    ?>
</main>

<?php
get_footer();
