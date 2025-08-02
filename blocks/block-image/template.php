<?php
  $block_image = get_field('image');
  $block_caption = get_field('caption');

  if(!$block_image) return;
?>

<figure class="block-image">
  <img src="<?= $block_image['url']; ?>" alt="<?= $block_image['alt']; ?>">
  <?php if(!empty($block_caption)): ?>
    <figcaption><?= $block_caption; ?></figcaption>
  <?php endif; ?>
</figure>