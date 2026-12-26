const VERSI = "v6"; // NAIKKAN setiap kali pwa.js, manifest atau ikon diubah
const CACHE = "nota-sementara-" + VERSI;
const CDN = "https://cdn.jsdelivr.net/npm/";
const FILES = [
    "./index.html",
    "./manifest.json",
    "./pwa.js",
    "./icons/apple-touch-icon-180.png",
    "./icons/icon-192.png",
    "./icons/icon-512.png",
    "./icons/maskable-192.png",
    "./icons/maskable-512.png",
    "./icons/favicon-32.png",
    CDN + "bootstrap@5.3.0/dist/css/bootstrap.min.css",
    CDN + "bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js",
    CDN + "bootstrap-icons@1.10.0/font/bootstrap-icons.css",
    CDN + "bootstrap-icons@1.10.0/font/fonts/bootstrap-icons.woff2",
    "https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js",
];

self.addEventListener("install", (e) =>
    e.waitUntil(
        caches
            .open(CACHE)
            .then((c) =>
                c.addAll(FILES.map((f) => new Request(f, { cache: "reload" }))),
            ),
    ),
);
self.addEventListener("activate", (e) =>
    e.waitUntil(
        caches
            .keys()
            .then((k) =>
                Promise.all(
                    k
                        .filter(
                            (n) =>
                                /^(nota-sementara-|Nota-Sementara)/.test(n) &&
                                n !== CACHE,
                        )
                        .map((n) => caches.delete(n)),
                ),
            )
            .then(() => self.clients.claim()),
    ),
);
self.addEventListener("fetch", (e) => {
    if (e.request.method !== "GET") return;

    // Halaman: ambil yang terbaru, pakai cache kalau offline
    if (e.request.mode === "navigate") {
        e.respondWith(
            fetch(e.request).catch(() =>
                caches.match("./index.html", { cacheName: CACHE }),
            ),
        );
        return;
    }

    // Pencarian petani selalu ke server
    if (new URL(e.request.url).pathname.endsWith("/search-petani-stok")) return;

    e.respondWith(
        caches
            .match(e.request, { cacheName: CACHE, ignoreSearch: true })
            .then((r) => r || fetch(e.request)),
    );
});
self.addEventListener("message", (e) => {
    if (e.data === "update") self.skipWaiting();
});
