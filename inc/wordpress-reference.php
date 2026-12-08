<?php
/** Content adapter for the supplied wp-new.html components. */
if (!defined('ABSPATH')) exit;
function di_wp_reference_service_defaults() {
    return array(
        array('title'=>'Custom Theme Development','desc'=>'Purpose-built themes that bring your brand to life with flexible, reusable content layouts.','tags'=>'Gutenberg blocks, Figma to WP, Reusable templates'),
        array('title'=>'WooCommerce Builds','desc'=>'Considered storefronts with clear product journeys, checkout and payment integrations.','tags'=>'Checkout flow, Product catalogues, Gateways'),
        array('title'=>'Plugin & API Development','desc'=>'Connect WordPress to your CRM, booking tools and business systems with custom integrations.','tags'=>'REST API, Webhooks, CRM sync'),
        array('title'=>'Speed & Core Web Vitals','desc'=>'Review scripts, caching and image delivery to improve the experience across devices.','tags'=>'Performance audits, CDN, Image delivery'),
        array('title'=>'Security & Maintenance','desc'=>'Plan updates, backups and compatibility checks around the needs of your website.','tags'=>'Updates, Backups, Ongoing care'),
    );
}
/** ACF repeaters can return false, a row count, or arrays of rows. */
function di_wp_reference_rows($value) {
    return is_array($value)?array_values(array_filter($value,'is_array')):array();
}
/** Existing website testimonials carried with the template for new installations. */
function di_wp_reference_review_defaults() {
    $quote='DI Infotech gave our textile brand a complete digital transformation. Their SEO expertise brought us top rankings, while the newly developed website improved conversions and credibility. Their results-focused approach, combined with timely execution, helped us capture more market share and boost profitability.';
    return array(
        array('title'=>'Built Our Ecommerce Brand with SEO & Website Excellence','quote'=>$quote,'name'=>'Naman Prakash','role'=>''),
        array('title'=>'Revamped Our Textile Brand with Website & SEO Success','quote'=>$quote,'name'=>'Brijesh Rawat','role'=>''),
    );
}
function di_wp_reference_config() {
    $services=get_field('di_wp_ref_services');
    if (!metadata_exists('post',get_the_ID(),'di_wp_ref_services')) $services=di_wp_reference_service_defaults();
    $services=array_map(static function($row){return array('title'=>trim((string)($row['title']??'')),'desc'=>trim((string)($row['desc']??'')),'tags'=>array_values(array_filter(array_map('trim',explode(',', $row['tags']??'')))));},di_wp_reference_rows($services));
    $services=array_values(array_filter($services,static function($row){return $row['title']!==''||$row['desc']!=='';}));
    if (!$services) {
        $services=array_map(static function($row){
            return array(
                'title'=>$row['title'],
                'desc'=>$row['desc'],
                'tags'=>array_values(array_filter(array_map('trim',explode(',',$row['tags'])))),
            );
        }, di_wp_reference_service_defaults());
    }
    $projects=array();
    $selection=metadata_exists('post',get_the_ID(),'di_wp_projects')?get_field('di_wp_projects'):array('Beetel','DFX Logistics','Siddharya Wellness','FIP');
    foreach(di_wp_service_projects() as $project){
        if(!in_array($project['website_title']??'',is_array($selection)?$selection:array(),true))continue;
        $image=$project['website_image']??'';
        $url=is_array($image)?($image['url']??''):(is_numeric($image)?wp_get_attachment_image_url((int)$image,'large'):$image);
        $projects[]=array('title'=>$project['website_title'],'category'=>'Client website','url'=>esc_url_raw($url),'href'=>esc_url_raw($project['website_url']),'metric'=>'Visit website');
    }
    $plans=di_wp_reference_plans();
    $reviews=array();
    // Legacy shared testimonials are stored as an ACF group, not a repeater.
    // Read the existing option rows when the group wrapper has no saved value.
    $count=min(100,(int)get_option('options_our_testimonials_valuable_testimonials',0));
    for($i=0;$i<$count;$i++){
        $prefix='options_our_testimonials_valuable_testimonials_'.$i.'_';
        $title=wp_strip_all_tags(get_option($prefix.'heading',''));
        $quote=trim(wp_strip_all_tags(get_option($prefix.'description','')));
        if(!$quote||!preg_match('/website|web development|wordpress|ecommerce|e-commerce/i',$title.' '.$quote))continue;
        $reviews[]=array('title'=>$title,'quote'=>$quote,'name'=>wp_strip_all_tags(get_option($prefix.'user_name','')),'role'=>wp_strip_all_tags(get_option($prefix.'user_designation','')));
    }
    $custom_reviews=array_values(array_filter(di_wp_reference_rows(get_field('di_wp_reviews')),static function($r){return !empty($r['quote'])&&!empty($r['name']);}));
    if($custom_reviews) $reviews=$custom_reviews;
    $reviews=array_values(array_filter(di_wp_reference_rows($reviews),static function($r){return !empty($r['quote'])&&!empty($r['name']);}));
    if(!$reviews) $reviews=di_wp_reference_review_defaults();
    $faqs=array_values(array_filter(di_wp_reference_rows(di_wp_service_value('faqs')),static function($r){return !empty($r['title'])&&!empty($r['text']);}));
    if(!$faqs) $faqs=di_wp_service_defaults()['faqs'];
    $process=array_map(static function($r){return array('title'=>trim((string)($r['title']??'')),'desc'=>trim((string)($r['text']??'')));},di_wp_reference_rows(di_wp_service_value('process')));
    $process=array_values(array_filter($process,static function($row){return $row['title']!==''||$row['desc']!=='';}));
    if (!$process) $process=array_map(static function($row){return array('title'=>$row['title'],'desc'=>$row['text']);},di_wp_service_defaults()['process']);
    return array('reviews'=>$reviews,'faqs'=>$faqs,'faqHeading'=>di_wp_service_value('faq_heading')?:di_wp_service_defaults()['faq_heading'],'contactUrl'=>home_url('/contact/'),'intro'=>di_wp_service_value('intro'),'ctaText'=>di_wp_service_value('cta_text'),'services'=>$services,'process'=>$process,'projects'=>$projects,'packages'=>$plans,'benefits'=>di_wp_reference_rows(di_wp_service_value('benefits')));
}
add_action('acf/init',static function(){
    if(!function_exists('acf_add_local_field_group'))return;
    di_wp_collect_field_group(array('key'=>'group_di_wp_reviews','title'=>'WordPress Development - Client Reviews','fields'=>array(array('key'=>'field_di_wp_reviews','name'=>'di_wp_reviews','label'=>'Reviews (HTML: .di-review-grid)','type'=>'repeater','layout'=>'block','instructions'=>'Add genuine website-development feedback. These written reviews replace the matching shared website reviews. No videos are shown.','sub_fields'=>array(array('key'=>'field_di_wp_review_title','name'=>'title','label'=>'Review heading','type'=>'text'),array('key'=>'field_di_wp_review_quote','name'=>'quote','label'=>'Client feedback','type'=>'textarea','rows'=>3),array('key'=>'field_di_wp_review_name','name'=>'name','label'=>'Client name','type'=>'text'),array('key'=>'field_di_wp_review_role','name'=>'role','label'=>'Company / designation','type'=>'text')))),'location'=>array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-wordpress-development.php')))));
    di_wp_collect_field_group(array('key'=>'group_di_wp_reference','title'=>'WordPress Reference Design - Service Cards','fields'=>array(array('key'=>'field_di_wp_ref_services','name'=>'di_wp_ref_services','label'=>'Service cards (What we do section)','type'=>'repeater','layout'=>'block','instructions'=>'The supplied design uses five service cards plus its enquiry card. Tags are separated by commas.','sub_fields'=>array(array('key'=>'field_di_wp_ref_title','name'=>'title','label'=>'Heading','type'=>'text'),array('key'=>'field_di_wp_ref_desc','name'=>'desc','label'=>'Description','type'=>'textarea','rows'=>2),array('key'=>'field_di_wp_ref_tags','name'=>'tags','label'=>'Tags','type'=>'text')))),'location'=>array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-wordpress-development.php')))));
    add_filter('acf/load_value/key=field_di_wp_ref_services',static function($value,$post_id){
        if(null!==$value||metadata_exists('post',$post_id,'di_wp_ref_services'))return $value;
        return array_map(static function($r){return array('field_di_wp_ref_title'=>$r['title'],'field_di_wp_ref_desc'=>$r['desc'],'field_di_wp_ref_tags'=>$r['tags']);},di_wp_reference_service_defaults());
    },10,2);
});
// Page-specific assets extend the shared theme header, footer and navigation.
add_action('wp_enqueue_scripts',static function(){
    if(!is_page_template('page-wordpress-development.php'))return;
    wp_enqueue_style('di-wordpress-reference',get_template_directory_uri().'/assets/css/wordpress-reference.css',array('di-wordpress-reference-fonts','di-infotech-style'),substr(md5_file(get_template_directory().'/assets/css/wordpress-reference.css'),0,12));
    // Discover the renderer in the head; defer execution until the page/config is parsed.
    wp_enqueue_script('di-wordpress-reference',get_template_directory_uri().'/assets/js/wordpress-reference.js',array(),substr(md5_file(get_template_directory().'/assets/js/wordpress-reference.js'),0,12),false);
    wp_script_add_data('di-wordpress-reference','strategy','defer');
    if (function_exists('wpcf7_enqueue_scripts')) wpcf7_enqueue_scripts();
    if (function_exists('wpcf7_enqueue_styles')) wpcf7_enqueue_styles();
},PHP_INT_MAX);

function di_wp_reference_plan_defaults() {
    return array(
        array('name'=>'Business','tagline'=>'A focused WordPress website for your business, with a clearly defined design and development scope.','priceLabel'=>"\u{20B9}40,000",'pricePrefix'=>'Starting at','cta'=>'Discuss Business Plan'),
        array('name'=>'Growth','tagline'=>'For businesses that need a broader website experience, additional functionality or integrations.','priceLabel'=>"\u{20B9}70,000",'pricePrefix'=>'Starting at','cta'=>'Discuss Growth Plan'),
        array('name'=>'Enterprise','tagline'=>'For complex websites and tailored requirements. We define the scope with your team and prepare a custom proposal.','priceLabel'=>'Custom Quote','pricePrefix'=>'Tailored to your requirements','cta'=>"Let's Discuss"),
    );
}
function di_wp_reference_plans() {
    $rows=metadata_exists('post',get_the_ID(),'di_wp_pricing')?get_field('di_wp_pricing'):di_wp_reference_plan_defaults();
    $rows=di_wp_reference_rows($rows);
    if(!$rows)$rows=di_wp_reference_plan_defaults();
    $plans=array();
    foreach($rows as $i=>$row){
        $plans[]=array_merge($row,array('period'=>'','highlight'=>1===$i,'features'=>array('Scope agreed before development','Responsive design review','A clear project handover')));
    }
    return $plans;
}
add_action('acf/init',static function(){
    if(!function_exists('acf_add_local_field_group'))return;
    $fields=array();
    foreach(array('name'=>'Plan name','tagline'=>'Description','pricePrefix'=>'Price introduction','priceLabel'=>'Price / custom quote','cta'=>'Button label') as $name=>$label){
        $fields[]=array('key'=>'field_di_wp_pricing_'.$name,'name'=>$name,'label'=>$label,'type'=>'tagline'===$name?'textarea':'text');
    }
    di_wp_collect_field_group(array('key'=>'group_di_wp_pricing','title'=>'WordPress Development - Project Plans','fields'=>array(array('key'=>'field_di_wp_pricing','name'=>'di_wp_pricing','label'=>'Development plans (Project options)','type'=>'repeater','layout'=>'block','sub_fields'=>$fields,'instructions'=>'Website development only. Maintenance and AMC are quoted separately.')),'location'=>array(array(array('param'=>'page_template','operator'=>'==','value'=>'page-wordpress-development.php')))));
    add_filter('acf/load_value/key=field_di_wp_pricing',static function($value,$post_id){
        if(null!==$value||metadata_exists('post',$post_id,'di_wp_pricing'))return $value;
        return array_map(static function($row){$values=array();foreach($row as $key=>$text)$values['field_di_wp_pricing_'.$key]=$text;return $values;},di_wp_reference_plan_defaults());
    },10,2);
});
