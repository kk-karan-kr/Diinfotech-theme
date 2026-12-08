<?php
/** One editor for the WordPress template; field keys and post meta stay unchanged. */
if (!defined('ABSPATH')) exit;
add_action('acf/init',static function(){
    if(!function_exists('acf_add_local_field_group'))return;
    $groups=$GLOBALS['di_wp_field_groups']??array();
    $fields=array();
    foreach($groups as $group)foreach($group['fields'] as $field)$fields[$field['name']]=$field;
    $sections=array(
        'hero'=>array('Hero',array('di_wp_eyebrow','di_wp_heading','di_wp_intro')),
        'services'=>array('Services / What we do',array('di_wp_ref_services')),
        'process'=>array('Process / How we work',array('di_wp_process_heading','di_wp_process')),
        'work'=>array('Selected work',array('di_wp_projects')),
        'plans'=>array('Project options',array('di_wp_pricing')),
        'reviews'=>array('Client reviews',array('di_wp_reviews')),
        'faqs'=>array('FAQs',array('di_wp_faq_heading','di_wp_faqs')),
        'contact'=>array('Contact CTA',array('di_wp_cta_heading','di_wp_cta_text','di_wp_cta_label')),
        'legacy'=>array('Additional / legacy content',array('di_wp_services_heading','di_wp_services','di_wp_benefits_heading','di_wp_benefits','di_wp_packages')),
    );
    $merged=array();
    foreach($sections as $key=>$section){
        $merged[]=array('key'=>'field_di_wp_tab_'.$key,'label'=>$section[0],'type'=>'tab','placement'=>'left');
        foreach($section[1] as $name){
            if(isset($fields[$name])){$merged[]=$fields[$name];unset($fields[$name]);}
        }
    }
    // Retain any future fields even before a section mapping is added.
    foreach($fields as $field)$merged[]=$field;
    acf_add_local_field_group(array(
        'key'=>'group_di_wordpress_service','title'=>'WordPress Development — Page Editor',
        'fields'=>$merged,'active'=>true,
        'location'=>array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-wordpress-development.php'))),
    ));
    // Override previously imported separate groups without deleting their data.
    foreach(array('group_di_wp_reviews','group_di_wp_reference','group_di_wp_pricing') as $key){
        $group=$groups[$key]??array('key'=>$key);
        $group['fields']=array();$group['active']=false;
        acf_add_local_field_group($group);
    }
},20);
