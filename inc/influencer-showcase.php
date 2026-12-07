<?php
/** Campaign proof and creator categories, exclusively for the influencer service. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function di_is_influencer_service() {
    return is_singular( array( 'services', 'page' ) ) && 'influencer-marketing' === get_post_field( 'post_name', get_queried_object_id() );
}

function di_influencer_showcase_defaults() {
    return array(
        'heading' => 'The right creators. Real audience impact.',
        'intro' => 'Connect with creators across niches and audience sizes, from nano and micro influencers to macro creators and celebrities.',
        'categories' => "Food & cooking\nBeauty & skincare\nFashion & lifestyle\nParenting & family\nHealth & fitness\nTravel\nTechnology\nBusiness & education",
        'campaigns' => array(
            array( 'title' => 'Cooking with Just Organik', 'brand' => 'Featuring Womancart', 'views' => '1.5M', 'poster' => 0, 'url' => 'https://www.instagram.com/reels/DbF-anlJiyM/' ),
            array( 'title' => 'Womancart to rescue!', 'brand' => 'Womancart collaboration', 'views' => '844K', 'poster' => 0, 'url' => 'https://www.instagram.com/reels/Dc-5hTRJsZu/' ),
        ),
    );
}

// Missing fields use starter content; deliberately cleared saved fields stay empty.
function di_influencer_showcase_value( $name ) {
    $defaults = di_influencer_showcase_defaults();
    if ( function_exists( 'get_field' ) && metadata_exists( 'post', get_queried_object_id(), 'di_influencer_' . $name ) ) {
        return get_field( 'di_influencer_' . $name, get_queried_object_id() );
    }
    return $defaults[ $name ] ?? '';
}

add_action( 'wp_enqueue_scripts', static function () {
    if ( di_is_influencer_service() ) {
        wp_enqueue_style( 'di-influencer-showcase', get_template_directory_uri() . '/assets/css/influencer-showcase.css', array( 'di-infotech-style' ), filemtime( get_template_directory() . '/assets/css/influencer-showcase.css' ) );
    }
}, 30 );

add_action( 'acf/init', static function () {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) { return; }
    $locations = array();
    foreach ( array( 'services', 'page' ) as $type ) {
        $page = get_page_by_path( 'influencer-marketing', OBJECT, $type );
        if ( $page ) { $locations[] = array( array( 'param' => 'post', 'operator' => '==', 'value' => (string) $page->ID ) ); }
    }
    if ( ! $locations ) { return; }
    $defaults = di_influencer_showcase_defaults();
    $fields = array(
        array( 'key'=>'field_di_influencer_hide', 'name'=>'di_influencer_hide', 'label'=>'Hide section (HTML: .influencer-showcase)', 'type'=>'true_false', 'ui'=>1, 'default_value'=>0 ),
    );
    foreach ( array( 'heading'=>'text', 'intro'=>'textarea', 'categories'=>'textarea' ) as $name => $type ) {
        $fields[] = array( 'key'=>'field_di_influencer_'.$name, 'name'=>'di_influencer_'.$name, 'label'=>ucfirst($name).' (HTML: .influencer-showcase)', 'type'=>$type, 'default_value'=>$defaults[$name], 'instructions'=>'categories' === $name ? 'One creator category per line. Keep only categories your team can supply.' : '' );
    }
    $children = array();
    foreach ( array( 'title'=>'text', 'brand'=>'text', 'views'=>'text', 'poster'=>'image', 'url'=>'url' ) as $name => $type ) {
        $field = array( 'key'=>'field_di_influencer_campaign_'.$name, 'name'=>$name, 'label'=>ucfirst($name).' (HTML: .influencer-showcase__card)', 'type'=>$type, 'required'=>0 );
        if ( 'image' === $type ) { $field['return_format']='id'; $field['preview_size']='medium'; }
        if ( 'views' === $name ) { $field['instructions']='Views recorded in the screenshot, e.g. 1.5M. These are not live Instagram statistics.'; }
        $children[] = $field;
    }
    $fields[] = array( 'key'=>'field_di_influencer_campaigns', 'name'=>'di_influencer_campaigns', 'label'=>'Campaigns (HTML: .influencer-showcase__campaigns)', 'type'=>'repeater', 'layout'=>'block', 'button_label'=>'Add campaign', 'sub_fields'=>$children, 'instructions'=>'Add a poster screenshot, campaign title, recorded view count and Instagram link. Clearing all rows hides the campaign cards.' );
    acf_add_local_field_group( array( 'key'=>'group_di_influencer_showcase', 'title'=>'Influencer Marketing — Creator Network & Campaigns', 'fields'=>$fields, 'location'=>$locations ) );
} );

// Present editable starter rows without writing or overwriting any saved content.
add_filter( 'acf/load_value/key=field_di_influencer_campaigns', static function ( $value, $post_id ) {
    if ( null !== $value || metadata_exists( 'post', $post_id, 'di_influencer_campaigns' ) ) { return $value; }
    $rows = array();
    foreach ( di_influencer_showcase_defaults()['campaigns'] as $campaign ) {
        $row = array();
        foreach ( $campaign as $name => $content ) { $row['field_di_influencer_campaign_'.$name] = $content; }
        $rows[] = $row;
    }
    return $rows;
}, 10, 2 );
