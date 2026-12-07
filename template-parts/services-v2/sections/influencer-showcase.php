<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
if ( ! di_is_influencer_service() || ( function_exists('get_field') && get_field('di_influencer_hide') ) ) { return; }
$heading = di_influencer_showcase_value('heading');
$intro = di_influencer_showcase_value('intro');
$categories = array_filter( array_map( 'trim', preg_split( '/\R/', (string) di_influencer_showcase_value('categories') ) ) );
$campaigns = di_influencer_showcase_value('campaigns');
$campaigns = is_array($campaigns) ? array_filter($campaigns, static function($row) { return !empty($row['title']); }) : array();
if ( !$heading && !$intro && !$categories && !$campaigns ) { return; }
?>
<section class="influencer-showcase padding_top_bottom">
    <div class="container">
        <div class="heading influencer-showcase__heading">
            <span class="influencer-showcase__eyebrow">CREATORS & COLLABORATIONS</span>
            <?php if ($heading): ?><h2><?php echo esc_html($heading); ?></h2><?php endif; ?>
            <?php if ($intro): ?><p><?php echo esc_html($intro); ?></p><?php endif; ?>
        </div>
        <?php if ($categories): ?>
        <ul class="influencer-showcase__categories" aria-label="Creator categories">
            <?php foreach ($categories as $category): ?><li><?php echo esc_html($category); ?></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php if ($campaigns): ?>
        <div class="influencer-showcase__campaigns">
            <?php foreach ($campaigns as $campaign): ?>
            <article class="influencer-showcase__card">
                <?php if (!empty($campaign['poster'])): ?>
                <div class="influencer-showcase__poster"><?php echo wp_get_attachment_image((int)$campaign['poster'], 'large', false, array('loading'=>'lazy', 'sizes'=>'(max-width: 767px) 100vw, 280px')); ?></div>
                <?php endif; ?>
                <div class="influencer-showcase__body">
                    <?php if (!empty($campaign['views'])): ?><p class="influencer-showcase__metric"><strong><?php echo esc_html($campaign['views']); ?></strong><span>reel views</span></p><?php endif; ?>
                    <h3><?php echo esc_html($campaign['title']); ?></h3>
                    <?php if (!empty($campaign['brand'])): ?><p><?php echo esc_html($campaign['brand']); ?></p><?php endif; ?>
                    <?php if (!empty($campaign['url'])): ?><a href="<?php echo esc_url($campaign['url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr('Watch '.$campaign['title'].' on Instagram (opens in a new tab)'); ?>">Watch on Instagram <span aria-hidden="true">↗</span></a><?php endif; ?>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <p class="influencer-showcase__note">View counts shown are snapshots from the supplied campaign screenshots, not live statistics. Results vary by campaign.</p>
        <?php endif; ?>
    </div>
</section>
