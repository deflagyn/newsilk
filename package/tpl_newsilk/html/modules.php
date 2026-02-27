<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.newsilk
 */

defined('_JEXEC') or die;

function modChrome_card($module, &$params, &$attribs)
{
    if (empty($module->content)) {
        return;
    }

    echo '<section class="moduletable card">';

    if (!empty($module->showtitle)) {
        echo '<h3>' . htmlspecialchars($module->title, ENT_QUOTES, 'UTF-8') . '</h3>';
    }

    echo $module->content;
    echo '</section>';
}
