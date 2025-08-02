<?php
  $block_faqs = get_field('faq_items');

  if(!$block_faqs) return;
?>

<section class="block-faq">
  <?php foreach($block_faqs as $index => $faq): ?>
    <?php $slug = sanitize_title($faq['question']); ?>
    <article class="block-faq-item">
      <h2
        class="block-faq-question <?= $index === 0 ? 'open' : ''; ?>"
        data-href="#<?= $slug; ?>">
        <?= $faq['question']; ?>
      </h2>
      <div
        class="block-faq-answer <?= $index === 0 ? 'open' : ''; ?>"
        id="#<?= $slug; ?>">
        <?= $faq['answer']; ?>
      </div>
    </article>
  <?php endforeach; ?>
</section>