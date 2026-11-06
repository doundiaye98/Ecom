/**
 * Native Vita — Chatbot FR / EN / ES
 */
(function () {
  const CHATBOT_API = "api/chatbot.php";
  const LANG_KEY = "pev_chat_lang";
  let config = null;
  let open = false;
  let busy = false;
  let started = false;
  let currentLang = "fr";

  const quickReplyMap = {};

  const waPrefill = {
    fr: "Bonjour Native Vita, j'aimerais des informations.",
    en: "Hello Native Vita, I would like some information.",
    es: "Hola Native Vita, me gustaría obtener información.",
  };

  function el(tag, cls, html) {
    const node = document.createElement(tag);
    if (cls) node.className = cls;
    if (html != null) node.innerHTML = html;
    return node;
  }

  function escapeHtml(text) {
    return String(text)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function formatMessage(text) {
    return escapeHtml(text).replace(/\n/g, "<br>");
  }

  function detectBrowserLang() {
    try {
      const saved = localStorage.getItem(LANG_KEY);
      if (saved && ["fr", "en", "es"].includes(saved)) return saved;
    } catch (_) {}
    const nav = (navigator.language || "fr").slice(0, 2).toLowerCase();
    return ["fr", "en", "es"].includes(nav) ? nav : "fr";
  }

  async function loadConfig(lang) {
    currentLang = lang || detectBrowserLang();
    try {
      localStorage.setItem(LANG_KEY, currentLang);
    } catch (_) {}

    try {
      const res = await fetch(`${CHATBOT_API}?action=config&lang=${encodeURIComponent(currentLang)}`, {
        headers: { Accept: "application/json" },
      });
      const data = await res.json();
      if (data.ok && data.chatbot) {
        config = data.chatbot;
        indexQuickReplies(config.quickReplies);
        return config;
      }
    } catch (err) {
      console.warn("Chatbot config indisponible", err);
    }

    config = {
      enabled: true,
      brandName: "Native Vita",
      agentName: "Vita",
      lang: currentLang,
      languages: [
        { id: "fr", label: "FR" },
        { id: "en", label: "EN" },
        { id: "es", label: "ES" },
      ],
      welcome: "Bonjour ! Comment puis-je vous aider ?",
      fallback: "Je n'ai pas bien compris.",
      placeholder: "Votre message…",
      whatsapp: "19297258257",
      quickReplies: [
        { id: "products", label: "Voir les produits" },
        { id: "whatsapp", label: "WhatsApp" },
      ],
    };
    indexQuickReplies(config.quickReplies);
    return config;
  }

  function indexQuickReplies(list) {
    Object.keys(quickReplyMap).forEach((k) => delete quickReplyMap[k]);
    (list || []).forEach((item) => {
      quickReplyMap[item.id] = item.label;
    });
  }

  function whatsappUrl() {
    const num = String(config?.whatsapp || "19297258257").replace(/\D/g, "");
    const msg = encodeURIComponent(waPrefill[currentLang] || waPrefill.fr);
    return `https://wa.me/${num}?text=${msg}`;
  }

  function buildWidget() {
    const langs = (config.languages || [])
      .map(
        (l) =>
          `<button type="button" class="pev-chat__lang${l.id === currentLang ? " is-active" : ""}" data-lang="${escapeHtml(l.id)}" aria-pressed="${l.id === currentLang ? "true" : "false"}">${escapeHtml(l.label)}</button>`
      )
      .join("");

    const root = el("div", "pev-chat");
    root.innerHTML = `
      <button type="button" class="pev-chat__toggle" id="pevChatToggle" aria-label="Open chat" aria-expanded="false" aria-controls="pevChatPanel">
        <span class="pev-chat__toggle-icon" aria-hidden="true">💬</span>
      </button>
      <div class="pev-chat__panel" id="pevChatPanel" role="dialog" aria-label="Native Vita assistant" aria-hidden="true">
        <header class="pev-chat__header">
          <div>
            <strong id="pevChatAgent">${escapeHtml(config?.agentName || "Vita")}</strong>
            <span id="pevChatBrand">${escapeHtml(config?.brandName || "Native Vita")}</span>
          </div>
          <div class="pev-chat__header-actions">
            <div class="pev-chat__langs" id="pevChatLangs" role="group" aria-label="Language">${langs}</div>
            <button type="button" class="pev-chat__close" id="pevChatClose" aria-label="Close">×</button>
          </div>
        </header>
        <div class="pev-chat__messages" id="pevChatMessages" role="log" aria-live="polite"></div>
        <div class="pev-chat__quick" id="pevChatQuick"></div>
        <form class="pev-chat__form" id="pevChatForm">
          <label class="visually-hidden" for="pevChatInput">Message</label>
          <input type="text" id="pevChatInput" placeholder="${escapeHtml(config?.placeholder || "…")}" autocomplete="off" maxlength="500" />
          <button type="submit" class="pev-chat__send" aria-label="Send">➤</button>
        </form>
      </div>`;
    document.body.appendChild(root);
    return root;
  }

  function syncLangButtons() {
    document.querySelectorAll("[data-lang]").forEach((btn) => {
      const active = btn.dataset.lang === currentLang;
      btn.classList.toggle("is-active", active);
      btn.setAttribute("aria-pressed", active ? "true" : "false");
    });
  }

  function appendMessage(text, role) {
    const box = document.getElementById("pevChatMessages");
    if (!box) return;
    const bubble = el("div", `pev-chat__msg pev-chat__msg--${role}`);
    bubble.innerHTML = formatMessage(text);
    box.appendChild(bubble);
    box.scrollTop = box.scrollHeight;
  }

  function showTyping() {
    const box = document.getElementById("pevChatMessages");
    if (!box || document.getElementById("pevChatTyping")) return;
    const typing = el("div", "pev-chat__typing", "<span></span><span></span><span></span>");
    typing.id = "pevChatTyping";
    box.appendChild(typing);
    box.scrollTop = box.scrollHeight;
  }

  function hideTyping() {
    document.getElementById("pevChatTyping")?.remove();
  }

  function renderQuickReplies(ids) {
    const wrap = document.getElementById("pevChatQuick");
    if (!wrap) return;
    wrap.innerHTML = "";
    (ids || []).forEach((id) => {
      const label = quickReplyMap[id] || id;
      const btn = el("button", "pev-chat__chip");
      btn.type = "button";
      btn.textContent = label;
      btn.dataset.intent = id;
      btn.addEventListener("click", () => sendMessage(label, id));
      wrap.appendChild(btn);
    });
  }

  async function sendMessage(message, intent) {
    if (busy) return;
    busy = true;
    appendMessage(message, "user");
    renderQuickReplies([]);
    showTyping();

    try {
      const res = await fetch(`${CHATBOT_API}?action=message`, {
        method: "POST",
        headers: { "Content-Type": "application/json", Accept: "application/json" },
        body: JSON.stringify({ message, intent: intent || "", lang: currentLang }),
      });
      const data = await res.json();
      hideTyping();
      if (!data.ok || !data.reply) {
        appendMessage(config?.fallback || "Service unavailable.", "bot");
        renderQuickReplies(["products", "whatsapp"]);
        return;
      }
      const reply = data.reply;
      appendMessage(reply.text, "bot");
      if (reply.action === "whatsapp") {
        setTimeout(() => window.open(whatsappUrl(), "_blank", "noopener"), 600);
      }
      renderQuickReplies(reply.quickReplies || []);
    } catch (_) {
      hideTyping();
      appendMessage(config?.fallback || "Connection error. Try WhatsApp.", "bot");
      renderQuickReplies(["whatsapp", "products"]);
    } finally {
      busy = false;
    }
  }

  function startConversation(force) {
    if (started && !force) return;
    started = true;
    const box = document.getElementById("pevChatMessages");
    if (force && box) box.innerHTML = "";
    appendMessage(config.welcome, "bot");
    renderQuickReplies(["products", "payment_wave", "payment_orange", "track", "whatsapp"]);
  }

  async function switchLang(lang) {
    if (lang === currentLang || busy) return;
    await loadConfig(lang);
    syncLangButtons();
    const input = document.getElementById("pevChatInput");
    if (input) input.placeholder = config.placeholder || "…";
    started = true;
    startConversation(true);
  }

  function toggle(force) {
    open = typeof force === "boolean" ? force : !open;
    const panel = document.getElementById("pevChatPanel");
    const toggleBtn = document.getElementById("pevChatToggle");
    if (!panel) return;

    panel.classList.toggle("is-open", open);
    panel.setAttribute("aria-hidden", open ? "false" : "true");
    toggleBtn?.classList.toggle("is-open", open);
    toggleBtn?.setAttribute("aria-expanded", open ? "true" : "false");

    if (open) {
      startConversation();
      document.getElementById("pevChatInput")?.focus();
    }
  }

  async function init() {
    await loadConfig(detectBrowserLang());
    if (config && config.enabled === false) return;

    buildWidget();

    document.getElementById("pevChatToggle")?.addEventListener("click", () => toggle());
    document.getElementById("pevChatClose")?.addEventListener("click", () => toggle(false));
    document.getElementById("pevChatLangs")?.addEventListener("click", (e) => {
      const btn = e.target.closest("[data-lang]");
      if (btn) switchLang(btn.dataset.lang);
    });

    document.getElementById("pevChatForm")?.addEventListener("submit", (e) => {
      e.preventDefault();
      const input = document.getElementById("pevChatInput");
      const text = input?.value.trim();
      if (!text) return;
      input.value = "";
      sendMessage(text);
    });
  }

  document.addEventListener("DOMContentLoaded", async () => {
    if (typeof PEV !== "undefined" && PEV.loadSettings) {
      try {
        await PEV.loadSettings();
      } catch (_) {}
    }
    init();
  });
})();
