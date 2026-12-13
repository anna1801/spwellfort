<?php
/**
 * Front page template
 */
get_header(); ?>

    <?php if (have_rows('hero_banner')) : ?>
        <section class="slider hero_slider">
            <div class="slick-carousel m-slides-0" data-slick='{"slidesToShow": 1, "arrows": true, "dots": false, "speed": 700,"fade": true,"cssEase": "linear"}'>
                <?php while (have_rows('hero_banner')) : the_row(); ?>
                    <?php 
                        $hero_tagline = get_sub_field('hero_tagline');
                        $hero_heading = get_sub_field('hero_heading');
                        $hero_content = get_sub_field('hero_content');
                        $background_image = get_sub_field('background_image');
                    ?>
                    <div class="slide-item align-v-h">
                        <?php 
                            if($background_image) :
                                echo '<div class="bg-img"><img src="'.esc_url($background_image['url']).'" alt="'.esc_attr($background_image['alt']).'"></div>';
                            endif;
                        ?>
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
                                    <div class="slide__content">
                                        <?php
                                            if($hero_tagline) :
                                                echo '<span class="slide__subtitle">'.wp_kses_post($hero_tagline).'</span>';
                                            endif;

                                            if($hero_heading) :
                                                echo '<h1 class="slide__title">'.wp_kses_post($hero_heading).'</h1>';
                                            endif;

                                            if($hero_content) :
                                                echo '<p class="slide__desc">'.wp_kses_post($hero_content).'</p>';
                                            endif;
                                        
                                            if (have_rows('cta')) :
                                                echo '<div class="d-flex flex-wrap align-items-center">';
                                                    while (have_rows('cta')) : the_row();
                                                        $type = get_sub_field('type');
                                                        $button_link = get_sub_field('button_link');
                                                        $video_label = get_sub_field('video_label'); 
                                                        $video_url = get_sub_field('video_url');  

                                                        if($video_label) {
                                                            $label = $video_label;
                                                        } else {
                                                            $label = 'Watch Our Video!';
                                                        }

                                                        if($type == 'button' && $button_link) :
                                                            echo '<a href="'.esc_url($button_link['url']).'" target="'.esc_attr($button_link['target'] ?: '_self').'" class="btn btn__white btn__rounded mr-30">
                                                                    <span>'.esc_html($button_link['title']).'</span>
                                                                    <i class="icon-arrow-right"></i>
                                                                </a>';
                                                        endif;

                                                        if($type == 'video' && $video_url) :
                                                            echo '<a class="video__btn video__btn-white popup-video" href="'.esc_url($video_url).'">
                                                                    <div class="video__player">
                                                                        <i class="fa fa-play"></i>
                                                                    </div>
                                                                    <span class="video__btn-title color-secondary">'.wp_kses_post($label).'</span>
                                                                </a>';
                                                        endif;

                                                    endwhile; 
                                                echo '</div>';
                                            endif;
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>
    <?php endif; ?>

    <section class="features-layout3 py-0">
        <div class="container">
            <div class="row justify-content-center">

                <?php if (have_rows('features')) : ?>
                    <?php
                        // Fewer than 3 items: shrink the wrapper so each item keeps its 1/3 width
                        $features_count = count((array) get_field('features'));
                        $features_class = $features_count < 3 ? 'features-count-' . $features_count : '';
                        // More than 3 items: one row of 3 that slides automatically
                        $features_carousel = $features_count > 3;
                    ?>
                    <div class="col-sm-12 col-md-12 col-lg-8 <?php echo esc_attr($features_class); ?>">
                        <?php if ($features_carousel) : ?>
                            <div class="feature-wrapper feature-carousel slick-carousel m-slides-0" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "rows": 0, "autoplay": true, "autoplaySpeed": 3000, "speed": 600, "arrows": false, "dots": false, "responsive": [{"breakpoint": 992, "settings": {"slidesToShow": 3}}, {"breakpoint": 576, "settings": {"slidesToShow": 2}}]}'>
                        <?php else : ?>
                            <div class="row row-no-gutter feature-wrapper justify-content-center">
                        <?php endif; ?>
                            <?php while (have_rows('features')) : the_row(); ?>
                                <?php
                                    $icon = spwellfort_icon_html(get_sub_field('icon'));
                                    $label = get_sub_field('label');
                                ?>
                                <div class="<?php echo $features_carousel ? 'feature-slide' : 'col-sm-12 col-md-4'; ?>">
                                    <div class="feature-item">
                                        <div class="feature__content">
                                            <?php 
                                                if($icon) :
                                                    echo '<div class="feature__icon">'.$icon.'</div>';
                                                endif;
                                                if($label) :
                                                    echo '<h4 class="feature__title">'.wp_kses_post($label).'</h4>';
                                                endif;
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php
                    $features_highlight = get_field('features_highlight');
                    if ($features_highlight) :
                        $heading = $features_highlight['heading'];
                        $details = $features_highlight['details'];
                        $cta = $features_highlight['cta'];

                        if( $heading || $details || $cta ) :
                            ?>
                            <div class="col-sm-12 col-md-12 col-lg-4">
                                <div class="feature-item feature-item-custom">
                                    <div class="feature__content">
                                        <?php
                                            if($heading) :
                                                echo '<h4 class="feature__title">'.wp_kses_post($heading).'</h4>';
                                            endif;

                                            if($details) :
                                                echo '<p class="feature__desc">'.wp_kses_post($details).'</p>';
                                            endif;

                                            if($cta) :
                                                echo '<a href="'.esc_url($cta['url']).'" target="'.esc_attr($cta['target'] ?: '_self').'" class="btn btn__white btn__outlined btn__rounded btn__block">
                                                        <span>'.esc_html($cta['title']).'</span>
                                                        <i class="icon-arrow-right"></i>
                                                    </a>';
                                            endif;
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <?php 
                        endif; 
                    endif;
                ?>

            </div>
        </div>
    </section>

    <?php
        $subtitle = get_field('about_subtitle');
        $heading = get_field('about_heading');
        $columns = get_field('about_columns');
        if ($subtitle || $heading || $columns) :
            ?>
            <section class="about-layout3 pb-0">
                <div class="container">
                    <?php if ($subtitle || $heading) : ?>
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-7 offset-lg-1">
                                <div class="heading-layout2">
                                    <?php
                                        if($subtitle) :
                                            echo '<h2 class="heading__subtitle color-primary">'.wp_kses_post($subtitle).'</h2>';
                                        endif;

                                        if($heading) :
                                            echo '<h3 class="heading__title mb-60">'.wp_kses_post($heading).'</h3>';
                                        endif;
                                    ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($columns) : ?>
                        <div class="row about__columns">
                            <?php foreach ($columns as $column) : ?>
                                <div class="col-sm-12 col-md-12 <?php echo esc_attr($column['width'] ?: 'col-lg-6'); ?>">
                                    <?php
                                        // Content column: optional icon + editor content (h2, h3, p and bold p are styled in _about.scss)
                                        if($column['acf_fc_layout'] == 'content') :
                                            echo '<div class="about__text">';
                                                $icon = spwellfort_icon_html($column['icon']);
                                                if($icon) :
                                                    echo '<div class="text__icon">'.$icon.'</div>';
                                                endif;

                                                if($column['content']) :
                                                    echo '<div class="about__editor">'.wp_kses_post($column['content']).'</div>';
                                                endif;
                                            echo '</div>';
                                        endif;

                                        // Image & video column
                                        if($column['acf_fc_layout'] == 'media' && ($column['image'] || $column['video_url'])) :
                                            echo '<div class="video-banner-layout2 bg-overlay'.($column['image'] ? '' : ' video-banner--no-image').'">';
                                                if($column['image']) :
                                                    echo '<img src="'.esc_url($column['image']['url']).'" alt="'.esc_attr($column['image']['alt']).'" class="w-100">';
                                                endif;

                                                if($column['video_url']) :
                                                    echo '<a class="video__btn video__btn-white popup-video" href="'.esc_url($column['video_url']).'">
                                                            <div class="video__player">
                                                                <i class="fa fa-play"></i>
                                                            </div>
                                                            <span class="video__btn-title color-white">'.esc_html($column['video_label'] ?: 'Watch Our Video!').'</span>
                                                        </a>';
                                                endif;
                                            echo '</div>';
                                        endif;
                                    ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
            <?php
        endif;
    ?>

    <?php 
        $showhide_specialities = get_field('showhide_specialities');
        if($showhide_specialities) :
        ?>
        <section class="services-layout2 services-carousel bg-overlay bg-overlay-primary pt-130">
            <div class="bg-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bg/specialises-bg.webp'); ?>" alt="background"></div>
            <div class="container">
                <?php 
                    $specialities_heading = get_field('specialities_heading');
                    $specialities_description = get_field('specialities_description');
                    
                    if($specialities_heading || $specialities_description) :
                ?>
                <div class="row">
                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <div class="heading-layout1 heading-light mb-60">
                            <?php
                                if($specialities_heading) :
                                    echo '<h3 class="heading__title">'.wp_kses_post($specialities_heading).'</h3>';
                                endif;

                                if($specialities_description) :
                                    echo '<p class="heading__desc">'.wp_kses_post($specialities_description).'</p>';
                                endif;
                            ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <div class="row">
                    <div class="col-12">
                        <div class="carousel-container">
                            <div class="slick-carousel carousel-arrows-light carousel-dots-light" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "autoplay": false, "infinite": true, "arrows": true, "dots": false, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}, {"breakpoint": 480, "settings": {"slidesToShow": 1}}]}'>
                                <?php
                                    $specialties = new WP_Query(array(
                                        'post_type'      => 'specialty',
                                        'post_status'    => 'publish',
                                        'posts_per_page' => -1,
                                        'orderby'        => array('menu_order' => 'ASC', 'date' => 'ASC'),
                                        'no_found_rows'  => true,
                                    ));

                                    while ($specialties->have_posts()) : $specialties->the_post();
                                        $icon = spwellfort_icon_html(get_field('icon'));
                                        $short_description = get_field('short_description');
                                ?>
                                    <div class="service-item">
                                        <div class="service__content">
                                            <?php
                                                if($icon) :
                                                    echo '<div class="service__icon">'.$icon.'</div>';
                                                endif;
                                            ?>
                                            <h4 class="service__title"><?php the_title(); ?></h4>
                                            <?php
                                                if($short_description) :
                                                    echo '<p class="service__desc">'.nl2br(esc_html($short_description)).'</p>';
                                                endif;
                                            ?>
                                            <a href="<?php the_permalink(); ?>" class="btn btn__secondary btn__outlined btn__rounded">
                                                <span><?php esc_html_e('Know More', 'spwellfort'); ?></span>
                                                <i class="icon-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                <?php
                                    endwhile;
                                    wp_reset_postdata();
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>




<?php get_footer(); ?>
