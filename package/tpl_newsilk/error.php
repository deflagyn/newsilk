<?php
/** @package Joomla.Site */
defined('_JEXEC') or die;

$wa = $this->getWebAssetManager();
$wa->useStyle('tpl_newsilk.template');
$status = isset($this->error) ? (int) $this->error->getCode() : 500;
$message = isset($this->error) ? $this->error->getMessage() : 'Unexpected error';
?>
<!DOCTYPE html>
<html lang="<?php echo $this->language; ?>" dir="<?php echo $this->direction; ?>">
<head>
  <jdoc:include type="head" />
</head>
<body class="tpl-newsilk error-page">
  <main class="container error-wrap card">
    <p class="section-kicker">System</p>
    <h1><?php echo $status; ?></h1>
    <p class="lead"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
    <a class="btn btn-primary" href="<?php echo htmlspecialchars($this->baseurl, ENT_QUOTES, 'UTF-8'); ?>">Back to home</a>
  </main>
</body>
</html>
