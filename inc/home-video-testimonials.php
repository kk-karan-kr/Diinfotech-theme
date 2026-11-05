<?php
/** Homepage video testimonials. Originals are never used for delivery. */
if (!defined('ABSPATH')) { exit; }
function di_home_video_testimonials() {
    $mode = function_exists('get_field') ? get_field('home_video_mode', 'option') : false;
    if ('off' === $mode) { return array(); }
    if ('custom' === $mode) {
        return get_field('home_video_items', 'option') ?: array();
    }
    $items = array();
    $captions = array(
        1 => array('Raakesh', 'Co-Founder & CMO'),
        2 => array('Sushant Rajput', 'CEO'),
        3 => array('Akash Vats', 'Director'),
    );
    foreach (array(3,1,2) as $number) {
        $base = '/assets/video/testimonials/client-'.$number;
        if (!file_exists(get_template_directory().$base.'.mp4')) { continue; }
        $items[] = array('video'=>get_template_directory_uri().$base.'.mp4', 'poster'=>get_template_directory_uri().$base.'.webp', 'name'=>$captions[$number][0], 'company'=>$captions[$number][1]);
    }
    return $items;
}
add_action('acf/init', static function () {
    if (!function_exists('acf_add_local_field_group')) { return; }
    acf_add_local_field_group(array(
        'key'=>'group_di_home_video_testimonials', 'title'=>'Homepage — Client Video Stories',
        'fields'=>array(
            array('key'=>'field_di_home_video_mode','name'=>'home_video_mode','label'=>'Video section (HTML: .home-video-stories)','type'=>'select','choices'=>array('default'=>'Use the three prepared videos','custom'=>'Use editable video list','off'=>'Hide section'),'default_value'=>'default','return_format'=>'value'),
            array('key'=>'field_di_home_video_heading','name'=>'home_video_heading','label'=>'Section heading','type'=>'text','default_value'=>'Hear From Our Clients'),
            array('key'=>'field_di_home_video_intro','name'=>'home_video_intro','label'=>'Introduction','type'=>'textarea','rows'=>2,'default_value'=>'Real conversations. First-hand experiences. Hear what working with DI Infotech is like.'),
            array('key'=>'field_di_home_video_items','name'=>'home_video_items','label'=>'Client videos','type'=>'repeater','layout'=>'block','button_label'=>'Add client video','conditional_logic'=>array(array(array('field'=>'field_di_home_video_mode','operator'=>'==','value'=>'custom'))),'instructions'=>'Use compressed MP4 files and lightweight poster images. Add accurate captions as WebVTT when available. Switching to the editable list replaces the prepared videos.','sub_fields'=>array(
                array('key'=>'field_di_home_video_file','name'=>'video','label'=>'MP4 video','type'=>'file','return_format'=>'url','mime_types'=>'mp4','required'=>1),
                array('key'=>'field_di_home_video_poster','name'=>'poster','label'=>'Poster image','type'=>'image','return_format'=>'url','required'=>1),
                array('key'=>'field_di_home_video_name','name'=>'name','label'=>'Client name / story title','type'=>'text','required'=>1),
                array('key'=>'field_di_home_video_company','name'=>'company','label'=>'Company / designation','type'=>'text'),
                array('key'=>'field_di_home_video_captions','name'=>'captions','label'=>'Captions URL (.vtt)','type'=>'url','instructions'=>'URL of an accurate WebVTT caption file; leave blank until available.'),
                array('key'=>'field_di_home_video_lang','name'=>'language','label'=>'Caption language code','type'=>'text','default_value'=>'en'),
            ))
        ),
        'location'=>array(array(array('param'=>'options_page','operator'=>'==','value'=>'acf-options-home-page')))
    ));
});
