const VERSI = "v5"; // NAIKKAN (v2, v3, ...) setiap kali ada file yang diubah
const CACHE = "kalkulator-beras-" + VERSI;
const FILES = [
    "./",
    "./index.html",
    "./manifest.json",
    "./pwa.js",
    "./icon-192.png",
    "./vendor/fa/webfonts/fa-solid-900.woff2",
    "./vendor/fa/webfonts/fa-v4compatibility.ttf",
    "./vendor/fa/webfonts/fa-v4compatibility.woff2",
    "./vendor/fa/webfonts/fa-brands-400.ttf",
    "./vendor/fa/webfonts/fa-brands-400.woff2",
    "./vendor/fa/webfonts/fa-regular-400.ttf",
    "./vendor/fa/webfonts/fa-regular-400.woff2",
    "./vendor/fa/webfonts/fa-solid-900.ttf",
    "./vendor/fa/css/all.min.css",
    "./vendor/html2canvas.min.js",
    "./vendor/jspdf.umd.min.js",
    "./icon-512.png",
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
                        .filter((n) => n.startsWith("beras-") && n !== CACHE)
                        .map((n) => caches.delete(n)),
                ),
            ),
    ),
);
self.addEventListener("fetch", (e) => {
    if (e.request.method !== "GET") return;
    e.respondWith(
        caches
            .open(CACHE)
            .then((c) => c.match(e.request, { ignoreSearch: true }))
            .then((r) => r || fetch(e.request)),
    );
});
self.addEventListener("message", (e) => {
    if (e.data === "update") self.skipWaiting();
});
