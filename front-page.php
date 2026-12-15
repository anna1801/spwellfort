<?php
/**
 * Front page template
 */
get_header(); ?>

    <!-- hero banner -->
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

    <!-- Features -->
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

    <!-- About -->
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

    <!-- Department -->
    <?php
        $departments = get_field('departments');
        if($departments) :
    ?>
        <section class="services-layout2 services-carousel departments-section bg-overlay bg-overlay-primary pt-130">
            <div class="bg-img"><img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/bg/specialises-bg.webp'); ?>" alt="background"></div>
            <div class="container">
                <?php 
                    $departments_heading = get_field('departments_heading');
                    $departments_description = get_field('departments_description');
                    $departments_cta = get_field('departments_cta');
                ?>
                <div class="row align-items-end departments-header">
                    <?php if($departments_heading || $departments_description) : ?>
                        <div class="col-sm-12 col-md-12 col-lg-8">
                            <div class="heading-layout1 heading-light">
                                <?php
                                    if($departments_heading) :
                                        echo '<h3 class="heading__title">'.wp_kses_post($departments_heading).'</h3>';
                                    endif;

                                    if($departments_description) :
                                        echo '<p class="heading__desc">'.wp_kses_post($departments_description).'</p>';
                                    endif;
                                ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="col-sm-12 col-md-12 col-lg-4 ml-auto">
                        <div class="departments-controls">
                            <?php
                                if($departments_cta && $departments_cta['url']) :
                                    echo '<a href="'.esc_url($departments_cta['url']).'" target="'.esc_attr($departments_cta['target'] ?: '_self').'" class="btn btn__white btn__outlined btn__rounded departments-view-all">
                                            <span>'.esc_html($departments_cta['title'] ?: __('View All', 'spwellfort')).'</span>
                                            <i class="icon-arrow-right"></i>
                                        </a>';
                                endif;
                            ?>
                            <?php // Slick moves the carousel arrows in here (appendArrows) ?>
                            <div class="departments-arrows" id="departments-arrows"></div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="carousel-container">
                            <div class="slick-carousel carousel-arrows-light carousel-dots-light" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "autoplay": false, "infinite": false, "arrows": true, "appendArrows": "#departments-arrows", "dots": false, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1}}]}'>
                                <?php
                                    foreach ((array) $departments as $department_id) :
                                        $department = get_term($department_id, 'department');
                                        if (!$department || is_wp_error($department)) :
                                            continue;
                                        endif;

                                        $icon = spwellfort_icon_html(get_field('icon', $department));
                                        $description = $department->description;
                                        $department_link = get_term_link($department);
                                ?>
                                    <?php
                                        // The whole card links to the department page
                                        $has_link = !is_wp_error($department_link);
                                        echo $has_link ? '<a href="'.esc_url($department_link).'" class="service-item">' : '<div class="service-item">';
                                    ?>
                                        <div class="service__content">
                                            <?php
                                                if($icon) :
                                                    echo '<div class="service__icon">'.$icon.'</div>';
                                                endif;
                                            ?>
                                            <h4 class="service__title"><?php echo esc_html($department->name); ?></h4>
                                            <?php
                                                if($description) :
                                                    echo '<p class="service__desc">'.nl2br(esc_html($description)).'</p>';
                                                endif;
                                            ?>
                                        </div>
                                        <?php
                                            // Shown in the centre of the card on hover (the card itself is the link)
                                            if($has_link) :
                                                echo '<span class="btn btn__white btn__rounded service-item__cta">
                                                        <span>'.esc_html__('Know More', 'spwellfort').'</span>
                                                        <i class="icon-arrow-right"></i>
                                                    </span>';
                                            endif;
                                        ?>
                                    <?php echo $has_link ? '</a>' : '</div>'; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endif; ?>
    
    <!-- clinical excellence -->
    <?php if (have_rows('specialisations')) : ?>
        <?php
            $specialisations_subtitle = get_field('specialisations_subtitle');
            $specialisations_heading = get_field('specialisations_heading');
            // Textareas printed with nl2br(esc_html()) are read unformatted: the field's own <br>s would be escaped into visible text
            $specialisations_description = get_field('specialisations_description', false, false);
        ?>
        <section class="swf-clinical-section" id="clinical-excellence">
            <div class="container">
                <?php if ($specialisations_subtitle || $specialisations_heading || $specialisations_description) : ?>
                    <div class="row align-items-end swf-clinical-header">
                        <div class="col-sm-12 col-md-12 col-lg-6">
                            <div class="heading-layout2">
                                <?php
                                    if($specialisations_subtitle) :
                                        echo '<h2 class="heading__subtitle color-primary">'.wp_kses_post($specialisations_subtitle).'</h2>';
                                    endif;

                                    if($specialisations_heading) :
                                        echo '<h3 class="heading__title mb-0">'.wp_kses_post($specialisations_heading).'</h3>';
                                    endif;
                                ?>
                            </div>
                        </div>
                        <?php if ($specialisations_description) : ?>
                            <div class="col-sm-12 col-md-12 col-lg-6">
                                <p class="heading__desc"><?php echo nl2br(esc_html($specialisations_description)); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php // Rows without a title are skipped in both loops so every tab keeps its matching pane ?>
                <nav class="nav nav-tabs swf-clinical-tabs" role="tablist">
                    <?php $tab_count = 0; ?>
                    <?php while (have_rows('specialisations')) : the_row(); ?>
                        <?php
                            $title = get_sub_field('title');
                            if($title) :
                                $tab_count++;
                                $tab_id = 'clinical-' . get_row_index();
                                $is_first = $tab_count === 1;
                                ?>
                                <a class="nav__link<?php echo $is_first ? ' active' : ''; ?>" id="<?php echo esc_attr($tab_id); ?>-tab" data-toggle="tab" href="#<?php echo esc_attr($tab_id); ?>" role="tab" aria-controls="<?php echo esc_attr($tab_id); ?>" aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>">
                                    <?php echo esc_html($title); ?>
                                </a>
                                <?php
                            endif;
                        ?>
                    <?php endwhile; ?>
                </nav>

                <div class="tab-content swf-clinical-panes">
                    <?php $pane_count = 0; ?>
                    <?php while (have_rows('specialisations')) : the_row(); ?>
                        <?php
                            $title = get_sub_field('title');
                            if($title) :
                                $pane_count++;
                                $tab_id = 'clinical-' . get_row_index();
                                $is_first = $pane_count === 1;
                                $icon = spwellfort_icon_html(get_sub_field('icon'));
                                $cta = get_sub_field('cta');
                                $description = get_sub_field('description', false);
                                $featured_image = get_sub_field('featured_image');
                                ?>
                                <div class="tab-pane fade<?php echo $is_first ? ' show active' : ''; ?>" id="<?php echo esc_attr($tab_id); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr($tab_id); ?>-tab">
                                    <div class="row swf-clinical-pane">
                                        <?php if ($featured_image) : ?>
                                            <div class="col-sm-12 col-md-12 col-lg-6">
                                                <div class="swf-clinical-media<?php echo $icon ? ' swf-clinical-media--has-icon' : ''; ?>">
                                                    <?php
                                                        echo '<img src="'.esc_url($featured_image['url']).'" alt="'.esc_attr($featured_image['alt'] ?: $title).'" class="swf-clinical-media__img">';

                                                        if($icon) :
                                                            echo '<div class="swf-clinical-media__badge">'.$icon.'</div>';
                                                        endif;
                                                    ?>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                        <div class="col-sm-12 col-md-12 <?php echo $featured_image ? 'col-lg-6' : 'col-lg-8'; ?>">
                                            <div class="swf-clinical-text">
                                                <?php
                                                    // No image to sit on: show the icon badge above the text instead
                                                    if(!$featured_image && $icon) :
                                                        echo '<div class="swf-clinical-text__icon">'.$icon.'</div>';
                                                    endif;
                                                ?>
                                                <span class="swf-clinical-text__num"><?php echo esc_html(sprintf('%02d', $pane_count)); ?></span>
                                                <h4 class="swf-clinical-text__title"><?php echo esc_html($title); ?></h4>
                                                <?php
                                                    if($description) :
                                                        echo '<p class="swf-clinical-text__desc">'.nl2br(esc_html($description)).'</p>';
                                                    endif;

                                                    if($cta && $cta['url']) :
                                                        echo '<a href="'.esc_url($cta['url']).'" target="'.esc_attr($cta['target'] ?: '_self').'" class="btn btn__primary btn__rounded">
                                                                <span>'.esc_html($cta['title'] ?: __('Know More', 'spwellfort')).'</span>
                                                                <i class="icon-arrow-right"></i>
                                                            </a>';
                                                    endif;
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                            endif;
                        ?>
                    <?php endwhile; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Doctors -->
    <?php
        $doctors = get_field('doctors');

        if ($doctors) :
            $doctor_subtitle = get_field('doctor_subtitle');
            $doctor_heading = get_field('doctor_heading');
            $doctor_description = get_field('doctor_description', false, false);
            $doctors_archive = get_post_type_archive_link('doctor');
    ?>
        <section class="swf-doctors-section" id="doctors">
            <div class="swf-doctors-container">
                <?php if ($doctor_subtitle || $doctor_heading || $doctor_description) : ?>
                    <div class="swf-doctors-heading">
                        <?php
                            if($doctor_subtitle) :
                                echo '<span class="swf-doctors-eyebrow"><span></span>'.esc_html($doctor_subtitle).'<span></span></span>';
                            endif;

                            if($doctor_heading) :
                                echo '<h2>'.esc_html($doctor_heading).'</h2>';
                            endif;

                            if($doctor_description) :
                                echo '<p>'.nl2br(esc_html($doctor_description)).'</p>';
                            endif;
                        ?>
                    </div>
                <?php endif; ?>

                <div class="swf-doctors-grid slick-carousel" id="swfDoctorsGrid" data-slick='{"slidesToShow": 3, "slidesToScroll": 3, "autoplay": false, "infinite": false, "arrows": true, "prevArrow": "#swfDoctorsPrev", "nextArrow": "#swfDoctorsNext", "dots": true, "appendDots": "#swfDoctorsDots", "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2, "slidesToScroll": 2}}, {"breakpoint": 767, "settings": {"slidesToShow": 1, "slidesToScroll": 1}}]}'>
                    <?php
                        foreach ($doctors as $post) : setup_postdata($post);
                            $name = get_the_title();
                            $qualification = get_field('qualification', false, false);
                            $departments = get_the_terms(get_the_ID(), 'department');
                            $departments = ($departments && !is_wp_error($departments)) ? $departments : array();
                            $department = $departments ? $departments[0] : null;
                            $department_icon = $department ? spwellfort_icon_html(get_field('icon', $department)) : '';
                    ?>
                        <article class="swf-doctor-card">
                            <div class="swf-doctor-image">
                                <?php
                                    if(has_post_thumbnail()) :
                                        $thumbnail_alt = get_post_meta(get_post_thumbnail_id(), '_wp_attachment_image_alt', true);
                                        the_post_thumbnail('medium_large', array('alt' => $thumbnail_alt ?: $name, 'loading' => 'lazy'));
                                    endif;

                                    if($department) :
                                        echo '<span class="swf-doctor-specialty">'.($department_icon ? '<span class="swf-doctor-specialty__icon">'.$department_icon.'</span>' : '').esc_html($department->name).'</span>';
                                    endif;
                                ?>
                            </div>

                            <div class="swf-doctor-content">
                                <h3><?php echo esc_html($name); ?></h3>
                                <?php
                                    if($departments) :
                                        echo '<h4>'.esc_html(implode(', ', wp_list_pluck($departments, 'name'))).'</h4>';
                                    endif;
                                ?>
                                <span class="swf-doctor-line"></span>
                                <?php
                                    if($qualification) :
                                        echo '<p>'.nl2br(esc_html($qualification)).'</p>';
                                    endif;
                                ?>

                                <div class="swf-doctor-footer">
                                    <a href="<?php the_permalink(); ?>" class="swf-read-more">
                                        <span><?php esc_html_e('Read More', 'spwellfort'); ?></span>
                                        <i class="icon-arrow-right" aria-hidden="true"></i>
                                    </a>
                                    <?php 
                                        if (have_rows('social_links')) : 
                                            echo '<div class="swf-doctor-socials">';
                                            while (have_rows('social_links')) : the_row();
                                                $icon = spwellfort_icon_html(get_sub_field('icon'));
                                                $url = get_sub_field('url');
                                                if($icon && $url) {
                                                    echo '<a href="'.esc_url($url).'" target="_blank" rel="noopener">'.$icon.'</a>';
                                                }
                                            endwhile;
                                            echo '</div>';
                                        endif;
                                    ?>
                                </div>
                            </div>
                        </article>
                    <?php
                        endforeach;
                        wp_reset_postdata();
                    ?>
                </div>

                <div class="swf-doctors-controls">
                    <button type="button" id="swfDoctorsPrev" aria-label="<?php esc_attr_e('Previous doctors', 'spwellfort'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 5.5 8 12l6.5 6.5"/></svg>
                    </button>
                    <div class="swf-doctors-dots" id="swfDoctorsDots"></div>
                    <button type="button" id="swfDoctorsNext" aria-label="<?php esc_attr_e('Next doctors', 'spwellfort'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.5 5.5 16 12l-6.5 6.5"/></svg>
                    </button>
                </div>

                <?php if ($doctors_archive) : ?>
                    <div class="swf-doctors-all">
                        <a href="<?php echo esc_url($doctors_archive); ?>">
                            <span><?php esc_html_e('View All Doctors', 'spwellfort'); ?></span>
                            <i class="icon-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Hope & Home Care -->
    <?php 
        $hope_showhide = get_field('hope_showhide');
        if($hope_showhide) :
    ?>
        <section class="swf-homecare-section" id="home-care">
            <div class="swf-homecare-container">
                <div class="swf-homecare-grid">

                    <div class="swf-homecare-media">
                        <?php
                            $hope_featured_image = get_field('hope_featured_image');
                            $hope_sub_image = get_field('hope_sub_image');

                            if($hope_featured_image) :
                                echo '<div class="swf-homecare-media__main">
                                        <img src="'.esc_url($hope_featured_image['url']).'" alt="'.esc_attr($hope_featured_image['alt']).'" loading="lazy">
                                    </div>';
                            endif;

                            if($hope_sub_image) :
                                echo '<div class="swf-homecare-media__sub">
                                        <img src="'.esc_url($hope_sub_image['url']).'" alt="'.esc_attr($hope_sub_image['alt']).'" loading="lazy">
                                    </div>';
                            endif;
                        ?>

                        <?php
                            // Badge: dark card with a counter, top left of the image
                            $hope_badge = get_field('hope_badge');
                            if ($hope_badge) :
                                // Number field: 0 is a valid counter, only an empty field is skipped
                                $counter = $hope_badge['counter'];
                                $has_counter = $counter !== '' && $counter !== null && $counter !== false;
                                $content = $hope_badge['content'];

                                if($has_counter || $content) :
                                    echo '<div class="swf-homecare-badge swf-homecare-badge--top">';
                                        if($has_counter) :
                                            echo '<strong class="swf-homecare-badge__number">'.esc_html($counter).'<sup>+</sup></strong>';
                                        endif;

                                        if($content) :
                                            echo '<span class="swf-homecare-badge__text">'.nl2br(esc_html($content)).'</span>';
                                        endif;
                                    echo '</div>';
                                endif;
                            endif;

                            // Label: white pill with an icon, bottom left of the image
                            $hope_label = get_field('hope_label');
                            if ($hope_label) :
                                $icon = spwellfort_icon_html($hope_label['icon']);
                                $content = $hope_label['content'];

                                if($icon || $content) :
                                    echo '<div class="swf-homecare-pill swf-homecare-pill--bottom">';
                                        if($icon) :
                                            echo '<span class="swf-homecare-pill__icon">'.$icon.'</span>';
                                        endif;

                                        if($content) :
                                            echo '<span class="swf-homecare-pill__text">'.esc_html($content).'</span>';
                                        endif;
                                    echo '</div>';
                                endif;
                            endif;
                        ?>
                    </div>

                    <div class="swf-homecare-content">
                        <?php 
                            $hope_subtitle = get_field('hope_subtitle');
                            $hope_heading = get_field('hope_heading');
                            $hope_description = get_field('hope_description');

                            if($hope_subtitle) :
                                echo '<span class="swf-doctors-eyebrow swf-homecare-eyebrow"><span></span>'.esc_html($hope_subtitle).'</span>';
                            endif;

                            if($hope_heading) :
                                echo '<h2>'.esc_html($hope_heading).'</h2>';
                            endif;

                            if($hope_description) :
                                echo '<p class="swf-homecare-desc">'.nl2br(esc_html($hope_description)).'</p>';
                            endif;

                            if (have_rows('hope_services')) : 
                                echo '<ul class="swf-homecare-services">';
                                    while (have_rows('hope_services')) : the_row();
                                        $icon = spwellfort_icon_html(get_sub_field('icon'));
                                        $heading = get_sub_field('heading');
                                        $details = get_sub_field('details', false);

                                        if(!$heading && !$details) :
                                            continue;
                                        endif;

                                        echo '<li>';
                                            if($icon) :
                                                echo '<span class="swf-homecare-services__icon">'.$icon.'</span>';
                                            endif;

                                            echo '<div>';
                                                if($heading) :
                                                    echo '<h4>'.esc_html($heading).'</h4>';
                                                endif;

                                                if($details) :
                                                    echo '<p>'.nl2br(esc_html($details)).'</p>';
                                                endif;
                                            echo '</div>';
                                        echo '</li>';
                                    endwhile;
                                echo '</ul>';
                            endif;
                        ?>

                        <div class="swf-homecare-actions">
                            <?php
                                $hope_cta = get_field('hope_cta');
                                if($hope_cta && $hope_cta['url']) :
                                    echo '<a href="'.esc_url($hope_cta['url']).'" target="'.esc_attr($hope_cta['target'] ?: '_self').'" class="swf-read-more swf-homecare-btn">
                                            <span>'.esc_html($hope_cta['title'] ?: __('Know More', 'spwellfort')).'</span>
                                            <i class="icon-arrow-right" aria-hidden="true"></i>
                                        </a>';
                                endif;
                            ?>
                            <?php
                                $hope_contact = get_field('hope_contact');
                                $contact_value = $hope_contact['value'] ?? '';

                                if($contact_value) :
                                    // Mail => mailto: link with an envelope, otherwise tel: link (digits and + only) with a phone
                                    if($hope_contact['type'] == 'mail') :
                                        // antispambot() encodes the address so scrapers can't read it
                                        $contact_email = sanitize_email($contact_value);
                                        $contact_href = 'mailto:'.antispambot($contact_email);
                                        $contact_icon = 'fas fa-envelope';
                                        $contact_text = antispambot($contact_email);
                                    else :
                                        $contact_href = 'tel:'.preg_replace('/[^0-9+]/', '', $contact_value);
                                        $contact_icon = 'fas fa-phone-alt';
                                        $contact_text = esc_html($contact_value);
                                    endif;

                                    echo '<a href="'.esc_attr($contact_href).'" class="swf-homecare-call">
                                            <span class="swf-homecare-call__icon"><i class="'.esc_attr($contact_icon).'" aria-hidden="true"></i></span>
                                            <span class="swf-homecare-call__text">
                                                '.($hope_contact['label'] ? '<small>'.esc_html($hope_contact['label']).'</small>' : '').'
                                                <strong>'.$contact_text.'</strong>
                                            </span>
                                        </a>';
                                endif;
                            ?>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Insurance Logos -->
    <?php
        $insurance_logos = get_field('insurance_logos');
        if($insurance_logos) :
            // Slower scroll for longer lists so every logo moves at the same speed
            $marquee_duration = max(20, count($insurance_logos) * 4);
    ?>
        <section class="swf-insurance-section" id="insurance" aria-label="<?php esc_attr_e('Insurance partners', 'spwellfort'); ?>">
            <div class="swf-insurance-marquee" style="--swf-marquee-duration: <?php echo esc_attr($marquee_duration); ?>s;">
                <?php
                    // Two identical groups scroll side by side for a seamless loop, the copy is hidden from screen readers
                    for($copy = 0; $copy < 2; $copy++) :
                        echo '<ul class="swf-insurance-marquee__group"'.($copy ? ' aria-hidden="true"' : '').'>';
                            foreach($insurance_logos as $logo) :
                                echo '<li>'.wp_get_attachment_image($logo['ID'], 'medium', false, array(
                                        'alt' => $copy ? '' : ($logo['alt'] ?: $logo['title']),
                                        'loading' => 'lazy',
                                    )).'</li>';
                            endforeach;
                        echo '</ul>';
                    endfor;
                ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Health Packages -->
    <?php 
        $health_packages_showhide = get_field('health_packages_showhide');
        if($health_packages_showhide) :
    ?>
        <section class="swf-packages-intro" id="health-packages">
            <div class="swf-packages-container">
                <div class="swf-packages-intro__grid">

                    <div class="swf-packages-intro__content">
                        <?php 
                            $health_packages_subtitle = get_field('health_packages_subtitle');
                            $health_packages_heading = get_field('health_packages_heading');
                            $health_packages_description = get_field('health_packages_description');

                            if($health_packages_subtitle) :
                                echo '<span class="swf-doctors-eyebrow swf-homecare-eyebrow"><span></span>'.esc_html($health_packages_subtitle).'</span>';
                            endif;

                            if($health_packages_heading) :
                                echo '<h2>'.esc_html($health_packages_heading).'</h2>';
                            endif;

                            if($health_packages_description) :
                                echo '<p class="swf-packages-intro__desc">'.nl2br(esc_html($health_packages_description)).'</p>';
                            endif;

                            if (have_rows('health_packages')) : 
                                echo '<ul class="swf-packages-intro__list">';
                                    while (have_rows('health_packages')) : the_row();
                                        $icon = spwellfort_icon_html(get_sub_field('icon'));
                                        $title = get_sub_field('title');
                                        $details = get_sub_field('details', false);

                                        if(!$title && !$details) :
                                            continue;
                                        endif;

                                        echo '<li>';
                                            if($icon) :
                                                echo '<span class="swf-packages-intro__icon">'.$icon.'</span>';
                                            endif;

                                            echo '<div>';
                                                if($title) :
                                                    echo '<h4>'.esc_html($title).'</h4>';
                                                endif;

                                                if($details) :
                                                    echo '<p>'.nl2br(esc_html($details)).'</p>';
                                                endif;
                                            echo '</div>';
                                        echo '</li>';
                                    endwhile;
                                echo '</ul>';
                            endif;
                        
                            $health_packages_cta = get_field('health_packages_cta');
                            if($health_packages_cta && $health_packages_cta['url']) :
                                echo '<a href="'.esc_url($health_packages_cta['url']).'" target="'.esc_attr($health_packages_cta['target'] ?: '_self').'" class="swf-read-more swf-homecare-btn">
                                        <span>'.esc_html($health_packages_cta['title'] ?: __('View All Packages', 'spwellfort')).'</span>
                                        <i class="icon-arrow-right" aria-hidden="true"></i>
                                    </a>';
                            endif;
                        ?>
                    </div>
                    <?php
                        $health_packages_image = get_field('health_packages_image');
                        if($health_packages_image) :
                            echo '<div class="swf-packages-intro__media">
                                    <img src="'.esc_url($health_packages_image['url']).'" alt="'.esc_attr($health_packages_image['alt']).'" loading="lazy">
                                </div>';
                        endif;
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Blog -->
    <?php
        $blog_showhide = get_field('blog_showhide');
        $blog_posts = $blog_showhide ? new WP_Query(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'ignore_sticky_posts' => true,
            'no_found_rows' => true,
        )) : null;

        if ($blog_posts && $blog_posts->have_posts()) :
            $blog_subtitle = get_field('blog_subtitle');
            $blog_heading = get_field('blog_heading');
            $blog_description = get_field('blog_description');
            $blog_cta = get_field('blog_cta');
    ?>
        <section class="swf-blog-section" id="blog">
            <div class="swf-blog-container">
                <?php if ($blog_subtitle || $blog_heading || $blog_description || ($blog_cta && $blog_cta['url'])) : ?>
                    <div class="swf-blog-header">
                        <div class="swf-blog-heading">
                            <?php
                                if($blog_subtitle) :
                                    echo '<span class="swf-doctors-eyebrow swf-homecare-eyebrow"><span></span>'.esc_html($blog_subtitle).'</span>';
                                endif;

                                if($blog_heading) :
                                    echo '<h2>'.esc_html($blog_heading).'</h2>';
                                endif;

                                if($blog_description) :
                                    echo '<p>'.nl2br(esc_html($blog_description)).'</p>';
                                endif;
                            ?>
                        </div>

                        <?php
                            if($blog_cta && $blog_cta['url']) :
                                echo '<div class="swf-doctors-all swf-blog-all">
                                        <a href="'.esc_url($blog_cta['url']).'" target="'.esc_attr($blog_cta['target'] ?: '_self').'">
                                            <span>'.esc_html($blog_cta['title'] ?: __('View All', 'spwellfort')).'</span>
                                            <i class="icon-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    </div>';
                            endif;
                        ?>
                    </div>
                <?php endif; ?>

                <div class="swf-blog-grid">
                    <?php
                        while ($blog_posts->have_posts()) : $blog_posts->the_post();
                            get_template_part('template/blog-card');
                        endwhile;
                        wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Testimonials -->
    <?php
        $testimonials_showhide = get_field('testimonials_showhide');

        if ($testimonials_showhide && have_rows('testimonials')) :
            $testimonials_subtitle = get_field('testimonials_subtitle');
            $testimonials_heading = get_field('testimonials_heading');
            $testimonials_description = get_field('testimonials_description');
    ?>
        <section class="swf-testimonials-section" id="testimonials">
            <div class="swf-testimonials-container">
                <?php if ($testimonials_subtitle || $testimonials_heading || $testimonials_description) : ?>
                    <div class="swf-doctors-heading swf-testimonials-heading">
                        <?php
                            if($testimonials_subtitle) :
                                echo '<span class="swf-doctors-eyebrow"><span></span>'.esc_html($testimonials_subtitle).'<span></span></span>';
                            endif;

                            if($testimonials_heading) :
                                echo '<h2>'.esc_html($testimonials_heading).'</h2>';
                            endif;

                            if($testimonials_description) :
                                echo '<p>'.nl2br(esc_html($testimonials_description)).'</p>';
                            endif;
                        ?>
                    </div>
                <?php endif; ?>

                <div class="swf-testimonials-grid slick-carousel" data-slick='{"slidesToShow": 3, "slidesToScroll": 1, "autoplay": true, "autoplaySpeed": 4500, "pauseOnHover": true, "infinite": true, "speed": 750, "cssEase": "cubic-bezier(0.65, 0, 0.35, 1)", "arrows": true, "prevArrow": "#swfTestimonialsPrev", "nextArrow": "#swfTestimonialsNext", "dots": true, "appendDots": "#swfTestimonialsDots", "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 2, "slidesToScroll": 1}}, {"breakpoint": 767, "settings": {"slidesToShow": 1, "slidesToScroll": 1}}]}'>
                    <?php
                        while (have_rows('testimonials')) : the_row();
                            $name = get_sub_field('name');
                            $location = get_sub_field('location');
                            $review = get_sub_field('review', false);

                            if(!$review) :
                                continue;
                            endif;
                    ?>
                        <figure class="swf-testimonial-card">
                            <span class="swf-testimonial-card__quote" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.6 19.2c-1-1-1.6-2.4-1.6-4.3 0-3.6 2.4-7.2 6.2-9.1l.9 1.4C7.7 8.6 6.6 10.4 6.4 12c.3-.1.7-.2 1.1-.2 1.9 0 3.3 1.4 3.3 3.4S9.3 18.8 7.3 18.8c-1.1 0-2-.3-2.7-.9Zm10 0c-1-1-1.6-2.4-1.6-4.3 0-3.6 2.4-7.2 6.2-9.1l.9 1.4c-2.4 1.4-3.5 3.2-3.7 4.8.3-.1.7-.2 1.1-.2 1.9 0 3.3 1.4 3.3 3.4s-1.5 3.6-3.5 3.6c-1.1 0-2-.3-2.7-.9Z"/></svg>
                            </span>

                            <div class="swf-testimonial-card__body">
                                <blockquote class="swf-testimonial-card__review">
                                    <p><?php echo nl2br(esc_html($review)); ?></p>
                                </blockquote>
                                <button type="button" class="swf-testimonial-card__toggle" aria-expanded="false" data-more="<?php esc_attr_e('Read more', 'spwellfort'); ?>" data-less="<?php esc_attr_e('Read less', 'spwellfort'); ?>" hidden><?php esc_html_e('Read more', 'spwellfort'); ?></button>
                            </div>

                            <?php if ($name || $location) : ?>
                                <figcaption class="swf-testimonial-card__author">
                                    <?php if ($name) : ?>
                                        <span class="swf-testimonial-card__avatar" aria-hidden="true"><?php echo esc_html(mb_strtoupper(mb_substr($name, 0, 1))); ?></span>
                                    <?php endif; ?>
                                    <span>
                                        <?php
                                            if($name) :
                                                echo '<strong>'.esc_html($name).'</strong>';
                                            endif;

                                            if($location) :
                                                echo '<span class="swf-testimonial-card__location"><i class="fas fa-map-marker-alt" aria-hidden="true"></i>'.esc_html($location).'</span>';
                                            endif;
                                        ?>
                                    </span>
                                </figcaption>
                            <?php endif; ?>
                        </figure>
                    <?php endwhile; ?>
                </div>

                <div class="swf-doctors-controls swf-testimonials-controls">
                    <button type="button" id="swfTestimonialsPrev" aria-label="<?php esc_attr_e('Previous testimonials', 'spwellfort'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.5 5.5 8 12l6.5 6.5"/></svg>
                    </button>
                    <div class="swf-doctors-dots" id="swfTestimonialsDots"></div>
                    <button type="button" id="swfTestimonialsNext" aria-label="<?php esc_attr_e('Next testimonials', 'spwellfort'); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9.5 5.5 16 12l-6.5 6.5"/></svg>
                    </button>
                </div>
            </div>
        </section>
    <?php endif; ?>

<?php get_footer(); ?>
