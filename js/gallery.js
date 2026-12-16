/*
  Cloudinary gallery configuration.
  Upload images/videos to Cloudinary, then paste their delivery URLs below.
  Example:
  { type: "image", url: "https://res.cloudinary.com/YOUR_CLOUD/image/upload/v123/clinic/front.jpg", title: "Clinic entrance" }
  { type: "video", url: "https://res.cloudinary.com/YOUR_CLOUD/video/upload/v123/clinic/tour.mp4", title: "Clinic tour" }
*/
window.HARSHA_GALLERY = [
  // Add Cloudinary image/video objects here.
];

document.addEventListener("DOMContentLoaded", () => {
  const gallery = document.getElementById("clinicGallery");
  if (!gallery) return;
  const items = window.HARSHA_GALLERY || [];
  if (!items.length) return;

  gallery.innerHTML = "";
  items.forEach((item) => {
    if (!item.url) return;
    const isVideo = item.type === "video" || /\.(mp4|webm|mov)(\?|$)/i.test(item.url);
    const button = document.createElement("button");
    button.type = "button";
    button.className = "gallery-item group relative aspect-square overflow-hidden rounded-2xl bg-brand-50 border border-brand-100 shadow-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-600";
    button.setAttribute("aria-label", `${isVideo ? "Play video" : "View photo"}: ${item.title || "Clinic gallery"}`);

    if (isVideo) {
      const video = document.createElement("video");
      video.src = item.url;
      video.muted = true;
      video.playsInline = true;
      video.preload = "metadata";
      video.className = "w-full h-full object-cover";
      button.appendChild(video);
      const badge = document.createElement("span");
      badge.className = "absolute inset-0 flex items-center justify-center bg-black/20 text-white text-4xl";
      badge.textContent = "▶";
      button.appendChild(badge);
    } else {
      const img = document.createElement("img");
      img.src = item.url;
      img.alt = item.title || "Harsha Homoeo Clinic";
      img.loading = "lazy";
      img.className = "w-full h-full object-cover group-hover:scale-105 transition-transform duration-500";
      button.appendChild(img);
    }

    if (item.title) {
      const caption = document.createElement("span");
      caption.className = "absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent text-white text-xs font-medium text-left px-3 pt-8 pb-2";
      caption.textContent = item.title;
      button.appendChild(caption);
    }

    button.addEventListener("click", () => {
      if (isVideo) {
        const overlay = document.createElement("div");
        overlay.className = "fixed inset-0 z-[100] flex items-center justify-center bg-black/90 p-4";
        overlay.innerHTML = `<button type="button" aria-label="Close video" class="absolute top-4 right-4 text-white text-3xl">×</button>`;
        const player = document.createElement("video");
        player.src = item.url;
        player.controls = true;
        player.autoplay = true;
        player.playsInline = true;
        player.className = "max-w-full max-h-[85vh] rounded-xl";
        overlay.appendChild(player);
        overlay.addEventListener("click", (event) => {
          if (event.target === overlay || event.target.tagName === "BUTTON") {
            player.pause();
            overlay.remove();
          }
        });
        document.body.appendChild(overlay);
      } else {
        const lightbox = document.getElementById("galleryLightbox");
        const image = document.getElementById("galleryLightboxImg");
        const caption = document.getElementById("galleryLightboxCap");
        if (lightbox && image) {
          image.src = item.url;
          image.alt = item.title || "Clinic photo";
          if (caption) caption.textContent = item.title || "";
          lightbox.classList.remove("hidden");
          lightbox.classList.add("flex");
          document.body.style.overflow = "hidden";
        } else {
          window.open(item.url, "_blank", "noopener");
        }
      }
    });
    gallery.appendChild(button);
  });
});
