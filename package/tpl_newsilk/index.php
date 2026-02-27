<?php
/**
 * @package     Joomla.Site
 * @subpackage  Templates.newsilk
 */

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;

$wa  = $this->getWebAssetManager();

$wa->useStyle('tpl_newsilk.template')
    ->useScript('tpl_newsilk.menu')
    ->useScript('tpl_newsilk.core');

$wa->addInlineScript('window.Joomla = window.Joomla || {}; Joomla.tplNewsilk = { routesUrl: ' . json_encode(Uri::root() . 'templates/' . $this->template . '/routes.json') . ' };', [], ['name' => 'tpl_newsilk.config']);

$this->setMetaData('viewport', 'width=device-width, initial-scale=1');

$params        = $this->params;
$brandName     = htmlspecialchars((string) $params->get('brand_name', 'NEW SILK ROAD'), ENT_QUOTES, 'UTF-8');
$brandAccent   = htmlspecialchars((string) $params->get('brand_accent', 'BRICS+'), ENT_QUOTES, 'UTF-8');
$container     = (int) $params->get('container_width', 1160);
$stickyHeader  = (int) $params->get('sticky_header', 1) === 1;
$enableGlobe   = (int) $params->get('enable_globe', 1) === 1;
$orgName       = htmlspecialchars((string) $params->get('org_name', 'New Silk Road'), ENT_QUOTES, 'UTF-8');
$orgUrl        = htmlspecialchars((string) $params->get('org_url', 'https://example.com'), ENT_QUOTES, 'UTF-8');

$bodyClass = trim('site tpl-newsilk ' . ($stickyHeader ? 'has-sticky-header' : ''));

$docLang = $this->language;
$dir     = $this->direction;

$schemaJson = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Organization',
    'name' => $orgName,
    'url' => $orgUrl,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
?>
<!DOCTYPE html>
<html lang="<?php echo $docLang; ?>" dir="<?php echo $dir; ?>">
<head>
  <jdoc:include type="head" />
  <style>:root { --container-width: <?php echo $container; ?>px; }</style>
  <script type="application/ld+json"><?php echo $schemaJson; ?></script>
</head>
<body class="<?php echo $bodyClass; ?>">
  <?php if ($enableGlobe) : ?>
    <div class="globe-bg" aria-hidden="true"><div id="globe-bg"></div></div>
    <div class="grid-overlay" aria-hidden="true"></div>
  <?php endif; ?>

  <div class="top-strip">
    <div class="container">
      <div><jdoc:include type="modules" name="top-strip-left" style="none" /></div>
      <div><jdoc:include type="modules" name="top-strip-right" style="none" /></div>
    </div>
  </div>

  <header class="site-header" role="banner">
    <div class="container nav-wrap">
      <a class="brand" href="<?php echo htmlspecialchars($this->baseurl, ENT_QUOTES, 'UTF-8'); ?>">
        <?php echo $brandName; ?> <span><?php echo $brandAccent; ?></span>
      </a>

      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
        <span></span><span></span><span></span><span class="sr-only">Menu</span>
      </button>

      <nav class="desktop-nav" aria-label="Primary">
        <jdoc:include type="modules" name="menu" style="none" />
      </nav>

      <div class="desktop-lang">
        <jdoc:include type="modules" name="language-switcher" style="none" />
      </div>
    </div>

    <aside id="mobile-menu" class="mobile-menu" hidden>
      <div class="mobile-menu__header">
        <strong><?php echo $brandName; ?></strong>
        <button class="mobile-close" type="button" aria-label="Close" data-menu-close>&times;</button>
      </div>
      <div class="mobile-menu__body">
        <jdoc:include type="modules" name="menu" style="none" />
        <div class="mobile-lang"><jdoc:include type="modules" name="language-switcher" style="none" /></div>
      </div>
    </aside>
    <div class="menu-backdrop" hidden data-menu-close></div>
  </header>

  <main class="site-main container" role="main">
    <jdoc:include type="modules" name="hero" style="none" />

    <div class="content-layout">
      <aside class="sidebar sidebar-left"><jdoc:include type="modules" name="sidebar-left" style="card" /></aside>
      <section class="content-column">
        <jdoc:include type="modules" name="content-top" style="none" />
        <jdoc:include type="component" />
        <jdoc:include type="modules" name="content-bottom" style="none" />
      </section>
      <aside class="sidebar sidebar-right"><jdoc:include type="modules" name="sidebar-right" style="card" /></aside>
    </div>

    <section class="module-rows">
      <div><jdoc:include type="modules" name="top-a" style="none" /></div>
      <div><jdoc:include type="modules" name="top-b" style="none" /></div>
    </section>
  </main>

  <footer class="site-footer" role="contentinfo">
    <div class="container footer-grid">
      <div><jdoc:include type="modules" name="footer-a" style="none" /></div>
      <div><jdoc:include type="modules" name="footer-b" style="none" /></div>
      <div><jdoc:include type="modules" name="footer-c" style="none" /></div>
    </div>
    <div class="container footer-copy">© <?php echo date('Y'); ?> <?php echo $brandName; ?> <?php echo $brandAccent; ?></div>
  </footer>

  <jdoc:include type="modules" name="debug" style="none" />
</body>
</html>
