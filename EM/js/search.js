/**
 * AJAX Live Search (XMLHttpRequest returning JSON)
 * Uses safe DOM creation (textContent) to prevent XSS.
 */

(function () {
  const input = document.getElementById("searchkey");
  const roleSelect = document.getElementById("searchRole");
  const resultsEl = document.getElementById("searchResults");
  const countEl = document.getElementById("searchCount");

  if (!input || !resultsEl) {
    return;
  }

  let debounceTimer = null;

  function makeEl(tag, className, text) {
    const el = document.createElement(tag);
    if (className) el.className = className;
    if (text !== undefined && text !== null) el.textContent = String(text);
    return el;
  }

  function makeMetaRow(label, value) {
    const span = document.createElement("span");
    const strong = makeEl("strong", "", label + ": ");
    span.appendChild(strong);
    span.appendChild(document.createTextNode(String(value || "—")));
    return span;
  }

  function renderResults(items) {
    resultsEl.innerHTML = "";

    if (!items || items.length === 0) {
      if (countEl) countEl.textContent = "0 employees found";
      const empty = makeEl("div", "empty-state", "No matching employees found. Try another keyword or role.");
      resultsEl.appendChild(empty);
      return;
    }

    if (countEl) {
      countEl.textContent = items.length + (items.length === 1 ? " employee found" : " employees found");
    }

    const grid = makeEl("div", "search-cards");

    items.forEach((emp) => {
      const card = makeEl("div", "emp-card");

      const top = makeEl("div", "emp-card-top");
      const img = document.createElement("img");
      img.className = "avatar-sm";
      img.src = emp.avatar || "../image/emp.jpg";
      img.alt = emp.name || "Employee";
      img.style.width = "48px";
      img.style.height = "48px";

      const titleWrap = document.createElement("div");
      titleWrap.appendChild(makeEl("h4", "", emp.name));
      titleWrap.appendChild(makeEl("small", "", emp.emp_id + " · " + (emp.designation || "Staff")));

      top.appendChild(img);
      top.appendChild(titleWrap);
      card.appendChild(top);

      const meta = makeEl("div", "emp-card-meta");
      meta.appendChild(makeMetaRow("Email", emp.email));
      meta.appendChild(makeMetaRow("Phone", emp.phone));
      meta.appendChild(makeMetaRow("Department", emp.department));
      if (emp.salary !== null && emp.salary !== undefined) {
        meta.appendChild(makeMetaRow("Salary", "৳" + Number(emp.salary || 0).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })));
      }
      card.appendChild(meta);

      const footer = makeEl("div", "");
      footer.style.display = "flex";
      footer.style.justifyContent = "space-between";
      footer.style.alignItems = "center";

      const badges = makeEl("div", "");
      badges.style.display = "flex";
      badges.style.gap = "6px";
      badges.appendChild(makeEl("span", "badge badge-" + emp.role, emp.role));
      badges.appendChild(makeEl("span", "badge badge-" + emp.status, emp.status));

      footer.appendChild(badges);
      if (emp.can_edit) {
        const editLink = makeEl("a", "btn btn-outline btn-sm", "Edit");
        editLink.href = "employee_form.php?id=" + encodeURIComponent(emp.id);
        footer.appendChild(editLink);
      }
      card.appendChild(footer);

      grid.appendChild(card);
    });

    resultsEl.appendChild(grid);
  }

  function loadData() {
    const query = encodeURIComponent(input.value.trim());
    const role = roleSelect ? encodeURIComponent(roleSelect.value) : "";

    const xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function () {
      if (this.readyState === 4) {
        if (this.status === 200) {
          try {
            const payload = JSON.parse(this.responseText);
            renderResults(payload.results || []);
          } catch (err) {
            if (countEl) countEl.textContent = "Error parsing search response.";
          }
        } else {
          if (countEl) countEl.textContent = "Search request failed (" + this.status + ").";
        }
      }
    };

    xhr.open("GET", "../control/searchuser_control.php?searchkey=" + query + "&role=" + role, true);
    xhr.send();
  }

  function scheduleLoad() {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(loadData, 180);
  }

  input.addEventListener("keyup", scheduleLoad);
  input.addEventListener("search", scheduleLoad);
  if (roleSelect) {
    roleSelect.addEventListener("change", loadData);
  }

  // Initial load so admin sees employees immediately
  loadData();
})();
