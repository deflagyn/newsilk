<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;
?>
<div class="lang-inline" role="navigation" aria-label="Language switcher">
  <?php foreach ($list as $language) :
    $activeClass = $language->active ? 'is-active' : '';
    $text = htmlspecialchars($language->sef, ENT_QUOTES, 'UTF-8');
    ?>
    <?php if ($language->active) : ?>
      <span class="<?php echo $activeClass; ?>" aria-current="true"><?php echo strtoupper($text); ?></span>
    <?php else : ?>
      <a class="<?php echo $activeClass; ?>" href="<?php echo htmlspecialchars($language->link, ENT_QUOTES, 'UTF-8'); ?>" hreflang="<?php echo htmlspecialchars($language->lang_code, ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo strtoupper($text); ?>
      </a>
    <?php endif; ?>
  <?php endforeach; ?>
</div>
