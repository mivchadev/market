// NAVBAR
!(function () {
  const header = $(".header__navbar");
  const nav = $(".navbar");
  if (!header || !nav || !header.get() || !nav.get()) return;

  const container = nav.query(".list");
  const menu = $(".navbar .menu");
  const dropdownBtn = nav.query("button.item__link");
  const normal = "normal";
  const hidden = "hidden";

  const headerEl = header.get();
  const navEl = nav.get();
  const containerEl = container ? container.get() : null;
  const menuEl = menu ? menu.get() : null;
  if (!containerEl || !menuEl) return;

  const dropdownBtnEl = dropdownBtn ? dropdownBtn.get() : null;
  const dropdownItemEl = dropdownBtnEl ? dropdownBtnEl.closest(".item") : null;

  const setMenuOpen = (isOpen) => {
    menuEl.classList.toggle("active_menu", isOpen);
    containerEl.classList.toggle(hidden, !isOpen);
    menuEl.setAttribute("aria-expanded", String(isOpen));
  };

  const setDropdownOpen = (isOpen) => {
    if (!dropdownItemEl || !dropdownBtnEl) return;
    dropdownItemEl.classList.toggle("open", isOpen);
    dropdownBtnEl.setAttribute("aria-expanded", String(isOpen));
  };

  menu.on("click", function () {
    const isHidden = containerEl.classList.contains(hidden);
    setMenuOpen(isHidden);
  });

  menuEl.addEventListener("keydown", function (e) {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      setMenuOpen(containerEl.classList.contains(hidden));
    }
  });

  if (dropdownBtnEl && dropdownItemEl) {
    dropdownBtnEl.addEventListener("click", function (e) {
      e.stopPropagation();
      setDropdownOpen(!dropdownItemEl.classList.contains("open"));
    });
  }

  document.addEventListener("click", function (e) {
    if (!navEl.contains(e.target)) {
      setDropdownOpen(false);
      if (!navEl.classList.contains(normal)) {
        setMenuOpen(false);
      }
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      setDropdownOpen(false);
      setMenuOpen(false);
    }
  });

  containerEl.addEventListener("click", function (e) {
    if (e.target.closest("a") && !navEl.classList.contains(normal)) {
      setMenuOpen(false);
      setDropdownOpen(false);
    }
  });

  const responsive = () => {
    if (window.innerWidth >= 780) {
      nav.remove(hidden).add(normal);
      setMenuOpen(false);
      setDropdownOpen(false);
    } else {
      nav.remove(normal).add(hidden);
    }
  };

  const onScroll = () => {
    headerEl.classList.toggle("scrolled", window.scrollY > 12);
  };

  responsive();
  onScroll();

  window.addEventListener("resize", responsive);
  window.addEventListener("scroll", onScroll, { passive: true });
})();
