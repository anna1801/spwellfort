<?php
/**
 * Blog post card, used inside the loop on the home page and the blog listing.
 */

$title = get_the_title();
$tags = get_the_tags();
?>
<article class="swf-blog-card">
    <a href="<?php the_permalink(); ?>" class="swf-blog-card__media" tabindex="-1" aria-hidden="true">
        <?php
            if(has_post_thumbnail()) :
                $thumbnail_alt = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                the_post_thumbnail('medium_large', array('alt' => $thumbnail_alt ?: $title, 'loading' => 'lazy'));
            endif;
        ?>
    </a>

    <div class="swf-blog-card__body">
        <div class="swf-blog-card__meta">
            <?php
                if($tags) :
                    foreach (array_slice($tags, 0, 2) as $tag) :
                        echo '<a class="swf-blog-card__tag" href="'.esc_url(get_tag_link($tag)).'">'.esc_html($tag->name).'</a>';
                    endforeach;
                endif;
            ?>
            <time class="swf-blog-card__date" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                <i class="far fa-calendar-alt" aria-hidden="true"></i><?php echo esc_html(get_the_date('M j, Y')); ?>
            </time>
        </div>

        <h3><a href="<?php the_permalink(); ?>"><?php echo esc_html($title); ?></a></h3>
        <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 22)); ?></p>

        <a href="<?php the_permalink(); ?>" class="swf-blog-card__more">
            <span><?php esc_html_e('Read More', 'spwellfort'); ?></span>
            <i class="icon-arrow-right" aria-hidden="true"></i>
        </a>
    </div>
</article>
