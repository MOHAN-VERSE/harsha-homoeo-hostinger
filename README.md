# Harsha Homoeo Clinic – Static Website

This is the static HTML conversion of the uploaded Django project homepage.

## Folder structure
- `index.html` – homepage
- `css/` – Tailwind build, site styles and static-site additions
- `js/` – existing icon library, Cloudinary gallery and chatbot frontend
- `images/` – clinic logo, doctor and hero images
- `fonts/` – locally bundled fonts

## Preview locally
Open `index.html` in a browser. For best testing, run a local static server:
- VS Code: install/use Live Server and open `index.html`
- Or run `python -m http.server 8000` from this folder and visit `http://localhost:8000`

## Hostinger upload
1. Open Hostinger hPanel → Websites → Manage → File Manager.
2. Open `public_html`.
3. Upload the contents of this folder (not the parent folder) into `public_html`.
4. Ensure `index.html` is directly inside `public_html`.
5. Connect the domain and enable SSL in hPanel.

## Cloudinary gallery (images and videos)
1. Upload gallery images/videos to your Cloudinary Media Library.
2. Copy each secure delivery URL.
3. Open `js/gallery.js`.
4. Add objects to `window.HARSHA_GALLERY`, for example:

```js
window.HARSHA_GALLERY = [
  { type: "image", url: "https://res.cloudinary.com/YOUR_CLOUD/image/upload/v123/clinic/reception.jpg", title: "Clinic Reception" },
  { type: "video", url: "https://res.cloudinary.com/YOUR_CLOUD/video/upload/v123/clinic/tour.mp4", title: "Clinic Tour" }
];
```

Use actual URLs from your Cloudinary account. Do not put Cloudinary API secrets in website JavaScript.

## WhatsApp appointment requests
The original project already included WhatsApp appointment form handling. This static conversion preserves that behaviour and uses the clinic number configured in the original project:
`+91 75982 01874` (WhatsApp link format: `917598201874`).

The form opens WhatsApp with the entered details pre-filled. The patient must press Send. This does not save bookings in a database or automatically confirm appointment availability.

## AI chatbot
`js/chatbot.js` includes a lightweight chat widget and basic fallback replies. It is NOT yet connected to a live AI service.

When the secure external backend is ready, configure this before loading `chatbot.js`:

```html
<script>
  window.HARSHA_CHAT_API_URL = "https://YOUR-SECURE-BACKEND/chat";
</script>
<script src="js/chatbot.js" defer></script>
```

The backend must allow this website origin via CORS and must keep AI provider API keys server-side. Never place a provider secret in HTML or JavaScript. The current widget sends only the visitor's chat message and language to the endpoint.

## Not included in this static conversion
- Django Admin, Django authentication and staff dashboard
- Database-backed appointment records or real-time availability
- Live AI API integration
- AI telephone receptionist / telephony connection
- Automatic Cloudinary uploads from a private admin page

Those functions require a secure backend or a managed service. Keep the original Django ZIP/repository as a backup until the static website and all integrations are tested.
