<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;

$item = $this->item;
?>
<article class="article-full" itemscope itemtype="https://schema.org/Article">
  <?php if (!empty($item->title)) : ?>
    <header class="page-header">
      <h1 itemprop="headline"><?php echo $this->escape($item->title); ?></h1>
      <div class="article-meta">
        <time datetime="<?php echo $item->publish_up; ?>" itemprop="datePublished"><?php echo HTMLHelper::_('date', $item->publish_up, 'DATE_FORMAT_LC3'); ?></time>
      </div>
    </header>
  <?php endif; ?>

  <div class="article-content" itemprop="articleBody">
    <?php echo $item->text; ?>
  </div>
</article>
