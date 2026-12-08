<?php
/** Dedicated WordPress service content and editor. */
if (!defined('ABSPATH')) { exit; }
/** Collect existing definitions without registering competing editor panels. */
function di_wp_collect_field_group($group) {
    $GLOBALS['di_wp_field_groups'][$group['key']]=$group;
}
function di_wp_service_projects() {
    $value=function_exists('get_field')?get_field('website_portfolio','option'):array();
    $projects=is_array($value)?array_values(array_filter($value,'is_array')):array();
    foreach(array(
        array('DFX Logistics','https://dfxlogistics.in/','DFX LOGO','dfx-logistics'),
        array('Siddharya Wellness','https://siddharyawellness.com/','siddharya-logo','siddharya-wellness'),
        array('FIP','https://fiponline.org/','FIP LOGO','fip'),
    ) as $entry){
        if(in_array($entry[0],array_column($projects,'website_title'),true))continue;
        $screenshot='/assets/img/wordpress-projects/'.$entry[3].'.webp';
        $image_path=get_template_directory().$screenshot;
        if(!is_file($image_path)||!is_readable($image_path))continue;
        $dimensions=getimagesize($image_path);
        if(!$dimensions)continue;
        $projects[]=array('website_title'=>$entry[0],'website_url'=>$entry[1],'website_image'=>array('url'=>get_template_directory_uri().$screenshot,'width'=>$dimensions[0],'height'=>$dimensions[1]),'logo_only'=>false);
    }
    return $projects;
}
function di_wp_service_defaults() {
    return array(
        'packages'=>array(
            array('title'=>'Launch a new website','text'=>'For businesses building a focused WordPress presence. We scope the design, page templates, content and integrations before preparing your proposal.'),
            array('title'=>'Redesign or expand','text'=>'For established websites ready for a new experience, ecommerce or custom functionality. Start with an assessment of the existing site and your next priorities.'),
            array('title'=>'Maintain and improve','text'=>'For teams that need ongoing WordPress care. Agree the update, backup, compatibility and support requirements that fit your website.'),
        ),
        'eyebrow'=>'WORDPRESS DEVELOPMENT COMPANY IN DELHI',
        'heading'=>'Your next chapter. Built on WordPress.',
        'intro'=>'A website that feels like your brand, works for your customers, and puts your team in control. DI Infotech builds custom WordPress websites for businesses in Delhi NCR and beyond.',
        'services_heading'=>'WordPress development, built around your business.',
        'services'=>array(
            array('title'=>'Custom WordPress websites','text'=>'Turn your brand and customer journeys into a purpose-built website. We plan page structure, responsive layouts and clear enquiry paths around the way your business works.'),
            array('title'=>'Custom themes & editable blocks','text'=>'Reusable content blocks and carefully structured ACF fields make everyday updates straightforward. Choose a block-based or custom theme approach to suit your editing workflow.'),
            array('title'=>'WooCommerce development','text'=>'Create a store with considered product pages, navigation, checkout and payment integrations. We define shipping, tax and catalogue requirements with you before development.'),
            array('title'=>'Redesigns & WordPress migrations','text'=>'Move from an outdated site with a plan for content, media and URLs. Redirect mapping, staging reviews and launch checks help protect existing customer journeys.'),
            array('title'=>'Integrations & custom functionality','text'=>'Connect enquiry forms, CRM workflows, booking tools and external services. We assess existing plugins first and build custom functionality where the requirements call for it.'),
            array('title'=>'Performance & ongoing care','text'=>'Review image delivery, caching, plugin overhead and frontend loading. Agree an ongoing plan for updates, backups and compatibility checks after launch.'),
        ),
        'benefits_heading'=>'Easy to use. Ready to evolve.',
        'benefits'=>array(
            array('title'=>'A website your team can manage','text'=>'Update services, images, team profiles and landing pages through a clearly organised editor, with guidance at handover.'),
            array('title'=>'SEO foundations from the start','text'=>'Logical headings, crawlable navigation, descriptive URLs and responsive layouts support your search strategy. We coordinate redirects when existing URLs change.'),
            array('title'=>'A practical performance plan','text'=>'Right-sized images, selective scripts and suitable caching are part of the build. We test key templates on mobile and desktop rather than relying on a homepage score alone.'),
            array('title'=>'Ownership and a clear handover','text'=>'Your project includes an agreed scope, account access and deployment handover. Third-party licences, hosting and ongoing maintenance are discussed separately.'),
        ),
        'process_heading'=>'From first conversation to a confident launch.',
        'process'=>array(
            array('title'=>'Discover & define','text'=>'Map your audience, business goals, content, integrations and editing needs. Agree the deliverables and responsibilities.'),
            array('title'=>'Design the experience','text'=>'Review page structure and visual concepts, with mobile layouts and conversion paths considered from the outset.'),
            array('title'=>'Build & connect','text'=>'Develop the templates and editor, populate approved content, and connect the agreed business tools in staging.'),
            array('title'=>'Test, launch & hand over','text'=>'Check forms, links, responsive layouts and key user journeys. Complete launch checks and show your team how to manage the site.'),
        ),
        'faq_heading'=>'Your WordPress project, explained.',
        'faqs'=>array(
            array('title'=>'How much does a WordPress website cost?','text'=>'Cost depends on the number of unique templates, design requirements, content migration, ecommerce features and integrations. Share your brief and existing site so we can prepare an itemised scope. Hosting, paid licences and ongoing support should be clearly identified in the proposal.'),
            array('title'=>'How long will development take?','text'=>'We confirm the schedule after reviewing your scope. A focused business website has different requirements from a large catalogue or custom integration. Content availability, feedback rounds and third-party access also affect the launch date.'),
            array('title'=>'Will we be able to update the site ourselves?','text'=>'Yes. We plan the editing experience around the content you need to manage, using reusable blocks or structured fields. Handover covers the agreed editing workflows so your team can make routine updates.'),
            array('title'=>'Can you redesign our existing WordPress website?','text'=>'Yes. We first review the current templates, plugins, content and URL structure. The redesign is developed in staging, with a migration and redirect plan where needed before switching the live site.'),
            array('title'=>'Will the website rank on Google?','text'=>'A well-built site supports SEO, but development alone cannot guarantee rankings. Content quality, competition, authority and ongoing optimisation also matter. We can coordinate WordPress development with a separate SEO strategy.'),
            array('title'=>'Do you offer maintenance after launch?','text'=>'Ongoing care can be scoped separately, including updates, backups, compatibility checks and agreed support. We clarify what is included, response expectations and third-party costs before you choose a plan.'),
        ),
        'cta_heading'=>'Let’s build a WordPress site you’re proud to share.',
        'cta_text'=>'Tell us what you want to launch, improve or replace. Share your existing website and the features that matter most.',
        'cta_label'=>'Discuss your WordPress project',
    );
}
function di_wp_service_value($name) {
    if (function_exists('get_field') && metadata_exists('post',get_the_ID(),'di_wp_'.$name)) { return get_field('di_wp_'.$name); }
    return di_wp_service_defaults()[$name] ?? '';
}
add_filter('body_class',static function($classes){
    if(is_page_template('page-wordpress-development.php')) $classes[]='di-wordpress-reference';
    return $classes;
});
add_action('wp_enqueue_scripts',static function(){
    if(is_page_template('page-wordpress-development.php')) {
        wp_enqueue_style('di-wordpress-reference-fonts','https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Inter:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap',array(),null);
    }
},30);
add_action('acf/init',static function(){
    if(!function_exists('acf_add_local_field_group'))return;
    $fields=array();
    foreach(di_wp_service_defaults() as $name=>$value){
        $field=array('key'=>'field_di_wp_'.$name,'name'=>'di_wp_'.$name,'label'=>ucwords(str_replace('_',' ',$name)).' (HTML: .wp-service)','required'=>0);
        if(is_array($value)){
            $field['type']='repeater';$field['layout']='block';$field['button_label']='Add item';
            $field['sub_fields']=array(array('key'=>'field_di_wp_'.$name.'_title','name'=>'title','label'=>'Heading / question','type'=>'text'),array('key'=>'field_di_wp_'.$name.'_text','name'=>'text','label'=>'Description / answer','type'=>'textarea','rows'=>3));
            add_filter('acf/load_value/key=field_di_wp_'.$name,static function($current,$post_id)use($name,$value){
                if(null!==$current||metadata_exists('post',$post_id,'di_wp_'.$name))return $current;
                return array_map(static function($row)use($name){return array('field_di_wp_'.$name.'_title'=>$row['title'],'field_di_wp_'.$name.'_text'=>$row['text']);},$value);
            },10,2);
        }else{$field['type']=in_array($name,array('intro','cta_text'))?'textarea':'text';$field['default_value']=$value;}
        $fields[]=$field;
    }
    $choices=array();
    foreach(di_wp_service_projects() as $project){
        if(!empty($project['website_title'])) { $choices[$project['website_title']]=$project['website_title']; }
    }
    $fields[]=array('key'=>'field_di_wp_projects','name'=>'di_wp_projects','label'=>'Featured websites (HTML: .wp-service__portfolio)','type'=>'select','multiple'=>1,'ui'=>1,'allow_null'=>1,'return_format'=>'value','choices'=>$choices,'default_value'=>array('Beetel','DFX Logistics','Siddharya Wellness','FIP'),'instructions'=>'Select featured websites. Projects in Portfolio Settings use their screenshots; additional featured brands use their Media Library logos until a matching project is added there. Clear the selection to hide this section.');
    di_wp_collect_field_group(array('key'=>'group_di_wordpress_service','title'=>'WordPress Development — Page Content','fields'=>$fields,'location'=>array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-wordpress-development.php')))));
});

require_once __DIR__.'/wordpress-reference.php';
require_once __DIR__.'/wordpress-fields.php';
