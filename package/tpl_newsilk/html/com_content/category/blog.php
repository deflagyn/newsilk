<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;
?>
<section class="blog-list">
  <?php foreach ($this->items as $item) : ?>
    <article class="blog-item" itemscope itemtype="https://schema.org/Article">
      <h2 itemprop="headline">
        <a href="<?php echo $item->link; ?>"><?php echo $this->escape($item->title); ?></a>
      </h2>
      <?php if (!empty($item->introtext)) : ?>
        <div itemprop="description"><?php echo $item->introtext; ?></div>
      <?php endif; ?>
      <a class="btn" href="<?php echo $item->link; ?>">Read article</a>
    </article>
  <?php endforeach; ?>

  <?php if (!empty($this->pagination)) : ?>
    <div class="pagination-wrap"><?php echo $this->pagination->getPagesLinks(); ?></div>
  <?php endif; ?>
</section>
