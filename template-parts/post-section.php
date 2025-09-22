<?php
/**
 * Template Part: Post Section (3-up slider, shows 4th on slide)
 * Path: template-parts/post-section.php
 */

$heading     = get_theme_mod('post_section_heading', __('OUR LATEST NEWS','yourtextdomain'));
$subheading  = get_theme_mod('post_section_subheading', __('Latest trends and inspiration in interior design.','yourtextdomain'));

$chosen_ids = array_filter([
    absint(get_theme_mod('post_section_post_1')),
    absint(get_theme_mod('post_section_post_2')),
    absint(get_theme_mod('post_section_post_3')),
    absint(get_theme_mod('post_section_post_4')),
]);

$args = [
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 4,
];

if ( ! empty($chosen_ids) ) {
    // Keep order as picked; pad with latest posts if fewer than 4 chosen
    $args = [
        'post_type'      => 'post',
        'post_status'    => 'publish',
        'posts_per_page' => 4,
        'post__in'       => $chosen_ids,
        'orderby'        => 'post__in',
    ];
    $query = new WP_Query( $args );

    if ( $query->post_count < 4 ) {
        // top up with recent posts not already included
        $needed = 4 - $query->post_count;
        $extra  = new WP_Query([
            'post_type'      => 'post',
            'post_status'    => 'publish',
            'posts_per_page' => $needed,
            'post__not_in'   => $chosen_ids,
        ]);
    }
} else {
    $query = new WP_Query( $args );
}

$posts_list = [];
if ( isset($query) && $query->have_posts() ) {
    while ( $query->have_posts() ) { $query->the_post(); $posts_list[] = get_the_ID(); }
    wp_reset_postdata();
}
if ( isset($extra) && $extra->have_posts() ) {
    while ( $extra->have_posts() ) { $extra->the_post(); $posts_list[] = get_the_ID(); }
    wp_reset_postdata();
}

// Fetch post objects in $posts_list order
$posts_objects = [];
foreach ($posts_list as $pid) {
    $posts_objects[] = get_post($pid);
}
?>

<section class="post-section" id="post-section">
  <div class="post-section__head">
    <h2 class="post-section__title"><?php echo esc_html($heading); ?></h2>
    <?php if ( $subheading ) : ?>
      <p class="post-section__subtitle"><?php echo esc_html($subheading); ?></p>
    <?php endif; ?>
  </div>

  <div class="post-section__slider" data-slides="3">
    <button class="post-section__nav post-section__nav--prev" aria-label="<?php esc_attr_e('Previous', 'yourtextdomain'); ?>">&#10094;</button>

    <div class="post-section__track-viewport" aria-live="polite">
      <ul class="post-section__track">
        <?php foreach ( $posts_objects as $post_obj ) :
            setup_postdata($post_obj);
            $pid = $post_obj->ID;
            $permalink = get_permalink($pid);
            $thumb = get_the_post_thumbnail_url($pid, 'large');
            $thumb = $thumb ?: get_template_directory_uri().'/assets/img/placeholder-1200x800.png';
            $day  = get_the_date('d', $pid);
            $mon  = strtoupper(get_the_date('M', $pid));
            $cats = get_the_category($pid);
            $cat_labels = [];
            foreach($cats as $c){ $cat_labels[] = $c->name; }
            $cat_text = implode(', ', $cat_labels);
            $author_id = $post_obj->post_author;
            $author_name = get_the_author_meta('display_name', $author_id);
            $comments = get_comments_number($pid);
            ?>
            <li class="post-card">
              <article class="post-card__inner">
                <a class="post-card__thumb" href="<?php echo esc_url($permalink); ?>">
                  <img src="<?php echo esc_url($thumb); ?>" alt="<?php echo esc_attr(get_the_title($pid)); ?>">
                  <span class="post-card__date-badge">
                    <span class="post-card__date-day"><?php echo esc_html($day); ?></span>
                    <span class="post-card__date-mon"><?php echo esc_html($mon); ?></span>
                  </span>
                </a>

                <div class="post-card__body">
                  <?php if ( $cat_text ) : ?>
                    <div class="post-card__cats"><?php echo esc_html($cat_text); ?></div>
                  <?php endif; ?>

                  <h3 class="post-card__title">
                    <a href="<?php echo esc_url($permalink); ?>">
                      <?php echo esc_html( get_the_title($pid) ); ?>
                    </a>
                  </h3>

                  <div class="post-card__meta">
                    <span class="post-card__by"><?php esc_html_e('Posted by','yourtextdomain'); ?></span>
                    <span class="post-card__author-avatar"><?php echo get_avatar($author_id, 24); ?></span>
                    <span class="post-card__author-name"><?php echo esc_html($author_name); ?></span>
                    <span class="post-card__sep">&bull;</span>
                    <span class="post-card__comments" aria-label="<?php echo esc_attr(sprintf(_n('%s comment','%s comments',$comments,'yourtextdomain'), $comments)); ?>">
                      <?php echo intval($comments); ?>
                    </span>
                  </div>

                  <p class="post-card__excerpt">
                    <?php echo esc_html( wp_trim_words( get_the_excerpt($pid), 26, '…' ) ); ?>
                  </p>

                  <p class="post-card__more">
                    <a class="post-card__link" href="<?php echo esc_url($permalink); ?>"><?php esc_html_e('CONTINUE READING','yourtextdomain'); ?></a>
                  </p>
                </div>
              </article>
            </li>
        <?php endforeach; wp_reset_postdata(); ?>
      </ul>
    </div>

    <button class="post-section__nav post-section__nav--next" aria-label="<?php esc_attr_e('Next', 'yourtextdomain'); ?>">&#10095;</button>
  </div>

  <script>
  (function(){
    const root = document.currentScript.parentElement;
    const viewport = root.querySelector('.post-section__track-viewport');
    const track = root.querySelector('.post-section__track');
    const items = root.querySelectorAll('.post-card');
    const prev = root.querySelector('.post-section__nav--prev');
    const next = root.querySelector('.post-section__nav--next');

    let index = 0;

    function slidesPerView(){
      return window.matchMedia('(max-width: 900px)').matches ? 1 :
             window.matchMedia('(max-width: 1200px)').matches ? 2 : 3;
    }
    function update(){
      const spv = slidesPerView();
      const maxIndex = Math.max(0, items.length - spv); // for 4 items & 3 per view => 1
      index = Math.max(0, Math.min(index, maxIndex));
      const pct = -(100 / spv) * index;
      track.style.transform = 'translateX(' + pct + '%)';
      prev.disabled = (index === 0);
      next.disabled = (index === maxIndex);
    }
    prev.addEventListener('click', ()=>{ index--; update(); });
    next.addEventListener('click', ()=>{ index++; update(); });
    window.addEventListener('resize', update);
    update();
  })();
  </script>
</section>
