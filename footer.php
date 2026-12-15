</main>

<footer class="footer">
    <div class="footer-primary">
        <div class="container">
            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-3">
                    <div class="footer-widget-about">
                        <?php
                            $footer_logo = get_field('footer_logo', 'option');
                            if($footer_logo) :
                                echo '<img src="'.esc_url( $footer_logo['url'] ).'" alt="'.esc_attr( $footer_logo['alt'] ).'" class="mb-30">';
                            endif;

                            $footer_about = get_field('footer_about', 'option');
                            if($footer_about) :
                                echo '<div class="footer-widget-about__text color-gray">'.$footer_about.'</div>';
                            endif;

                            $appointment_button = get_field('appointment_button', 'option');
                            if($appointment_button) :
                                echo '<a href="'.esc_url( $appointment_button['url'] ).'" target="'.esc_attr( $appointment_button['target'] ?: '_self' ).'" class="btn btn__primary btn__primary-style2 btn__link">
                                    <span>'.esc_html( $appointment_button['title'] ).'</span> <i class="icon-arrow-right"></i>
                                </a>';
                            endif;
                        ?>
                    </div>
                </div>

                <?php
                    $footer_menus = array(
                        'footer-menu-1' => 'col-sm-6 col-md-6 col-lg-2 offset-lg-1',
                        'footer-menu-2' => 'col-sm-6 col-md-6 col-lg-2',
                    );
                    foreach ($footer_menus as $location => $col_class) :
                        if ( ! has_nav_menu($location) ) continue;
                ?>
                    <div class="<?php echo esc_attr($col_class); ?>">
                        <div class="footer-widget-nav">
                            <h6 class="footer-widget__title"><?php echo esc_html( wp_get_nav_menu_name($location) ); ?></h6>
                            <nav>
                                <?php
                                    wp_nav_menu( array(
                                        'theme_location' => $location,
                                        'container'      => false,
                                        'menu_class'     => 'list-unstyled',
                                        'depth'          => 1,
                                        'fallback_cb'    => false,
                                    ) );
                                ?>
                            </nav>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="col-sm-12 col-md-6 col-lg-4">
                    <div class="footer-widget-contact">
                        <h6 class="footer-widget__title color-heading">Quick Contacts</h6>
                        <ul class="contact-list list-unstyled">
                            <?php if (have_rows('contact', 'option')) : ?>
                                <li class="phone__number">
                                    <i class="icon-phone"></i>
                                    <span>
                                        <?php
                                            $is_first = true;
                                            while (have_rows('contact', 'option')) : the_row();
                                                $phone_number = get_sub_field('phone_number');
                                                if ( ! $is_first ) {
                                                    echo ' / ';
                                                }
                                                echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $phone_number ) ) . '">' . esc_html( $phone_number ) . '</a>';
                                                $is_first = false;
                                            endwhile;
                                        ?>
                                    </span>
                                </li>
                            <?php endif; ?>
                            <?php
                                $footer_address = get_field('footer_address', 'option');
                                if($footer_address) :
                                    echo '<li class="color-body">'.wp_kses( $footer_address, array( 'br' => array() ) ).'</li>';
                                endif;
                            ?>
                        </ul>
                        <div class="footer-widget-contact__actions d-flex align-items-center mb-0">
                            <?php
                                $footer_map = get_field('footer_map', 'option');
                                if($footer_map) :
                                    echo '<a href="'.esc_url( $footer_map['url'] ).'" target="'.esc_attr( $footer_map['target'] ?: '_self' ).'" class="btn btn__primary btn__link mr-30">
                                        <i class="icon-arrow-right"></i> <span>'.esc_html( $footer_map['title'] ?: 'Get Directions' ).'</span>
                                    </a>';
                                endif;

                                if (have_rows('social_links', 'option')) :
                                    echo '<ul class="social-icons list-unstyled mb-0">';
                                    while (have_rows('social_links', 'option')) : the_row();
                                        $icon = spwellfort_icon_html(get_sub_field('icon'));
                                        $url = get_sub_field('url');
                                        if($icon && $url) {
                                            echo '<li><a href="'.esc_url($url).'" target="_blank" rel="noopener">'.$icon.'</a></li>';
                                        }
                                    endwhile;
                                    echo '</ul>';
                                endif;
                            ?>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-secondary">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-12 col-md-6 col-lg-6">
                    <?php
                        $copyright_text = get_field('copyright_text', 'option');
                        if($copyright_text) :
                            echo '<span class="fz-14">'.wp_kses_post( $copyright_text ).'</span>';
                        endif;
                    ?>
                </div>

                <div class="col-sm-12 col-md-6 col-lg-6">
                    <?php if ( has_nav_menu('legal-menu') ) : ?>
                        <nav>
                            <?php
                                wp_nav_menu( array(
                                    'theme_location' => 'legal-menu',
                                    'container'      => false,
                                    'menu_class'     => 'list-unstyled footer__copyright-links d-flex flex-wrap justify-content-end mb-0',
                                    'depth'          => 1,
                                    'fallback_cb'    => false,
                                ) );
                            ?>
                        </nav>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</footer>

<button id="scrollTopBtn"><i class="fas fa-long-arrow-alt-up"></i></button>

<?php wp_footer(); ?>
</body>
</html>
