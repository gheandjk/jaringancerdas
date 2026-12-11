(() => {
  "use strict";

  const THEME_KEY = "tgs11_ghina_theme";
  const themeBtn = document.getElementById("themeToggle");

  function applyTheme(theme) {
    const val = theme === "light" ? "light" : "dark";
    document.documentElement.setAttribute("data-theme", val);
    if (themeBtn) themeBtn.textContent = val === "light" ? "🌙" : "☀️";
    try { localStorage.setItem(THEME_KEY, val); } catch {}
  }

  try {
    applyTheme(localStorage.getItem(THEME_KEY) || "dark");
  } catch {
    applyTheme("dark");
  }

  themeBtn?.addEventListener("click", () => {
    const cur = document.documentElement.getAttribute("data-theme");
    applyTheme(cur === "light" ? "dark" : "light");
  });

  // Live search & filter on list.php
  const searchInput = document.getElementById("searchInput");
  const mediaGrid = document.getElementById("mediaGrid");
  const noMatch = document.getElementById("noMatchState");
  let activeType = "all";

  function filterCards() {
    if (!mediaGrid) return;
    const q = (searchInput?.value || "").trim().toLowerCase();
    let shown = 0;
    mediaGrid.querySelectorAll(".media-card").forEach((card) => {
      const okType = activeType === "all" || card.dataset.kind === activeType;
      const okQuery = !q || (card.dataset.search || "").includes(q);
      const visible = okType && okQuery;
      card.classList.toggle("hidden", !visible);
      if (visible) shown++;
    });
    if (noMatch) noMatch.classList.toggle("hidden", shown > 0);
  }

  searchInput?.addEventListener("input", filterCards);
  document.querySelectorAll(".chip[data-type]").forEach((btn) => {
    btn.addEventListener("click", () => {
      activeType = btn.dataset.type;
      document.querySelectorAll(".chip[data-type]").forEach((b) => b.classList.toggle("active", b === btn));
      filterCards();
    });
  });

  // File preview on upload.php & edit.php
  const fileInput = document.getElementById("file");
  const previewBox = document.getElementById("filePreview");
  let lastObjectUrl = null;

  fileInput?.addEventListener("change", () => {
    if (!previewBox) return;
    if (lastObjectUrl) {
      URL.revokeObjectURL(lastObjectUrl);
      lastObjectUrl = null;
    }
    const file = fileInput.files[0];
    if (!file) {
      previewBox.classList.add("hidden");
      previewBox.innerHTML = "";
      return;
    }
    const url = URL.createObjectURL(file);
    lastObjectUrl = url;
    previewBox.classList.remove("hidden");
    if (file.type.startsWith("image/")) {
      previewBox.innerHTML = `<img src="${url}" alt="Pratinjau">`;
    } else if (file.type.startsWith("video/")) {
      previewBox.innerHTML = `<video controls src="${url}"></video>`;
    } else if (file.type.startsWith("audio/")) {
      previewBox.innerHTML = `<audio controls src="${url}" style="width:100%"></audio>`;
    } else {
      previewBox.textContent = `File dipilih: ${file.name}`;
    }
  });
})();
