<?php

/**
 * Add the "Formats" dropdown to the ACF WYSIWYG Full toolbar
 */
function spwellfort_acf_wysiwyg_toolbars( $toolbars ) {
    if ( isset( $toolbars['Full'][1] ) && ! in_array( 'styleselect', $toolbars['Full'][1], true ) ) {
        $position = array_search( 'formatselect', $toolbars['Full'][1], true );
        array_splice( $toolbars['Full'][1], $position === false ? 0 : $position + 1, 0, 'styleselect' );
    }

    return $toolbars;
}
add_filter( 'acf/fields/wysiwyg/toolbars', 'spwellfort_acf_wysiwyg_toolbars' );

/**
 * Custom elements in the "Formats" dropdown
 */
function spwellfort_tiny_mce_style_formats( $init ) {
    $style_formats = array(
        array(
            'title'  => 'Small',
            'inline' => 'small',
        ),
    );

    $init['style_formats'] = wp_json_encode( $style_formats );

    return $init;
}
add_filter( 'tiny_mce_before_init', 'spwellfort_tiny_mce_style_formats' );

/**
 * Remove the <p> that wpautop wraps around a standalone <small> in ACF WYSIWYG output
 */
function spwellfort_unwrap_small( $value ) {
    if ( is_string( $value ) ) {
        $value = preg_replace( '#<p>\s*(<small>.*?</small>)\s*</p>#s', '$1', $value );
    }

    return $value;
}
add_filter( 'acf/format_value/type=wysiwyg', 'spwellfort_unwrap_small', 20 );

?>
