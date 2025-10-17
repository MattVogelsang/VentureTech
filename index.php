<?php
/**
 * The main template file
 */

get_header(); ?>

<main class="min-h-screen bg-slate-900 text-white">
    <div class="container mx-auto px-4 py-8">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="prose prose-invert max-w-none">
                    <header class="mb-8">
                        <h1 class="text-4xl font-bold mb-4"><?php the_title(); ?></h1>
                    </header>
                    <div class="content">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <div class="text-center py-16">
                <h1 class="text-4xl font-bold mb-4">Nothing Found</h1>
                <p class="text-xl">It looks like nothing was found at this location.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
