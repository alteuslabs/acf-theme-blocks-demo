<?php
  $review_text = get_field('review_text');
  $author_name = get_field('author_name');

  if (empty($review_text)) return;
?>

<blockquote class="block-review-text">
  <p><?= $review_text; ?></p>
  <?php if(!empty($author_name)): ?>
    <cite><?= $author_name; ?></cite>
  <?php endif; ?>
</blockquote>