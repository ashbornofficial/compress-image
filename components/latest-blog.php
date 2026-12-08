<?php
/**
 * Component: Latest Blog
 * Renders $blog_posts from includes/config.php.
 * Depends on: assets/css/latest-blog.css
 */
?>
<section class="blog section-pad" aria-labelledby="blog-heading">
  <div class="container">

    <div class="section-head" data-reveal>
      <div>
        <p class="eyebrow">From the blog</p>
        <h2 class="section-heading" id="blog-heading">Latest guides &amp; tips</h2>
      </div>
      <a href="/pages/blog.php" class="btn-ghost blog__view-all">View all posts</a>
    </div>

    <div class="blog__grid">
      <?php foreach ($blog_posts as $post): ?>
        <a class="blog-card card" href="<?php echo htmlspecialchars($post['href']); ?>" data-reveal>
          <div class="blog-card__image-wrap">
            <img src="<?php echo htmlspecialchars($post['image']); ?>"
                 alt="" loading="lazy" width="400" height="220" class="blog-card__image">
            <span class="blog-card__category"><?php echo htmlspecialchars($post['category']); ?></span>
          </div>
          <div class="blog-card__body">
            <p class="blog-card__date"><?php echo htmlspecialchars($post['date']); ?></p>
            <h3 class="blog-card__title"><?php echo htmlspecialchars($post['title']); ?></h3>
            <p class="blog-card__excerpt"><?php echo htmlspecialchars($post['excerpt']); ?></p>
            <span class="btn-ghost blog-card__link">Read more</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>

  </div>
</section>
