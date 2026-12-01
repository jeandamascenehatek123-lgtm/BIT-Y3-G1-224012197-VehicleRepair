(function () {
  'use strict';

  // --- Mobile menu ---
  const menuBtn = document.querySelector('.menu-btn');
  if (menuBtn) {
    menuBtn.addEventListener('click', () => {
      const open = document.getElementById('nav').classList.toggle('open');
      menuBtn.setAttribute('aria-expanded', String(open));
    });
  }

  // --- Confirm before any delete form ---
  document.addEventListener('submit', (e) => {
    const f = e.target;
    if (f.classList && f.classList.contains('js-confirm') && !window.confirm(f.dataset.confirm || 'Are you sure?')) {
      e.preventDefault();
    }
  });

  // --- Client-side validation (fast feedback only; the server is authoritative) ---
  document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      form.querySelectorAll('.js-error').forEach((n) => n.remove());
      let firstBad = null;
      form.querySelectorAll('input, select, textarea').forEach((field) => {
        field.removeAttribute('aria-invalid');
        if (field.type === 'hidden' || field.checkValidity()) return;
        field.setAttribute('aria-invalid', 'true');
        const msg = document.createElement('span');
        msg.className = 'error js-error';
        msg.textContent = field.title || field.validationMessage;
        field.parentNode.appendChild(msg);
        firstBad = firstBad || field;
      });
      if (firstBad) { e.preventDefault(); firstBad.focus(); }
    });
  });

  // --- Live vehicle search: debounce + AbortController + loading/empty/error states ---
  const input = document.getElementById('vehicle-search');
  const table = document.getElementById('vehicle-table');
  if (!input || !table) return;
  const body = document.getElementById('vehicle-body');
  const status = document.getElementById('search-status');
  let timer, controller;

  function cell(text) { const td = document.createElement('td'); td.textContent = text; return td; }

  function row(v) {
    const tr = document.createElement('tr');
    [v.plate_no, v.model, v.year, v.owner].forEach((t) => tr.appendChild(cell(t)));   // textContent => safe from XSS
    const actions = document.createElement('td');
    actions.className = 'row-actions';
    if (table.dataset.canEdit === '1') {
      const a = document.createElement('a');
      a.className = 'btn btn-ghost btn-sm';
      a.textContent = 'Edit';
      a.href = table.dataset.editUrl + encodeURIComponent(v.vehicle_id);
      actions.appendChild(a);
    }
    if (table.dataset.canDelete === '1') {
      const f = document.createElement('form');
      f.method = 'post'; f.action = table.dataset.deleteUrl;
      f.className = 'inline js-confirm';
      f.dataset.confirm = 'Delete ' + v.plate_no + '? This cannot be undone.';
      [['csrf', table.dataset.csrf], ['id', v.vehicle_id]].forEach(([n, val]) => {
        const h = document.createElement('input');
        h.type = 'hidden'; h.name = n; h.value = val; f.appendChild(h);
      });
      const b = document.createElement('button');
      b.type = 'submit'; b.className = 'btn btn-danger btn-sm'; b.textContent = 'Delete';
      f.appendChild(b);
      actions.appendChild(f);
    }
    tr.appendChild(actions);
    return tr;
  }

  function render(list) {
    body.replaceChildren();
    if (!list.length) {
      const tr = document.createElement('tr');
      const td = cell('No vehicles match. Try a different search or add a vehicle.');
      td.colSpan = 5; td.className = 'empty';
      tr.appendChild(td); body.appendChild(tr);
      return;
    }
    list.forEach((v) => body.appendChild(row(v)));
  }

  async function search() {
    if (controller) controller.abort();
    controller = new AbortController();
    status.textContent = 'Searching...';
    try {
      const result = await apiGet(table.dataset.api + '&q=' + encodeURIComponent(input.value.trim()), { signal: controller.signal });
      render(result.data);
      status.textContent = result.meta.count + ' vehicle(s) found';
    } catch (err) {
      if (err.name === 'AbortError') return;          // a newer search replaced this one
      status.textContent = 'Search failed: ' + err.message;
    }
  }

  input.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(search, 300); });
  input.form.addEventListener('submit', (e) => { e.preventDefault(); clearTimeout(timer); search(); });
})();
