<?php

/**
 * Icon for a menu item from the ACF "menu_icon" field (Icon Picker, return format: string).
 * The value is either a Dashicons class name or an image URL (Media Library / URL tab).
 */
function spwf_menu_icon( $item ) {
  if ( ! function_exists( 'get_field' ) ) {
    return '';
  }

  $icon = get_field( 'menu_icon', $item );
  if ( ! $icon || ! is_string( $icon ) ) {
    return '';
  }

  if ( strpos( $icon, 'dashicons-' ) === 0 ) {
    return '<span class="icon dashicons ' . esc_attr( $icon ) . '" aria-hidden="true"></span>';
  }

  // Image icons are drawn as a CSS mask so they follow the link colour (white, pink on hover)
  return '<span class="icon icon--mask" style="' . esc_attr( '--icon: url(' . esc_url( $icon ) . ')' ) . '" aria-hidden="true"></span>';
}

/**
 * Walker for the header menu: top level items get an icon, label and dropdown caret,
 * child items render as a plain dropdown list.
 */
class SPWF_Header_Menu_Walker extends Walker_Nav_Menu {

  public function start_lvl( &$output, $depth = 0, $args = null ) {
    $output .= '<ul class="site-nav__dropdown">';
  }

  public function end_lvl( &$output, $depth = 0, $args = null ) {
    $output .= '</ul>';
  }

  public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
    $classes      = empty( $item->classes ) ? array() : array_filter( (array) $item->classes );
    $has_children = in_array( 'menu-item-has-children', $classes, true );
    $is_active    = array_intersect( array( 'current-menu-item', 'current-menu-ancestor', 'current-menu-parent' ), $classes );

    $atts = array(
      'href'   => ! empty( $item->url ) ? $item->url : '',
      'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
      'target' => ! empty( $item->target ) ? $item->target : '',
      'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
    );
    if ( in_array( 'current-menu-item', $classes, true ) ) {
      $atts['aria-current'] = 'page';
    }

    $title = apply_filters( 'the_title', $item->title, $item->ID );

    if ( $depth === 0 ) {
      $is_button    = function_exists( 'get_field' ) && get_field( 'button_type', $item );
      $li_classes   = array( 'site-nav__item' );
      $li_classes[] = $is_button ? 'site-nav__item--cta' : '';
      $li_classes   = array_unique( array_merge( $li_classes, $classes ) );
      $li_classes[] = $has_children ? 'has-dropdown' : '';
      $atts['class'] = 'site-nav__link' . ( $is_active ? ' active' : '' );

      $output .= '<li class="' . esc_attr( implode( ' ', array_filter( $li_classes ) ) ) . '">';
      $output .= '<a' . $this->link_atts( $atts ) . '>';
      $output .= spwf_menu_icon( $item );
      $output .= '<span class="site-nav__label">' . esc_html( $title ) . '</span>';
      if ( $has_children ) {
        $output .= '<i class="fas fa-caret-down" aria-hidden="true"></i>';
      }
      $output .= '</a>';
    } else {
      $output .= '<li class="' . esc_attr( implode( ' ', $classes ) ) . '">';
      $output .= '<a' . $this->link_atts( $atts ) . '>' . esc_html( $title ) . '</a>';
    }
  }

  public function end_el( &$output, $item, $depth = 0, $args = null ) {
    $output .= '</li>';
  }

  private function link_atts( $atts ) {
    $html = '';
    foreach ( $atts as $attr => $value ) {
      if ( $value === '' ) {
        continue;
      }
      $value = $attr === 'href' ? esc_url( $value ) : esc_attr( $value );
      $html .= ' ' . $attr . '="' . $value . '"';
    }
    return $html;
  }
}

/**
 * Admin > Menus: only top level items use the ACF menu fields (icon, button type),
 * so hide them on sub items. The depth class updates live while dragging items.
 */
function spwf_hide_child_menu_acf_fields() {
  echo '<style>.menu-item:not(.menu-item-depth-0) .acf-menu-item-fields { display: none; }</style>';
}
add_action( 'admin_head-nav-menus.php', 'spwf_hide_child_menu_acf_fields' );

/**
 * Sidebar header menu: add the BEM classes used by the sidebar styles to each item and link.
 */
function spwf_sidebar_menu_item_class( $classes, $item, $args ) {
  if ( isset( $args->theme_location ) && $args->theme_location === 'sidebar-header-menu' ) {
    $classes[] = 'sidebar-nav__item';
  }
  return $classes;
}
add_filter( 'nav_menu_css_class', 'spwf_sidebar_menu_item_class', 10, 3 );

function spwf_sidebar_menu_link_atts( $atts, $item, $args ) {
  if ( isset( $args->theme_location ) && $args->theme_location === 'sidebar-header-menu' ) {
    $atts['class'] = trim( ( $atts['class'] ?? '' ) . ' sidebar-nav__link' );
  }
  return $atts;
}
add_filter( 'nav_menu_link_attributes', 'spwf_sidebar_menu_link_atts', 10, 3 );
