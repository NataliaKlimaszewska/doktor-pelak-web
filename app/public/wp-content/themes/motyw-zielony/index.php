<?php get_header(); ?>
<div class="article-wrap">
    <?php while (have_posts()) : the_post(); ?>
        <article class="article-page">
            <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
            <div class="pelak-prose"><?php the_excerpt(); ?></div>
        </article>
    <?php endwhile; ?>
</div>
<?php get_footer(); ?>