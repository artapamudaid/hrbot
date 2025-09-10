<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>HR Chatbot</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

  <style>
    /* Smooth fade/slide for the chat panel */
    .fade-slide-enter { opacity: 0; transform: translateY(8px) scale(0.98); }
    .fade-slide-enter-active { opacity: 1; transform: translateY(0) scale(1); transition: all 180ms ease; }
    .fade-slide-leave { opacity: 1; transform: translateY(0) scale(1); }
    .fade-slide-leave-active { opacity: 0; transform: translateY(8px) scale(0.98); transition: all 160ms ease; }
  </style>
</head>
<body class="bg-gray-50 min-h-screen">
  <!-- Content placeholder -->
  <main class="max-w-3xl mx-auto p-6 text-center">
    <h1 class="text-2xl font-bold mb-2">HR Chatbot</h1>
    <h3 class="text-xl font-bold mb-2">Asisten virtual untuk mengetahui informasi peraturan perusahaan</h3>
    <p class="text-gray-600">Klik bubble robot di kanan bawah untuk membuka chat.</p>
  </main>

  <!-- Floating Chat Widget -->
  <div id="chatbot-root" class="fixed right-4 bottom-4 z-50">
    <!-- Chat Panel -->
    <div id="chat-panel" aria-live="polite" aria-hidden="true"
         class="hidden w-[92vw] max-w-sm sm:max-w-md rounded-2xl shadow-2xl border border-gray-200 bg-white overflow-hidden">
      <!-- Header -->
      <div class="flex items-center gap-3 px-4 py-3 bg-gradient-to-r from-indigo-500 to-blue-500 text-white">
        <!-- Robot SVG -->
        <div class="p-1.5 bg-white/20 rounded-lg">
          <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="shrink-0">
            <path d="M12 2v2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <rect x="4" y="6" width="16" height="12" rx="3" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="9" cy="12" r="1.5" fill="currentColor"/>
            <circle cx="15" cy="12" r="1.5" fill="currentColor"/>
            <path d="M8 17c1.333 1 2.667 1 4 0" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M3 12H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            <path d="M23 12h-2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
          </svg>
        </div>
        <div class="flex-1">
          <p class="font-semibold leading-tight">HR Bot</p>
          <p class="text-xs text-white/90">Online • Balasan cepat</p>
        </div>
        <button id="close-panel" class="p-2 rounded-lg hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/60" aria-label="Tutup chat">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
          </svg>
        </button>
      </div>

      <!-- Messages Area -->
      <div id="messages" class="h-80 overflow-y-auto px-4 py-3 space-y-3 bg-white">
        <!-- Example messages -->
        <div class="flex items-start gap-2">
          <div class="mt-1">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="text-indigo-600" aria-hidden="true">
              <rect x="3" y="6" width="18" height="12" rx="3" stroke="currentColor" stroke-width="1.6"/>
              <circle cx="9" cy="12" r="1.4" fill="currentColor"/>
              <circle cx="15" cy="12" r="1.4" fill="currentColor"/>
            </svg>
          </div>
          <div class="max-w-[85%] bg-gray-100 text-gray-800 rounded-2xl rounded-tl-sm px-3 py-2 text-sm shadow">
            Halo! Ada yang bisa saya bantu?
          </div>
        </div>
      </div>

      <!-- Input Area -->
      <form id="chat-form" class="border-t border-gray-200 bg-white p-2 flex items-center gap-2">
        <input id="chat-input" type="text" placeholder="Tulis pesan…" autocomplete="off"
               class="flex-1 px-3 py-2 rounded-xl border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm" />
        <button type="submit" class="px-3 py-2 rounded-xl bg-indigo-600 text-white text-sm font-medium shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          Kirim
        </button>
      </form>
    </div>

    <!-- Floating Button (Bubble) -->
    <button id="chat-bubble" aria-label="Buka chat" aria-expanded="false"
            class="group relative flex items-center gap-3 rounded-full shadow-xl border border-gray-200 bg-white px-4 pr-5 py-2">
      <div class="p-2.5 rounded-full bg-indigo-600 text-white shadow-inner group-hover:scale-105 transition-transform">
        <!-- Robot SVG Icon -->
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
          <path d="M12 2v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
          <rect x="4" y="6" width="16" height="12" rx="3" stroke="currentColor" stroke-width="1.6"/>
          <circle cx="9" cy="12" r="1.4" fill="currentColor"/>
          <circle cx="15" cy="12" r="1.4" fill="currentColor"/>
          <path d="M8 17c1.333 1 2.667 1 4 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
        </svg>
      </div>
      <span class="hidden sm:block text-sm font-medium text-gray-700">Butuh bantuan?</span>
    </button>
  </div>

