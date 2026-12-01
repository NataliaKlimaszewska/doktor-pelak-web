<?php get_header(); ?>
<div class="article-wrap">
    <?php while (have_posts()) : the_post(); ?>
        <article class="article-page">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="article-back">← Strona główna</a>
            <h1><?php the_title(); ?></h1>
            <div class="pelak-prose"><?php the_content(); ?></div>
        </article>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>