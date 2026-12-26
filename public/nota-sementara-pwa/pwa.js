// Simpan otomatis
document.addEventListener("input", () => saveToLocalStorage());
document.addEventListener("click", (e) => {
    if (e.target.closest("button")) setTimeout(saveToLocalStorage, 0);
});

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
                saveToLocalStorage();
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

// ===== Khusus iPhone/iPad =====
const diIOS =
    /iPad|iPhone|iPod/.test(navigator.userAgent) ||
    (navigator.platform === "MacIntel" && navigator.maxTouchPoints > 1);

async function previewNota(html) {
    const iframe = document.createElement("iframe");
    iframe.style.cssText =
        "position:fixed;left:-9999px;top:0;width:80mm;height:2000px;border:0";
    document.body.appendChild(iframe);
    try {
        const doc = iframe.contentDocument;
        doc.open();
        doc.write(html);
        doc.close();
        const titik = doc.querySelector(".header-foot");
        if (titik) titik.style.display = "none";
        await new Promise((r) => setTimeout(r, 300));

        const canvas = await html2canvas(doc.body, {
            scale: 3,
            backgroundColor: "#fff",
        });
        const blob = await new Promise((r) =>
            canvas.toBlob(r, "image/jpeg", 0.95),
        );
        if (!blob) throw new Error("Gambar gagal dibuat");
        tampilModal(blob, canvas.toDataURL("image/jpeg", 0.95));
    } catch (err) {
        alert("Gagal membuat nota: " + err.message);
    } finally {
        iframe.remove();
    }
}

function tampilModal(blob, src) {
    const file = new File([blob], "nota_" + Date.now() + ".jpg", {
        type: "image/jpeg",
    });
    const modal = document.createElement("div");
    modal.style.cssText =
        "position:fixed;inset:0;z-index:1000;background:rgba(0,0,0,.7);display:flex;flex-direction:column;gap:10px;padding:calc(env(safe-area-inset-top) + 16px) 16px 24px";
    modal.innerHTML = `
        <div style="flex:1;overflow:auto;text-align:center">
            <img src="${src}" style="width:100%;max-width:320px;background:#fff">
        </div>
        <button class="btn btn-primary" style="flex:none;border-radius:12px">Cetak / Bagikan</button>
        <button class="btn" style="flex:none;height:46px;background:#fff">Tutup</button>`;
    const [bagikan, tutup] = modal.querySelectorAll("button");
    bagikan.onclick = () => {
        if (navigator.canShare && navigator.canShare({ files: [file] })) {
            navigator.share({ files: [file] }).catch((e) => {
                if (e.name !== "AbortError") alert(e.message);
            });
        } else {
            alert("Tekan lama gambar, lalu simpan atau bagikan.");
        }
    };
    tutup.onclick = () => modal.remove();
    document.body.appendChild(modal);
}

if (diIOS) {
    window.printLangsung = window.saveNotaAsJPG = (j) =>
        previewNota(generateNotaHTML(j));
    window.printLangsungRata = window.saveRataRataHarga = (j) =>
        previewNota(generateRataRataHTML(j));
    window.printLangsungRataGabah = window.saveRataRataHargaGabah = (j) =>
        previewNota(generateRataRataGabahHTML(j));
}
