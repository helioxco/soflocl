<div class="single-content-full">
  <div class="bs-desc">
    <?php
    // Display post content.
    the_content();

    // Paginated content navigation.
    wp_link_pages([
      'before'      => '<div class="page-links">' . esc_html__('Pages:', 'entro'),
      'after'       => '</div>',
      'link_before' => '<span class="page-number">',
      'link_after'  => '</span>',
    ]);
    ?>
  </div>

  <?php if (has_tag()) : ?>
    <div class="bs-info single-page-info tags">
      <span class="tags-title"><?php echo esc_html__('Tags:', 'entro'); ?></span>
      <?php
      // Output tags with a comma separator.
      the_tags('', ', ', '');
      ?>
    </div>
  <?php endif; ?>
</div>
