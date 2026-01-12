self.addEventListener('install', e => {
    e.waitUntil(
        caches.open('bs-cache').then(cache => {
            return cache.addAll([
                '/triagem',
                '/js/triagem.js',
                '/js/db.js'
            ]);
        })
    );
});
