(function () {
  if (!document.getElementById('globe-bg')) {
    return;
  }

  function initGlobe() {
    if (typeof Globe === 'undefined') {
      return;
    }

    const modeColors = {
      Sea: 'rgba(88, 166, 255, 0.95)',
      Air: 'rgba(126, 231, 135, 0.95)',
      Rail: 'rgba(242, 204, 96, 0.95)',
      Road: 'rgba(255, 123, 114, 0.95)'
    };

    const globe = new Globe(document.getElementById('globe-bg'))
      .globeImageUrl('//cdn.jsdelivr.net/npm/three-globe/example/img/earth-night.jpg')
      .bumpImageUrl('//cdn.jsdelivr.net/npm/three-globe/example/img/earth-topology.png')
      .backgroundColor('rgba(0,0,0,0)')
      .arcLabel('label')
      .arcStartLat('startLat')
      .arcStartLng('startLng')
      .arcEndLat('endLat')
      .arcEndLng('endLng')
      .arcColor('color')
      .arcDashLength(0.25)
      .arcDashGap(0.9)
      .arcDashInitialGap(() => Math.random())
      .arcDashAnimateTime(4000)
      .arcsTransitionDuration(0)
      .pointColor('color')
      .pointAltitude(0)
      .pointRadius(0.02)
      .pointsMerge(true)
      .atmosphereColor('#58a6ff')
      .atmosphereAltitude(0.24)
      .pointOfView({ lat: 18, lng: 18, altitude: 2.25 });

    globe.enablePointerInteraction(false);
    const controls = globe.controls();
    controls.autoRotate = true;
    controls.autoRotateSpeed = 0.3;
    controls.enableZoom = false;
    controls.enablePan = false;
    controls.enableRotate = false;

    const routesUrl = (window.Joomla && window.Joomla.tplNewsilk && window.Joomla.tplNewsilk.routesUrl) || '/routes.json';

    fetch(routesUrl)
      .then((res) => res.json())
      .then((data) => {
        const routes = data.routes || [];
        const arcs = routes.map((route) => {
          const color = modeColors[route.mode] || 'rgba(88, 166, 255, 0.95)';
          return {
            startLat: Number(route.from.lat),
            startLng: Number(route.from.lng),
            endLat: Number(route.to.lat),
            endLng: Number(route.to.lng),
            color: [color, color],
            label: `From ${route.from.country} → ${route.to.country}<br/>Cargo: ${route.cargo}<br/>Mode: ${route.mode}`
          };
        });
        const points = routes.flatMap((route) => {
          const color = modeColors[route.mode] || 'rgba(88, 166, 255, 0.95)';
          return [
            { lat: Number(route.from.lat), lng: Number(route.from.lng), color },
            { lat: Number(route.to.lat), lng: Number(route.to.lng), color }
          ];
        });
        globe.arcsData(arcs).pointsData(points);
      })
      .catch(() => null);
  }

  const script = document.createElement('script');
  script.src = 'https://cdn.jsdelivr.net/npm/globe.gl';
  script.defer = true;
  script.onload = initGlobe;
  document.head.appendChild(script);
})();
