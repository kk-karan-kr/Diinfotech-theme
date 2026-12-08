<?php
/** Template Name: WordPress Development
 * Template Post Type: page, services
 * Extends the shared theme with the supplied WordPress page design.
 */
if (!defined('ABSPATH')) exit;
$config = di_wp_reference_config();
$quick_form_id = 0;
if (shortcode_exists('contact-form-7')) {
    $contact_forms = get_posts(array(
        'post_type'      => 'wpcf7_contact_form',
        'post_status'    => 'publish',
        'posts_per_page' => 1,
        'title'         => 'Service page form',
        'no_found_rows' => true,
        'fields'         => 'ids',
    ));
    foreach ($contact_forms as $contact_form_id) {
        if ('Service page form' === get_the_title($contact_form_id)) {
            $quick_form_id = (int) $contact_form_id;
            break;
        }
    }
}
get_header();
?>
<div class="di-wordpress-page-shell">
<main id="root" aria-label="WordPress development services">
    <div style="max-width:1216px;margin:auto;padding:96px 32px;font-family:Inter,sans-serif">
        <h1>WordPress development company in Delhi</h1>
        <p><?php echo esc_html($config['intro']); ?></p>
        <?php foreach ($config['services'] as $service): ?>
        <section>
            <h2><?php echo esc_html($service['title']); ?></h2>
            <p><?php echo esc_html($service['desc']); ?></p>
        </section>
        <?php endforeach; ?>
        <h2>Selected work</h2>
        <?php foreach ($config['projects'] as $project): ?><p><a
                href="<?php echo esc_url($project['href']); ?>"><?php echo esc_html($project['title']); ?></a></p>
        <?php endforeach; ?>
        <a href="<?php echo esc_url($config['contactUrl']); ?>">Discuss your WordPress project</a>
    </div>
</main>
<?php if ($quick_form_id) : ?>
<aside class="di-wp-quick-form" id="di-wp-quick-form" hidden aria-label="Quick WordPress project enquiry">
    <h2>Request a call</h2>
    <p>We’ll be in touch shortly.</p>
    <?php
    $submit_text = 'Request a Call';
    $submit_filter = static function ($tag) use ($submit_text) {
        $type = is_array($tag) ? ($tag['type'] ?? '') : ($tag->type ?? '');
        if ('submit' === $type) {
            if (is_array($tag)) {
                $tag['values'] = array($submit_text);
                $tag['raw_values'] = array($submit_text);
            } else {
                $tag->values = array($submit_text);
                $tag->raw_values = array($submit_text);
            }
        }
        return $tag;
    };
    add_filter('wpcf7_form_tag', $submit_filter);
    try {
        echo do_shortcode(sprintf('[contact-form-7 id="%d" title="Service page form"]', $quick_form_id)); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    } finally {
        remove_filter('wpcf7_form_tag', $submit_filter);
    }
    ?>
</aside>

<?php endif; ?>
</div>
<script id="di-wordpress-design-config">
window.diWordPressDesign =
    <?php echo wp_json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<div id="di-wp-site-footer" tabindex="-1"></div>
<?php get_footer(); ?>
