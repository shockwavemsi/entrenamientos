document.addEventListener("DOMContentLoaded", () => {
  const menuContainer = document.getElementById("menu");

  fetch("/menu.json")
    .then((response) => response.json())
    .then((data) => renderMenu(data, menuContainer))
    .catch((error) => console.error("Error cargando el menú:", error));
});

function renderMenu(items, container) {
  items.forEach((item) => {
    const li = document.createElement("li");

    const link = document.createElement("a");
    link.textContent = item.name;
    link.href = item.url || "#";
    li.appendChild(link);

    if (item.children && item.children.length > 0) {
      li.classList.add("has-children");

      const subUl = document.createElement("ul");
      subUl.classList.add("submenu");

      item.children.forEach((child) => {
        const subLi = document.createElement("li");

        // CASO ESPECIAL: Cerrar Sesión
        if (child.name === "Cerrar Sesión") {
          const logoutLink = document.createElement("a");
          logoutLink.textContent = child.name;
          logoutLink.href = "#";
          logoutLink.className = "logout-link";

          logoutLink.addEventListener("click", function (e) {
            e.preventDefault();

            if (this.disabled) return;
            this.disabled = true;
            this.style.opacity = "0.5";

            const form = document.createElement("form");
            form.method = "POST";
            form.action = "/logout";
            form.style.display = "none";

            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "_token";
            csrfInput.value = document.querySelector(
              'meta[name="csrf-token"]',
            ).content;

            form.appendChild(csrfInput);
            document.body.appendChild(form);
            form.submit();
          });

          subLi.appendChild(logoutLink);
        } else {
          const subLink = document.createElement("a");
          subLink.textContent = child.name;
          subLink.href = child.url;
          subLi.appendChild(subLink);
        }

        subUl.appendChild(subLi);
      });

      li.appendChild(subUl);

      link.addEventListener("click", (e) => {
        e.preventDefault();
        subUl.classList.toggle("show-submenu");
        li.classList.toggle("open");
      });
    }

    container.appendChild(li);
  });
}
