<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

    <header class="site-header" id="site-header">

        <?php if (have_rows('contact', 'option')) : ?>
            <div class="site-header__topbar">
                <div class="site-header__topbar-inner">
                    <div class="header-call">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <?php 
                            $contact_details_label = get_field('contact_details_label', 'option');
                            if($contact_details_label) :
                                echo '<span class="header-call__label">'.$contact_details_label.'</span>';
                            endif;
                        ?>
                        <span class="header-call__numbers">
                            <?php
                                $is_first = true;
                                while (have_rows('contact', 'option')) : the_row();
                                    $phone_number = get_sub_field('phone_number');
                                    if ( ! $is_first ) {
                                        echo '<span class="header-call__sep">/</span>';
                                    }
                                    echo '<a href="tel:' . esc_attr( $phone_number ) . '">' . esc_attr( $phone_number ) . '</a>';
                                    $is_first = false;
                                endwhile;
                            ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="site-header__inner">
            <a class="site-header__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php 
                    $header_logo = get_field('header_logo', 'option');
                    if($header_logo) {
                        echo '<img src="'.esc_url( $header_logo['url'] ).'" alt="'.esc_attr( $header_logo['alt'] ).'">';
                    } else {
                        echo '<span class="site-header__title">'.esc_html( get_bloginfo( 'name' ) ).'</span>';
                    }
                ?>
            </a>

            <nav class="site-header__nav" aria-label="Primary">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'header-menu',
                    'container'      => false,
                    'menu_class'     => 'site-nav',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'depth'          => 2,
                    'walker'         => new SPWF_Header_Menu_Walker(),
                    'fallback_cb'    => false,
                ) );
                ?>
            </nav>

            <div class="site-header__actions">
                <button class="site-header__dots" type="button" aria-label="Open menu" aria-controls="site-sidebar" aria-expanded="false">
                    <svg width="22" height="22" viewBox="0 0 20 20" aria-hidden="true">
                        <circle cx="3" cy="3" r="2"/><circle cx="10" cy="3" r="2"/><circle cx="17" cy="3" r="2"/>
                        <circle cx="3" cy="10" r="2"/><circle cx="10" cy="10" r="2"/><circle cx="17" cy="10" r="2"/>
                        <circle cx="3" cy="17" r="2"/><circle cx="10" cy="17" r="2"/><circle cx="17" cy="17" r="2"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <div class="site-sidebar__overlay" data-sidebar-close></div>

    <aside class="site-sidebar" id="site-sidebar" aria-label="Site menu" aria-hidden="true">
        <div class="site-sidebar__head">
            <a class="site-sidebar__logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php 
                    $header_sidebar_logo = get_field('header_sidebar_logo', 'option');
                    if($header_sidebar_logo) {
                        echo '<img src="'.esc_url( $header_sidebar_logo['url'] ).'" alt="'.esc_attr( $header_sidebar_logo['alt'] ).'">';
                    } else {
                        echo '<span class="site-header__title">'.esc_html( get_bloginfo( 'name' ) ).'</span>';
                    }
                ?>
            </a>
            <button class="site-sidebar__close" type="button" aria-label="Close menu" data-sidebar-close>
                <i class="fas fa-times" aria-hidden="true"></i>
            </button>
        </div>

        <div class="site-sidebar__body">
            <?php
                wp_nav_menu( array(
                    'theme_location' => 'sidebar-header-menu',
                    'container'      => false,
                    'menu_class'     => 'sidebar-nav',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                ) );
            ?> 
            <?php if (have_rows('contact', 'option')) : ?>
                <div class="sidebar-call">
                    <?php 
                        $contact_details_label = get_field('contact_details_label', 'option');
                        if($contact_details_label) :
                            echo '<span class="sidebar-call__label">'.$contact_details_label.'</span>';
                        endif;
                    
                        while (have_rows('contact', 'option')) : the_row();
                            $phone_number = get_sub_field('phone_number');
                            echo '<a href="tel:' . esc_attr( $phone_number ) . '" class="sidebar-call__number"> <i class="fas fa-phone-alt" aria-hidden="true"></i>' . esc_attr( $phone_number ) . '</a>';
                        endwhile;
                    ?>
                </div>
            <?php endif; ?>
        </div>

        <?php 
            $appointment_button = get_field('appointment_button', 'option');
            if($appointment_button) :
                echo '<div class="site-sidebar__foot">
                    <a href="'.esc_url( $appointment_button['url'] ).'" target="'.$appointment_button['target'].'" class="header-btn header-btn--block">'.$appointment_button['title'].'</a>
                </div>';
            endif;
        ?>
    </aside>

    <main class="wrapper">
