// === prestasi.js (versi sudah diperbaiki & dioptimalkan) ===
document.addEventListener("DOMContentLoaded", () => {
  const body = document.body;
  const themeToggle = document.getElementById("themeToggle");
  const lightbox = document.getElementById("lightbox");
  const lightboxImg = document.getElementById("lightbox-img");
  const closeBtn = document.getElementById("lightbox-close");

  /* ---------------------------
     THEME (dark / light)
  --------------------------- */
  // restore theme dari localStorage
  if (localStorage.getItem("theme") === "light") {
    body.classList.add("light-mode");
  }

  // toggle tema
  themeToggle.addEventListener("click", () => {
    body.classList.toggle("light-mode");
    localStorage.setItem("theme", body.classList.contains("light-mode") ? "light" : "dark");
  });

  /* ---------------------------
     LIGHTBOX (perbesar foto)
  --------------------------- */
  const allImages = document.querySelectorAll(".gallery img");
  allImages.forEach(img => {
    img.addEventListener("click", () => {
      lightbox.classList.add("show");
      lightboxImg.src = img.src;
    });
  });

  // tutup lightbox
  closeBtn.addEventListener("click", () => {
    lightbox.classList.remove("show");
  });
  lightbox.addEventListener("click", e => {
    if (e.target === lightbox) lightbox.classList.remove("show");
  });

  // tombol Escape
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") lightbox.classList.remove("show");
  });

  /* ---------------------------
     NAVIGASI ANTAR ALBUM PRESTASI
  --------------------------- */
  const albumButtons = document.querySelectorAll(".album-buttons button");
  const galleries = document.querySelectorAll(".gallery-section .gallery");

  albumButtons.forEach(button => {
    button.addEventListener("click", () => {
      albumButtons.forEach(btn => btn.classList.remove("active"));
      button.classList.add("active");
      const target = button.getAttribute("data-album");
      galleries.forEach(gallery => {
        gallery.classList.toggle("active", gallery.id === target);
      });
    });
  });

  /* ---------------------------
     NAVIGASI ALBUM MAGANG
  --------------------------- */
  const magangButtons = document.querySelectorAll(".magang-buttons button");
  const magangGalleries = document.querySelectorAll(".magang-section .gallery");

  magangButtons.forEach(button => {
    button.addEventListener("click", () => {
      magangButtons.forEach(btn => btn.classList.remove("active"));
      button.classList.add("active");
      const target = button.getAttribute("data-album");
      magangGalleries.forEach(gallery => {
        gallery.classList.toggle("active", gallery.id === target);
      });
    });
  });

  /* ---------------------------
     ANTI SCREENSHOT / RECORD
  --------------------------- */
  document.addEventListener("contextmenu", e => e.preventDefault());
  document.addEventListener("keydown", e => {
    if (e.key === "PrintScreen") {
      navigator.clipboard.writeText("");
      alert("Screenshot dinonaktifkan!");
    }
    if (e.ctrlKey && (e.key === "s" || e.key === "p" || e.key === "u")) {
      e.preventDefault();
      alert("Fungsi ini dinonaktifkan!");
    }
  });

  // Deteksi devtools (opsional)
  setInterval(() => {
    if (window.outerWidth - window.innerWidth > 160) {
      document.body.innerHTML = `
        <div style="color:red; text-align:center; margin-top:40vh; font-size:1.5rem;">
          ⚠️ Akses Dilarang - DevTools Terdeteksi!
        </div>`;
    }
  }, 1000);
});