<script>
  (function () {
    const bubble = document.getElementById("chat-bubble");
    const panel = document.getElementById("chat-panel");
    const closeBtn = document.getElementById("close-panel");
    const form = document.getElementById("chat-form");
    const input = document.getElementById("chat-input");
    const messages = document.getElementById("messages");

    let isOpen = false;

    // ===== Session Handling =====
    let sessionId = localStorage.getItem("chat_session_id");

    function setSession(id) {
      sessionId = id;
      localStorage.setItem("chat_session_id", id);
    }

    // ===== Panel open/close =====
    function openPanel() {
      if (isOpen) return;
      isOpen = true;
      bubble.setAttribute("aria-expanded", "true");
      panel.classList.remove("hidden");
      panel.classList.add("fade-slide-enter");
      requestAnimationFrame(() => {
        panel.classList.add("fade-slide-enter-active");
        panel.classList.remove("fade-slide-enter");
      });
      setTimeout(() => input.focus(), 180);
    }

    function closePanel() {
      if (!isOpen) return;
      isOpen = false;
      bubble.setAttribute("aria-expanded", "false");
      panel.classList.add("fade-slide-leave");
      panel.classList.add("fade-slide-leave-active");
      setTimeout(() => {
        panel.classList.remove("fade-slide-leave", "fade-slide-leave-active");
        panel.classList.add("hidden");
      }, 160);
    }

    bubble.addEventListener("click", () => (isOpen ? closePanel() : openPanel()));
    closeBtn.addEventListener("click", closePanel);

    // Close when clicking outside the panel
    document.addEventListener("click", (e) => {
      const root = document.getElementById("chatbot-root");
      if (!root.contains(e.target) && isOpen) {
        closePanel();
      }
    });

    // ===== Integrasi backend =====
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      const text = input.value.trim();
      if (!text) return;
      appendUser(text);
      input.value = "";

      // bubble loading
      const loadingId = appendBot("Sedang mengetik...");

      try {
        const res = await fetch("api/chatbot.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({
            sessionId: sessionId || "",
            message: text,
          }),
        });

        const data = await res.json();

        // Update sessionId kalau backend kasih yang baru (reset setelah 24h idle)
        if (data.sessionId && data.sessionId !== sessionId) {
          setSession(data.sessionId);
        }

        replaceBot(loadingId, data.response);
      } catch (err) {
        replaceBot(loadingId, "Terjadi kesalahan: " + err.message);
      }
    });

    // ===== Chat helpers =====
    function appendUser(text) {
      const wrap = document.createElement("div");
      wrap.className = "flex justify-end";
      wrap.innerHTML = `
        <div class="max-w-[85%] bg-indigo-600 text-white rounded-2xl rounded-tr-sm px-3 py-2 text-sm shadow">
          ${escapeHtml(text)}
        </div>
      `;
      messages.appendChild(wrap);
      messages.scrollTop = messages.scrollHeight;
    }

    function appendBot(text) {
      const id = "bot-" + Date.now();
      const row = document.createElement("div");
      row.className = "flex items-start gap-2";
      row.setAttribute("id", id);
      row.innerHTML = `
        <div class="mt-1">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" class="text-indigo-600" aria-hidden="true">
            <rect x="3" y="6" width="18" height="12" rx="3" stroke="currentColor" stroke-width="1.6"/>
            <circle cx="9" cy="12" r="1.4" fill="currentColor"/>
            <circle cx="15" cy="12" r="1.4" fill="currentColor"/>
          </svg>
        </div>
        <div class="max-w-[85%] bg-gray-100 text-gray-800 prose prose-sm rounded-2xl rounded-tl-sm px-3 py-2 text-sm shadow">
          ${escapeHtml(text)}
        </div>
      `;
      messages.appendChild(row);
      messages.scrollTop = messages.scrollHeight;
      return id;
    }

    function replaceBot(id, newText) {
      const row = document.getElementById(id);
      if (row) {
        row.querySelector("div:last-child").innerHTML = marked.parse(newText);
      }
    }

    function escapeHtml(str) {
      return str.replace(/[&<>"]+/g, (s) => {
        return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;" }[s];
      });
    }
  })();
</script>

</body>
</html>