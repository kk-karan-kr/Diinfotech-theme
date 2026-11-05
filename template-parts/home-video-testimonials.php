<?php
$stories = di_home_video_testimonials();
if (!$stories) { return; }
$heading = function_exists('get_field') ? get_field('home_video_heading', 'option') : '';
$intro = function_exists('get_field') ? get_field('home_video_intro', 'option') : '';
?>
<section class="home-video-stories margin_top" aria-labelledby="home-video-title">
  <div class="container">
    <div class="home-video-stories__header heading">
      <span class="home-video-stories__eyebrow">CLIENT EXPERIENCES</span>
      <h2 id="home-video-title"><?php echo esc_html($heading ?: 'Hear From Our Clients'); ?></h2>
      <p><?php echo esc_html($intro ?: 'Real conversations. First-hand experiences. Hear what working with DI Infotech is like.'); ?></p>
    </div>
    <div class="home-video-stories__grid">
      <?php foreach ($stories as $index=>$story) : if (empty($story['video'])) { continue; } $title = $story['name'] ?: 'Client story '.($index+1); ?>
      <article class="home-video-story">
        <div class="home-video-story__media">
          <video preload="none" playsinline controls data-no-lazy="1" data-skip-lazy="1" data-story-video data-src="<?php echo esc_url($story['video']); ?>" aria-label="<?php echo esc_attr($title); ?>">
            <?php if (!empty($story['captions'])) : ?><track kind="captions" src="<?php echo esc_url($story['captions']); ?>" srclang="<?php echo esc_attr($story['language'] ?: 'en'); ?>" label="Captions" default><?php endif; ?>
          </video>
          <button class="home-video-story__play" type="button" aria-label="<?php echo esc_attr('Play '.$title); ?>">
            <?php if (!empty($story['poster'])) : ?><img src="<?php echo esc_url($story['poster']); ?>" alt="" width="720" height="900" loading="lazy" decoding="async"><?php endif; ?>
            <span class="home-video-story__play-icon" aria-hidden="true">&#9654;</span>
            <span class="home-video-story__watch">Watch client story</span>
          </button>
        </div>
        <div class="home-video-story__caption"><h3><?php echo esc_html($title); ?></h3><?php if (!empty($story['company'])) : ?><p><?php echo esc_html($story['company']); ?></p><?php endif; ?><p class="home-video-story__status" role="status"></p></div>
        <noscript><a href="<?php echo esc_url($story['video']); ?>">Watch <?php echo esc_html($title); ?></a></noscript>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
