/*
  Harsha Homoeo Clinic chatbot frontend.
  Set window.HARSHA_CHAT_API_URL to your secure backend endpoint when it is ready.
  Never put an AI provider secret/API key in this file.
*/
(() => {
  const API_URL = window.HARSHA_CHAT_API_URL || ""; // Example: https://api.yourdomain.com/chat
  const clinicWhatsApp = "917598201874";

  const style = document.createElement("style");
  style.textContent = `
    #harsha-chat-launcher{position:fixed;right:20px;bottom:20px;z-index:80;border:0;border-radius:999px;background:#075638;color:#fff;padding:14px 19px;font:600 14px Arial;box-shadow:0 8px 30px #06452f35;cursor:pointer}
    #harsha-chat-panel{position:fixed;right:20px;bottom:82px;z-index:81;width:min(360px,calc(100vw - 28px));height:460px;max-height:70vh;background:#fff;border:1px solid #d6e9da;border-radius:20px;box-shadow:0 18px 60px #0002;display:none;overflow:hidden;font-family:Arial,sans-serif}
    #harsha-chat-panel.open{display:flex;flex-direction:column}
    .hc-head{background:#075638;color:#fff;padding:15px 17px;display:flex;justify-content:space-between;align-items:center}
    .hc-head small{display:block;opacity:.8;margin-top:3px}
    .hc-close{border:0;background:transparent;color:white;font-size:24px;cursor:pointer}
    #hc-messages{flex:1;overflow:auto;padding:14px;background:#f7faf6}
    .hc-msg{max-width:88%;padding:10px 12px;border-radius:14px;margin:8px 0;font-size:13px;line-height:1.5;white-space:pre-wrap;overflow-wrap:anywhere}
    .hc-bot{background:#fff;color:#234;border:1px solid #e4eee5}
    .hc-user{background:#e1f2df;color:#174b31;margin-left:auto}
    .hc-form{display:flex;gap:7px;padding:10px;border-top:1px solid #e5eee5}
    .hc-form input{min-width:0;flex:1;border:1px solid #d5e2d6;border-radius:10px;padding:11px;font-size:13px}
    .hc-form button{border:0;background:#075638;color:white;border-radius:10px;padding:0 14px;font-weight:600}
    .hc-note{font-size:10px;color:#6b7d70;padding:0 12px 9px;background:#fff}
  `;
  document.head.appendChild(style);

  const launcher = document.createElement("button");
  launcher.id = "harsha-chat-launcher";
  launcher.type = "button";
  launcher.textContent = "Chat with us";
  launcher.setAttribute("aria-label", "Open Harsha Homoeo Clinic chat assistant");

  const panel = document.createElement("section");
  panel.id = "harsha-chat-panel";
  panel.setAttribute("aria-label", "Clinic chat assistant");
  panel.innerHTML = `
    <div class="hc-head"><div><strong>Harsha Clinic Assistant</strong><small>Tamil & English · Appointment help</small></div><button class="hc-close" type="button" aria-label="Close">×</button></div>
    <div id="hc-messages" aria-live="polite"></div>
    <form class="hc-form"><input id="hc-input" maxlength="500" autocomplete="off" placeholder="Type your message..." aria-label="Your message" required><button type="submit">Send</button></form>
    <div class="hc-note">For medical advice, please speak directly with the doctor. This assistant does not diagnose or prescribe.</div>
  `;
  document.body.append(launcher, panel);
  const messages = panel.querySelector("#hc-messages");
  const input = panel.querySelector("#hc-input");

  function addMessage(text, who) {
    const bubble = document.createElement("div");
    bubble.className = `hc-msg ${who === "user" ? "hc-user" : "hc-bot"}`;
    bubble.textContent = text;
    messages.appendChild(bubble);
    messages.scrollTop = messages.scrollHeight;
  }
  function fallbackReply(text) {
    const q = text.toLowerCase();
    if (/hello|hi|வணக்கம்|ஹலோ/.test(q)) return "வணக்கம்! Welcome to Harsha Homoeo Clinic. How can we help you? You can ask about clinic details or request an appointment.";
    if (/appointment|book|நேரம்|அப்பாயின்ட்மென்ட்/.test(q)) return "To request an appointment, use our WhatsApp booking form on this page. The clinic team will confirm the appointment.";
    if (/time|timing|open|hours|நேரம்/.test(q)) return "Please contact the clinic team on WhatsApp to confirm today's consultation timings.";
    if (/location|address|where|முகவரி/.test(q)) return "Please use the Contact section on this website for the clinic location and directions.";
    return "Thank you for contacting Harsha Homoeo Clinic. I can help with general clinic information and appointment requests. For medical questions, please contact the clinic team directly.";
  }

  launcher.addEventListener("click", () => {
    panel.classList.toggle("open");
    if (!messages.childElementCount) addMessage("வணக்கம்! Welcome to Harsha Homoeo Clinic. How may I help you today?", "bot");
    if (panel.classList.contains("open")) input.focus();
  });
  panel.querySelector(".hc-close").addEventListener("click", () => panel.classList.remove("open"));

  panel.querySelector("form").addEventListener("submit", async (event) => {
    event.preventDefault();
    const text = input.value.trim();
    if (!text) return;
    addMessage(text, "user");
    input.value = "";
    if (!API_URL) {
      addMessage(fallbackReply(text), "bot");
      return;
    }
    const pending = document.createElement("div");
    pending.className = "hc-msg hc-bot";
    pending.textContent = "One moment...";
    messages.appendChild(pending);
    try {
      const response = await fetch(API_URL, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: text, language: /[஀-௿]/.test(text) ? "ta" : "en" })
      });
      if (!response.ok) throw new Error("Chat service unavailable");
      const data = await response.json();
      pending.remove();
      addMessage(data.reply || "Please contact the clinic team for assistance.", "bot");
    } catch (error) {
      pending.remove();
      addMessage("Our online assistant is temporarily unavailable. Please contact us through WhatsApp.", "bot");
    }
  });
})();
