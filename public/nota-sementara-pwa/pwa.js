// Tombol refresh kalau ada versi baru
if ("serviceWorker" in navigator) {
    let diklik = false;
    navigator.serviceWorker.register("sw.js").then((reg) => {
        const tampil = () => {
            if (document.getElementById("btnUpdate")) return;
            const b = document.createElement("button");
            b.id = "btnUpdate";
            b.textContent = "Ada pembaruan. Ketuk untuk refresh";
            b.style.cssText =
                "position:fixed;top:10px;left:10px;right:10px;z-index:999;padding:14px;border:0;border-radius:12px;background:#00b894;color:#fff;font-weight:700";
            b.onclick = () => {
                diklik = true;
                reg.waiting.postMessage("update");
            };
            document.body.appendChild(b);
        };
        if (reg.waiting && navigator.serviceWorker.controller) tampil();
        reg.addEventListener("updatefound", () => {
            const sw = reg.installing;
            sw.addEventListener("statechange", () => {
                if (
                    sw.state === "installed" &&
                    navigator.serviceWorker.controller
                )
                    tampil();
            });
        });
    });
    navigator.serviceWorker.addEventListener("controllerchange", () => {
        if (diklik) location.reload();
    });
}
