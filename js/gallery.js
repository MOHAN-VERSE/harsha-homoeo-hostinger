document.addEventListener("DOMContentLoaded", async () => {
    const gallery = document.getElementById("clinicGallery");

    if (!gallery) {
        console.error("Gallery container #clinicGallery not found.");
        return;
    }

    gallery.innerHTML = `
        <div class="col-span-full text-center py-10">
            <p class="text-brand-700">Loading clinic gallery...</p>
        </div>
    `;

    try {
        const response = await fetch("/api/gallery.php", {
            method: "GET",
            headers: {
                "Accept": "application/json"
            },
            cache: "no-store"
        });

        if (!response.ok) {
            throw new Error(`Gallery API error: ${response.status}`);
        }

        const data = await response.json();

        if (!data.success || !Array.isArray(data.images)) {
            throw new Error("Invalid gallery response.");
        }

        gallery.innerHTML = "";

        if (data.images.length === 0) {
            gallery.innerHTML = `
                <div class="col-span-full text-center py-10">
                    <p class="text-brand-700">
                        Gallery images will be updated soon.
                    </p>
                </div>
            `;
            return;
        }

        data.images.forEach((item) => {
            if (!item.image_path) return;

            const imageUrl = "/" + item.image_path.replace(/^\/+/, "");

            const button = document.createElement("button");

            button.type = "button";

            button.className =
                "gallery-item group relative aspect-square overflow-hidden rounded-2xl bg-brand-50 border border-brand-100 shadow-sm cursor-pointer focus:outline-none focus:ring-2 focus:ring-brand-600";

            button.setAttribute(
                "aria-label",
                `View photo: ${item.title || "Clinic gallery"}`
            );

            const img = document.createElement("img");

            img.src = imageUrl;
            img.alt = item.title || "Harsha Homoeo Clinic";
            img.loading = "lazy";

            img.className =
                "w-full h-full object-cover group-hover:scale-105 transition-transform duration-500";

            img.onerror = () => {
                console.error("Image failed to load:", imageUrl);
                button.remove();
            };

            button.appendChild(img);

            if (item.title) {
                const caption = document.createElement("span");

                caption.className =
                    "absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/70 to-transparent text-white text-xs font-medium text-left px-3 pt-8 pb-2";

                caption.textContent = item.title;

                button.appendChild(caption);
            }

            button.addEventListener("click", () => {
                const lightbox =
                    document.getElementById("galleryLightbox");

                const lightboxImage =
                    document.getElementById("galleryLightboxImg");

                const lightboxCaption =
                    document.getElementById("galleryLightboxCap");

                if (lightbox && lightboxImage) {
                    lightboxImage.src = imageUrl;
                    lightboxImage.alt = item.title || "Clinic photo";

                    if (lightboxCaption) {
                        lightboxCaption.textContent = item.title || "";
                    }

                    lightbox.classList.remove("hidden");
                    lightbox.classList.add("flex");

                    document.body.style.overflow = "hidden";
                } else {
                    window.open(imageUrl, "_blank", "noopener");
                }
            });

            gallery.appendChild(button);
        });

    } catch (error) {
        console.error("Gallery error:", error);

        gallery.innerHTML = `
            <div class="col-span-full text-center py-10">
                <p class="text-red-600">
                    Unable to load gallery. Please try again later.
                </p>
            </div>
        `;
    }
});
