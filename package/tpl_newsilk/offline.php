<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;

$wa = $this->getWebAssetManager();
$wa->useStyle('tpl_newsilk.template');
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="head" />
</head>
<body class="tpl-newsilk offline-page">
  <main class="container error-wrap card">
    <p class="section-kicker">Maintenance</p>
    <h1>We’ll be back soon</h1>
    <p class="lead">The site is temporarily unavailable for maintenance updates.</p>
    <jdoc:include type="message" />
  </main>
</body>
</html>
