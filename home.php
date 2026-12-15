<?php get_header(); ?>

    <!-- Blog listing (Settings > Reading > Posts page) -->
    <?php
        $blog_page_id = get_option('page_for_posts');
        $blog_title = $blog_page_id ? get_the_title($blog_page_id) : __('Blog', 'spwellfort');
        // Same intro text as the home page Blog section
        $blog_intro = get_field('blog_description', get_option('page_on_front'));
    ?>
    <section class="swf-blog-section swf-blog-page" id="blog">
        <div class="swf-blog-container">
            <div class="swf-blog-heading swf-blog-page__heading">
                <h1><?php echo esc_html($blog_title); ?></h1>
                <?php
                    if($blog_intro) :
                        echo '<p>'.nl2br(esc_html($blog_intro)).'</p>';
                    endif;
                ?>
            </div>

            <?php if (have_posts()) : ?>
                <div class="swf-blog-grid">
                    <?php
                        while (have_posts()) : the_post();
                            get_template_part('template/blog-card');
                        endwhile;
                    ?>
                </div>

                <?php
                    the_posts_pagination(array(
                        'class' => 'swf-blog-pagination',
                        'prev_text' => '<i class="icon-arrow-right" aria-hidden="true"></i><span class="screen-reader-text">'.__('Previous', 'spwellfort').'</span>',
                        'next_text' => '<i class="icon-arrow-right" aria-hidden="true"></i><span class="screen-reader-text">'.__('Next', 'spwellfort').'</span>',
                    ));
                ?>
            <?php else : ?>
                <p class="swf-blog-empty"><?php esc_html_e('No articles yet. Please check back soon.', 'spwellfort'); ?></p>
            <?php endif; ?>
        </div>
    </section>

<?php get_footer(); ?>
