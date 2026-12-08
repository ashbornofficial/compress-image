<?php
/**
 * Component: Tool SEO Article
 * Long-form supporting article rendered under the tool workspace.
 * Depends on: assets/css/tool-article.css
 *
 * Expected variables (set before require):
 *   $article_eyebrow  (string)
 *   $article_heading  (string)
 *   $article_intro    (string) - opening paragraph
 *   $article_svg      (string) - inline <svg> illustration markup
 *   $article_svg_alt  (string) - short label shown under the illustration
 *   $article_id       (string) - section id, e.g. 'article'
 *   $article_sections (array of [
 *       'heading' => string,
 *       'body'    => string|array of paragraph strings,
 *       'list'    => array of bullet strings (optional),
 *   ])
 */
$article_eyebrow  = $article_eyebrow ?? 'Learn more';
$article_heading  = $article_heading ?? 'About this tool';
$article_intro    = $article_intro ?? '';
$article_svg      = $article_svg ?? '';
$article_svg_alt  = $article_svg_alt ?? '';
$article_id       = $article_id ?? 'article';
$article_sections = $article_sections ?? [];
?>
<section class="article section-pad" id="<?php echo htmlspecialchars($article_id); ?>" aria-labelledby="<?php echo htmlspecialchars($article_id); ?>-heading">
  <div class="container article__container">

    <div class="section-head" data-reveal>
      <p class="eyebrow"><?php echo htmlspecialchars($article_eyebrow); ?></p>
      <h2 class="section-heading" id="<?php echo htmlspecialchars($article_id); ?>-heading"><?php echo htmlspecialchars($article_heading); ?></h2>
    </div>

    <div class="article__layout">
      <div class="article__body" data-reveal>
        <?php if ($article_intro): ?>
          <p class="article__lead"><?php echo htmlspecialchars($article_intro); ?></p>
        <?php endif; ?>

        <?php foreach ($article_sections as $section): ?>
          <h3 class="article__h3"><?php echo htmlspecialchars($section['heading']); ?></h3>
          <?php
            $body = $section['body'] ?? '';
            $paras = is_array($body) ? $body : [$body];
            foreach ($paras as $p):
              if ($p === '') continue;
          ?>
            <p><?php echo htmlspecialchars($p); ?></p>
          <?php endforeach; ?>

          <?php if (!empty($section['list'])): ?>
            <ul class="article__list">
              <?php foreach ($section['list'] as $li): ?>
                <li><?php echo htmlspecialchars($li); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>

      <?php if ($article_svg): ?>
        <figure class="article__visual" data-reveal>
          <?php echo $article_svg; ?>
          <?php if ($article_svg_alt): ?>
            <figcaption><?php echo htmlspecialchars($article_svg_alt); ?></figcaption>
          <?php endif; ?>
        </figure>
      <?php endif; ?>
    </div>

  </div>
</section>
<?php
unset($article_eyebrow, $article_heading, $article_intro, $article_svg, $article_svg_alt, $article_id, $article_sections, $body, $paras, $section, $p, $li);
?>
