/* Md Sagor Hossain portfolio — PWA shell cache */
var CACHE = 'sagor-portfolio-v1';
var SHELL = [
  '/',
  '/css/app.css',
  '/js/app.js',
  '/favicon.svg',
  '/manifest.webmanifest',
  '/images/sagor.jpg',
  '/images/og-image.svg'
];
self.addEventListener('install', function (event) {
  event.waitUntil(caches.open(CACHE).then(function (c) { return c.addAll(SHELL); }).then(function () { return self.skipWaiting(); }));
});
self.addEventListener('activate', function (event) {
  event.waitUntil(caches.keys().then(function (keys) {
    return Promise.all(keys.filter(function (k) { return k !== CACHE; }).map(function (k) { return caches.delete(k); }));
  }).then(function () { return self.clients.claim(); }));
});
self.addEventListener('fetch', function (event) {
  var req = event.request;
  if (req.method !== 'GET') return;
  var url = new URL(req.url);
  if (url.origin !== self.location.origin) return;
  if (url.pathname.indexOf('/admin') === 0 || url.pathname.indexOf('/portal') === 0) return;
  var isAsset = /\.(css|js|svg|jpg|jpeg|png|webp|woff2?)$/.test(url.pathname);
  if (isAsset) {
    event.respondWith(caches.match(req).then(function (hit) {
      return hit || fetch(req).then(function (res) {
        var copy = res.clone();
        caches.open(CACHE).then(function (c) { c.put(req, copy); });
        return res;
      });
    }));
  } else {
    event.respondWith(fetch(req).then(function (res) {
      var copy = res.clone();
      caches.open(CACHE).then(function (c) { c.put(req, copy); });
      return res;
    }).catch(function () { return caches.match(req).then(function (hit) { return hit || caches.match('/'); }); }));
  }
});
