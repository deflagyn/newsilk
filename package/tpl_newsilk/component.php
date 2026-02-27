<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;

$wa = $this->getWebAssetManager();
$wa->useStyle('tpl_newsilk.template');

$this->setMetaData('viewport', 'width=device-width, initial-scale=1');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="head" />
</head>
<body class="tpl-newsilk component-only">
  <main class="container component-main">
    <jdoc:include type="component" />
  </main>
</body>
</html>
