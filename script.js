document.addEventListener("DOMContentLoaded", function () {
  const COLOR_THEME_KEY = "portfolio-color-theme";
  const colorThemes = ["blue", "purple", "red", "yellow", "green"];

  function applyColorTheme(name) {
    if (!colorThemes.includes(name)) name = "blue";
    document.documentElement.dataset.colorTheme = name;
    localStorage.setItem(COLOR_THEME_KEY, name);
    document.querySelectorAll(".theme-swatch[data-color-theme]").forEach(function (btn) {
      const active = btn.getAttribute("data-color-theme") === name;
      btn.setAttribute("aria-pressed", active ? "true" : "false");
    });
  }

  const savedColor = localStorage.getItem(COLOR_THEME_KEY);
  if (savedColor && colorThemes.includes(savedColor)) {
    applyColorTheme(savedColor);
  }

  document.querySelectorAll(".theme-swatch[data-color-theme]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      applyColorTheme(btn.getAttribute("data-color-theme"));
    });
  });

  const heroMatrix = document.getElementById("hero-matrix");
  if (heroMatrix) {
    const patterns = 5;
    const columnsPerPattern = 40;
    for (let p = 0; p < patterns; p++) {
      const pattern = document.createElement("div");
      pattern.className = "matrix-pattern";
      for (let c = 0; c < columnsPerPattern; c++) {
        const col = document.createElement("div");
        col.className = "matrix-column";
        pattern.appendChild(col);
      }
      heroMatrix.appendChild(pattern);
    }
  }

  // Smooth scroll for in-page nav links
  document.querySelectorAll('a[href^="#"]').forEach((link) => {
    link.addEventListener("click", (e) => {
      const targetId = link.getAttribute("href");
      if (!targetId || targetId === "#") return;

      const target = document.querySelector(targetId);
      if (!target) return;

      e.preventDefault();
      const top = target.getBoundingClientRect().top + window.scrollY - 72; // account for header
      window.scrollTo({ top, behavior: "smooth" });
    });
  });

  // Set current year in footer
  const yearEl = document.getElementById("year");
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear().toString();
  }

  // Simple client-side validation (works with your PHP backend)
  const form = document.getElementById("contact-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      let isValid = true;

      const setError = (name, message) => {
        const errorEl = form.querySelector(`.error[data-for="${name}"]`);
        if (errorEl) errorEl.textContent = message || "";
      };

      const fullName = form.full_name.value.trim();
      const email = form.email.value.trim();
      const message = form.message.value.trim();

      setError("full_name", "");
      setError("email", "");
      setError("message", "");

      if (!fullName) {
        setError("full_name", "Please enter your name.");
        isValid = false;
      }

      if (!email) {
        setError("email", "Please enter your email.");
        isValid = false;
      } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setError("email", "Please enter a valid email address.");
        isValid = false;
      }

      if (!message) {
        setError("message", "Please enter a message.");
        isValid = false;
      }

      if (!isValid) {
        e.preventDefault();
      }
    });
  }

  // Dark/Light theme toggle with persistence
  const themeToggle = document.getElementById("theme-toggle");
  const savedTheme = localStorage.getItem("portfolio-theme");
  if (savedTheme === "light") {
    document.body.classList.add("light-theme");
  }
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      document.body.classList.toggle("light-theme");
      localStorage.setItem(
        "portfolio-theme",
        document.body.classList.contains("light-theme") ? "light" : "dark"
      );
    });
  }

  // AJAX project loading
  const projectGrid = document.getElementById("project-grid");
  if (projectGrid) {
    fetch("api/projects.php")
      .then((response) => response.json())
      .then((data) => {
        if (!data.success || !Array.isArray(data.projects)) {
          throw new Error("Invalid API response");
        }

        if (data.projects.length === 0) {
          projectGrid.innerHTML = `
            <article class="card project-card">
              <h3>No projects yet</h3>
              <p>Add your first project from the admin dashboard.</p>
              <a href="admin/login.php" class="card-link">Open admin</a>
            </article>
          `;
          return;
        }

        projectGrid.innerHTML = data.projects
          .map((project) => {
            const safeTitle = String(project.title || "");
            const safeDesc = String(project.description || "");
            const safeTech = String(project.technologies || "");
            const safeLink = String(project.project_link || "").trim();
            const linkMarkup = safeLink
              ? `<a href="${safeLink}" class="card-link" target="_blank" rel="noopener noreferrer">View project</a>`
              : `<span class="card-link">Link coming soon</span>`;

            return `
              <article class="card project-card">
                <h3>${safeTitle}</h3>
                <p>${safeDesc}</p>
                ${safeTech ? `<p><strong>Tech:</strong> ${safeTech}</p>` : ""}
                ${linkMarkup}
              </article>
            `;
          })
          .join("");
      })
      .catch(() => {
        projectGrid.innerHTML = `
          <article class="card project-card">
            <h3>Could not load projects</h3>
            <p>Check database connection and API endpoint configuration.</p>
          </article>
        `;
      });
  }
});

