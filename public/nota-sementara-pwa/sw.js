const VERSI = "v3"; // NAIKKAN setiap kali ada file yang diubah
const CACHE = "nota-sementara-" + VERSI;
const FILES = [
    "./index.html",
    "./manifest.json",
    "./pwa.js",
    "./icon-192.png",
    "./icon-512.png",
    "./vendor/bootstrap.min.css",
    "./vendor/bootstrap.bundle.min.js",
    "./vendor/bootstrap-icons.css",
    "./vendor/fonts/bootstrap-icons.woff2",
    "./vendor/fonts/bootstrap-icons.woff",
    "./vendor/html2canvas.min.js",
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
    // Data petani selalu dari server, jangan dari cache
    if (new URL(e.request.url).pathname.endsWith("/search-petani-stok")) return;
    e.respondWith(
        caches
            .open(CACHE)
            .then((c) => c.match(e.request, { ignoreSearch: true }))
            .then(async (r) => {
                if (r) return r;
                // Alamat folder (tanpa index.html) juga dibuka dari cache
                if (new URL(e.request.url).pathname.endsWith("/nota-sementara-pwa/")) {
                    const halaman = await caches.match("./index.html", { cacheName: CACHE });
                    if (halaman) return halaman;
                }
                return fetch(e.request);
            }),
    );
});
self.addEventListener("message", (e) => {
    if (e.data === "update") self.skipWaiting();
});
