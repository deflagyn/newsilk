<?php
/**
 * @package     Joomla.Site
 * @subpackage  mod_menu
 */

defined('_JEXEC') or die;

$defaultId = 'menu-' . (int) $module->id;
?>
<ul id="<?php echo $defaultId; ?>" class="menu mod-menu" role="menubar">
<?php foreach ($list as $item) :
    $classes = ['item-' . $item->id];

    if ($item->id == $active_id) {
        $classes[] = 'current';
    }

    if (in_array($item->type, ['alias']) && in_array($item->params->get('aliasoptions'), $path)) {
        $classes[] = 'active';
    }

    if (in_array($item->id, $path)) {
        $classes[] = 'active';
    } elseif ($item->type === 'alias') {
        $aliasToId = $item->params->get('aliasoptions');

        if (count($path) > 0 && $aliasToId == $path[count($path) - 1]) {
            $classes[] = 'active';
        } elseif (in_array($aliasToId, $path)) {
            $classes[] = 'alias-parent-active';
        }
    }

    if ($item->deeper) {
        $classes[] = 'deeper';
        $classes[] = 'parent';
        $classes[] = 'has-submenu';
    }

    if ($item->parent) {
        $classes[] = 'parent';
    }

    if ($item->level === 1) {
        $classes[] = 'root';
    }
?>
    <li class="<?php echo implode(' ', $classes); ?>" role="none">
        <?php
        $title = $item->anchor_title ?: $item->title;
        $attrs = 'class="menu-link" title="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '"';
        if ($item->browserNav == 1) {
            $attrs .= ' target="_blank" rel="noopener noreferrer"';
        }
        echo '<a href="' . htmlspecialchars($item->flink, ENT_QUOTES, 'UTF-8') . '" ' . $attrs . ' role="menuitem">' . htmlspecialchars($item->title, ENT_QUOTES, 'UTF-8') . '</a>';
        ?>

        <?php if ($item->deeper) : ?>
            <button class="submenu-toggle" type="button" aria-expanded="false" aria-label="Toggle submenu">+</button>
            <ul class="sub-menu" role="menu">
        <?php elseif ($item->shallower) : ?>
            <?php echo str_repeat('</ul></li>', $item->level_diff); ?>
        </li>
        <?php else : ?>
            </li>
        <?php endif; ?>
<?php endforeach; ?>
</ul>
