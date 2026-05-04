<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terminarz spotkań i zadań</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg:        #F5F1EB;
    --surface:   #FFFDF9;
    --border:    #D8D0C4;
    --border-soft: #EAE4DC;
    --text:      #1A1714;
    --text-muted:#7A7167;
    --accent:    #2D5016;
    --accent-lt: #E8F0E1;
    --meet:      #1A3A5C;
    --meet-lt:   #E1EAF5;
    --warn:      #8B1F1F;
    --warn-lt:   #F5E1E1;
    --radius-sm: 6px;
    --radius-md: 10px;
    --radius-lg: 16px;
    --shadow:    0 4px 24px rgba(0,0,0,0.08);
    --shadow-lg: 0 12px 48px rgba(0,0,0,0.14);
    font-family: 'DM Sans', sans-serif;
  }

  body {
    background: var(--bg);
    color: var(--text);
    min-height: 100vh;
    padding: 2rem 1rem 4rem;
  }

  /* ── Header ── */
  header {
    max-width: 960px;
    margin: 0 auto 2.5rem;
    display: flex;
    align-items: baseline;
    gap: 1.5rem;
  }
  header h1 {
    font-family: 'DM Serif Display', serif;
    font-size: 2rem;
    font-weight: 400;
    letter-spacing: -0.02em;
    color: var(--text);
  }
  header .subtitle {
    font-size: 0.875rem;
    color: var(--text-muted);
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  /* ── Nav ── */
  .cal-nav {
    max-width: 960px;
    margin: 0 auto 1.25rem;
    display: flex;
    align-items: center;
    gap: 1rem;
  }
  .cal-nav button {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    width: 36px; height: 36px;
    font-size: 1.1rem;
    cursor: pointer;
    color: var(--text);
    transition: background 0.15s;
    display: flex; align-items: center; justify-content: center;
  }
  .cal-nav button:hover { background: var(--border-soft); }
  .cal-nav .month-label {
    font-family: 'DM Serif Display', serif;
    font-size: 1.4rem;
    min-width: 220px;
    letter-spacing: -0.01em;
  }

  /* ── Grid ── */
  .cal-grid {
    max-width: 960px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 4px;
  }
  .day-header {
    text-align: center;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
    padding: 0.5rem 0;
  }
  .day-cell {
    background: var(--surface);
    border: 1px solid var(--border-soft);
    border-radius: var(--radius-md);
    min-height: 86px;
    padding: 8px;
    cursor: pointer;
    transition: border-color 0.15s, transform 0.12s;
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .day-cell:hover { border-color: var(--border); transform: translateY(-1px); }
  .day-cell.empty { background: transparent; border-color: transparent; cursor: default; }
  .day-cell.empty:hover { transform: none; }
  .day-cell.today .day-num {
    background: var(--text);
    color: var(--bg);
    border-radius: 50%;
  }
  .day-num {
    font-size: 0.8rem;
    font-weight: 600;
    color: var(--text-muted);
    width: 24px; height: 24px;
    display: flex; align-items: center; justify-content: center;
    align-self: flex-end;
    flex-shrink: 0;
  }
  .day-events {
    display: flex;
    flex-direction: column;
    gap: 3px;
    overflow: hidden;
  }
  .ev-chip {
    font-size: 0.67rem;
    font-weight: 500;
    padding: 2px 6px;
    border-radius: 4px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: 0.01em;
  }
  .ev-chip.zadanie  { background: var(--accent-lt); color: var(--accent); }
  .ev-chip.spotkanie { background: var(--meet-lt);  color: var(--meet); }
  .ev-more {
    font-size: 0.65rem;
    color: var(--text-muted);
    font-weight: 500;
    padding-left: 4px;
  }

  /* ── Overlay + Popup ── */
  .overlay {
    position: fixed; inset: 0;
    background: rgba(26,23,20,0.45);
    display: flex; align-items: center; justify-content: center;
    z-index: 100;
    opacity: 0;
    transition: opacity 0.2s;
    pointer-events: none;
  }
  .overlay.visible { opacity: 1; pointer-events: all; }

  .popup {
    background: var(--surface);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    width: min(480px, calc(100vw - 2rem));
    padding: 1.75rem 2rem;
    transform: translateY(12px);
    transition: transform 0.22s cubic-bezier(.4,0,.2,1);
  }
  .overlay.visible .popup { transform: translateY(0); }

  .popup-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    margin-bottom: 1.25rem;
  }
  .popup-title {
    font-family: 'DM Serif Display', serif;
    font-size: 1.25rem;
    font-weight: 400;
    color: var(--text);
  }
  .popup-close {
    background: none; border: none; cursor: pointer;
    color: var(--text-muted); font-size: 1.2rem;
    line-height: 1; padding: 2px 4px;
    border-radius: var(--radius-sm);
    transition: background 0.12s;
  }
  .popup-close:hover { background: var(--border-soft); }

  /* Events list popup */
  .events-list { list-style: none; display: flex; flex-direction: column; gap: 8px; margin-bottom: 1rem; }
  .event-item {
    display: flex; align-items: flex-start; gap: 10px;
    padding: 10px 12px;
    border-radius: var(--radius-sm);
    border: 1px solid var(--border-soft);
  }
  .event-badge {
    font-size: 0.65rem; font-weight: 600; text-transform: uppercase;
    letter-spacing: 0.06em; padding: 3px 7px; border-radius: 4px;
    white-space: nowrap; flex-shrink: 0; margin-top: 1px;
  }
  .event-badge.zadanie  { background: var(--accent-lt); color: var(--accent); }
  .event-badge.spotkanie { background: var(--meet-lt);  color: var(--meet); }
  .event-info { flex: 1; min-width: 0; }
  .event-info strong { font-size: 0.875rem; font-weight: 500; display: block; }
  .event-info span { font-size: 0.78rem; color: var(--text-muted); }
  .event-info p { font-size: 0.78rem; color: var(--text-muted); margin-top: 2px; white-space: pre-wrap; }
  .event-delete {
    background: none; border: none; cursor: pointer;
    color: var(--text-muted); font-size: 0.8rem; padding: 2px 6px;
    border-radius: var(--radius-sm); flex-shrink: 0;
    transition: background 0.12s, color 0.12s;
  }
  .event-delete:hover { background: var(--warn-lt); color: var(--warn); }

  /* Form popup */
  .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 1rem; }
  .form-group label { font-size: 0.8rem; font-weight: 600; color: var(--text-muted); letter-spacing: 0.04em; text-transform: uppercase; }
  .form-group select,
  .form-group input,
  .form-group textarea {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 8px 10px;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    color: var(--text);
    transition: border-color 0.15s;
    outline: none;
    width: 100%;
  }
  .form-group select:focus,
  .form-group input:focus,
  .form-group textarea:focus { border-color: var(--accent); }
  .form-group textarea { resize: vertical; min-height: 80px; }
  .form-group .hint { font-size: 0.72rem; color: var(--text-muted); }

  .form-error {
    font-size: 0.8rem; color: var(--warn);
    background: var(--warn-lt);
    border-radius: var(--radius-sm);
    padding: 8px 10px;
    margin-bottom: 0.75rem;
    display: none;
  }
  .form-error.visible { display: block; }

  .btn-row { display: flex; gap: 8px; justify-content: flex-end; margin-top: 0.5rem; }
  .btn {
    padding: 8px 18px; border-radius: var(--radius-sm);
    font-family: 'DM Sans', sans-serif; font-size: 0.875rem; font-weight: 500;
    cursor: pointer; border: 1px solid transparent; transition: background 0.15s;
  }
  .btn-secondary { background: transparent; border-color: var(--border); color: var(--text-muted); }
  .btn-secondary:hover { background: var(--border-soft); }
  .btn-primary { background: var(--accent); color: #fff; border-color: var(--accent); }
  .btn-primary:hover { background: #213d0f; }
  .btn-add { width: 100%; padding: 9px; background: var(--accent-lt); color: var(--accent); border: 1px dashed var(--accent); border-radius: var(--radius-sm); font-family: 'DM Sans', sans-serif; font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: background 0.15s; }
  .btn-add:hover { background: #d4e8c5; }

  /* Spinner */
  .spinner {
    display: inline-block; width: 16px; height: 16px;
    border: 2px solid rgba(255,255,255,0.4); border-top-color: #fff;
    border-radius: 50%; animation: spin 0.6s linear infinite;
    vertical-align: middle; margin-right: 6px;
  }
  @keyframes spin { to { transform: rotate(360deg); } }

  /* Toast */
  #toast {
    position: fixed; bottom: 2rem; right: 2rem;
    background: var(--text); color: var(--bg);
    padding: 10px 18px; border-radius: var(--radius-sm);
    font-size: 0.875rem; font-weight: 500;
    z-index: 200; opacity: 0; transform: translateY(8px);
    transition: opacity 0.2s, transform 0.2s;
    pointer-events: none;
  }
  #toast.show { opacity: 1; transform: translateY(0); }
  #toast.err { background: var(--warn); }

  .sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; }
</style>
</head>
<body>

<header>
  <h1>Terminarz</h1>
  <span class="subtitle">spotkań i zadań</span>
</header>

<nav class="cal-nav" aria-label="Nawigacja po miesiącach">
  <button id="btnPrev" aria-label="Poprzedni miesiąc">&#8592;</button>
  <span class="month-label" id="monthLabel" aria-live="polite"></span>
  <button id="btnNext" aria-label="Następny miesiąc">&#8594;</button>
</nav>

<main>
  <div class="cal-grid" id="calGrid" role="grid" aria-label="Kalendarz"></div>
</main>

<!-- Overlay -->
<div class="overlay" id="overlay" role="dialog" aria-modal="true" aria-labelledby="popupTitle">
  <div class="popup" id="popup">
    <div class="popup-header">
      <span class="popup-title" id="popupTitle"></span>
      <button class="popup-close" id="popupClose" aria-label="Zamknij">&#10005;</button>
    </div>
    <div id="popupBody"></div>
  </div>
</div>

<div id="toast" role="status" aria-live="polite"></div>

<script>
'use strict';

// ── State ──────────────────────────────────────────────────────────────────
const state = {
  rok: new Date().getFullYear(),
  miesiac: new Date().getMonth() + 1,
  dane: {},          // { 'YYYY-MM-DD': [...zdarzenia] }
  loading: false,
};

// ── Helpers ────────────────────────────────────────────────────────────────
const MONTHS_PL = ['Styczeń','Luty','Marzec','Kwiecień','Maj','Czerwiec',
                   'Lipiec','Sierpień','Wrzesień','Październik','Listopad','Grudzień'];
const DAYS_PL   = ['Pon','Wt','Śr','Czw','Pt','Sob','Nie'];

function pad(n) { return String(n).padStart(2, '0'); }

function fmtDate(isoStr) {
  const d = new Date(isoStr);
  return d.toLocaleDateString('pl-PL', { day: 'numeric', month: 'long', year: 'numeric' });
}
function fmtTime(isoStr) {
  return isoStr.substring(11, 16);
}

function showToast(msg, isErr = false) {
  const t = document.getElementById('toast');
  t.textContent = msg;
  t.className = isErr ? 'err' : '';
  t.classList.add('show');
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.remove('show'), 3000);
}

function el(tag, attrs = {}, children = []) {
  const node = document.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (k === 'class') node.className = v;
    else if (k.startsWith('data-')) node.dataset[k.slice(5)] = v;
    else if (k === 'text') node.textContent = v;
    else node.setAttribute(k, v);
  }
  for (const child of children) {
    if (typeof child === 'string') node.appendChild(document.createTextNode(child));
    else if (child) node.appendChild(child);
  }
  return node;
}

// ── API ────────────────────────────────────────────────────────────────────
async function apiFetch(url, options = {}) {
  const res = await fetch(url, options);
  const json = await res.json();
  if (!res.ok) throw new Error(json.error || 'Błąd serwera');
  return json;
}

async function pobierzMiesiac() {
  if (state.loading) return;
  state.loading = true;
  try {
    const data = await apiFetch(`api.php?action=miesiac&rok=${state.rok}&miesiac=${state.miesiac}`);
    state.dane = data.dane || {};
    renderCalendar();
  } catch (e) {
    showToast('Nie udało się pobrać danych: ' + e.message, true);
  } finally {
    state.loading = false;
  }
}

async function dodajZdarzenie(formData) {
  return apiFetch('api.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(formData),
  });
}

async function usunZdarzenie(id) {
  return apiFetch(`api.php?id=${id}`, { method: 'DELETE' });
}

// ── Calendar Render ────────────────────────────────────────────────────────
function renderCalendar() {
  const grid = document.getElementById('calGrid');
  // Remove all children without innerHTML
  while (grid.firstChild) grid.removeChild(grid.firstChild);

  // Day headers
  for (const d of DAYS_PL) {
    grid.appendChild(el('div', { class: 'day-header', 'aria-hidden': 'true' }, [d]));
  }

  document.getElementById('monthLabel').textContent =
    `${MONTHS_PL[state.miesiac - 1]} ${state.rok}`;

  const firstDay   = new Date(state.rok, state.miesiac - 1, 1);
  const lastDay    = new Date(state.rok, state.miesiac, 0);
  const startDow   = (firstDay.getDay() + 6) % 7; // Mon=0
  const today      = new Date();
  const todayStr   = `${today.getFullYear()}-${pad(today.getMonth()+1)}-${pad(today.getDate())}`;

  // Leading empty cells
  for (let i = 0; i < startDow; i++) {
    grid.appendChild(el('div', { class: 'day-cell empty', 'aria-hidden': 'true' }));
  }

  // Day cells
  for (let d = 1; d <= lastDay.getDate(); d++) {
    const dateStr = `${state.rok}-${pad(state.miesiac)}-${pad(d)}`;
    const zdarzenia = state.dane[dateStr] || [];
    const isToday = dateStr === todayStr;

    const cell = el('div', {
      class: 'day-cell' + (isToday ? ' today' : ''),
      role: 'button',
      tabindex: '0',
      'aria-label': `${d} ${MONTHS_PL[state.miesiac-1]}, ${zdarzenia.length} zdarzeń`,
      'data-date': dateStr,
    });

    // Day number
    const numEl = el('div', { class: 'day-num' }, [String(d)]);
    cell.appendChild(numEl);

    // Event chips
    if (zdarzenia.length > 0) {
      const evDiv = el('div', { class: 'day-events' });
      const maxChips = 2;
      const visible = zdarzenia.slice(0, maxChips);
      for (const z of visible) {
        const chip = el('div', { class: `ev-chip ${z.typ}` }, [z.tytul]);
        evDiv.appendChild(chip);
      }
      if (zdarzenia.length > maxChips) {
        evDiv.appendChild(el('div', { class: 'ev-more' }, [`+${zdarzenia.length - maxChips} więcej`]));
      }
      cell.appendChild(evDiv);
    }

    cell.addEventListener('click', () => onDayClick(dateStr, zdarzenia));
    cell.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); onDayClick(dateStr, zdarzenia); } });

    grid.appendChild(cell);
  }
}

// ── Popup logic ────────────────────────────────────────────────────────────
function openOverlay() {
  const ov = document.getElementById('overlay');
  ov.classList.add('visible');
  document.getElementById('popupClose').focus();
}
function closeOverlay() {
  document.getElementById('overlay').classList.remove('visible');
}

function onDayClick(dateStr, zdarzenia) {
  if (zdarzenia.length > 0) {
    showEventsPopup(dateStr, zdarzenia);
  } else {
    showFormPopup(dateStr);
  }
}

function showEventsPopup(dateStr, zdarzenia) {
  document.getElementById('popupTitle').textContent = fmtDate(dateStr + 'T00:00:00');

  const body = document.getElementById('popupBody');
  while (body.firstChild) body.removeChild(body.firstChild);

  const list = el('ul', { class: 'events-list' });
  for (const z of zdarzenia) {
    const item = el('li', { class: 'event-item' });
    const badge = el('span', { class: `event-badge ${z.typ}` }, [z.typ]);
    const info  = el('div', { class: 'event-info' });

    const strong = el('strong', {}, [z.tytul]);
    const timeEl = el('span', {}, [fmtTime(z.data_czas)]);
    info.appendChild(strong);
    info.appendChild(timeEl);
    if (z.opis) {
      const desc = el('p', {}, [z.opis]);
      info.appendChild(desc);
    }

    const delBtn = el('button', { class: 'event-delete', 'aria-label': 'Usuń zdarzenie ' + z.tytul }, ['✕']);
    delBtn.addEventListener('click', async () => {
      delBtn.disabled = true;
      delBtn.textContent = '…';
      try {
        await usunZdarzenie(z.id);
        showToast('Zdarzenie usunięto.');
        closeOverlay();
        await pobierzMiesiac();
      } catch (e) {
        showToast('Nie udało się usunąć: ' + e.message, true);
        delBtn.disabled = false;
        delBtn.textContent = '✕';
      }
    });

    item.appendChild(badge);
    item.appendChild(info);
    item.appendChild(delBtn);
    list.appendChild(item);
  }

  body.appendChild(list);

  const addBtn = el('button', { class: 'btn-add' }, ['+ Dodaj nowe zdarzenie w tym dniu']);
  addBtn.addEventListener('click', () => showFormPopup(dateStr));
  body.appendChild(addBtn);

  openOverlay();
}

function showFormPopup(dateStr, prefill = null) {
  document.getElementById('popupTitle').textContent = 'Nowe zdarzenie';

  const body = document.getElementById('popupBody');
  while (body.firstChild) body.removeChild(body.firstChild);

  // Error area
  const errDiv = el('div', { class: 'form-error', role: 'alert', id: 'formErr' });
  body.appendChild(errDiv);

  // Typ
  const grpTyp = el('div', { class: 'form-group' });
  grpTyp.appendChild(el('label', { for: 'fTyp' }, ['Typ zdarzenia']));
  const selTyp = el('select', { id: 'fTyp', name: 'typ', required: '' });
  selTyp.appendChild(el('option', { value: 'zadanie' }, ['Zadanie']));
  selTyp.appendChild(el('option', { value: 'spotkanie' }, ['Spotkanie']));
  grpTyp.appendChild(selTyp);
  body.appendChild(grpTyp);

  // Tytuł
  const grpTyt = el('div', { class: 'form-group' });
  grpTyt.appendChild(el('label', { for: 'fTytul' }, ['Tytuł']));
  const inpTytul = el('input', { type: 'text', id: 'fTytul', name: 'tytul', required: '', maxlength: '255', placeholder: 'Wpisz tytuł…' });
  grpTyt.appendChild(inpTytul);
  body.appendChild(grpTyt);

  // Data i godzina
  const grpData = el('div', { class: 'form-group' });
  grpData.appendChild(el('label', { for: 'fData' }, ['Data i godzina']));
  const inpData = el('input', { type: 'datetime-local', id: 'fData', name: 'data_czas', required: '' });
  // Preselect clicked date at 09:00
  inpData.value = dateStr + 'T09:00';
  grpData.appendChild(inpData);
  body.appendChild(grpData);

  // Opis
  const grpOpis = el('div', { class: 'form-group' });
  grpOpis.appendChild(el('label', { for: 'fOpis' }, ['Opis']));
  const taOpis = el('textarea', { id: 'fOpis', name: 'opis', rows: '3', placeholder: 'Opcjonalny opis…' });
  grpOpis.appendChild(taOpis);
  grpOpis.appendChild(el('span', { class: 'hint' }, ['Pole opcjonalne']));
  body.appendChild(grpOpis);

  // Buttons
  const btnRow = el('div', { class: 'btn-row' });
  const btnCancel = el('button', { class: 'btn btn-secondary', type: 'button' }, ['Anuluj']);
  const btnSave   = el('button', { class: 'btn btn-primary', type: 'button' }, ['Zapisz']);

  btnCancel.addEventListener('click', closeOverlay);
  btnSave.addEventListener('click', async () => {
    const typ      = selTyp.value;
    const tytul    = inpTytul.value.trim();
    const dataCzas = inpData.value;
    const opis     = taOpis.value.trim();

    const errEl = document.getElementById('formErr');

    // Client-side validation (no alert/confirm!)
    if (!tytul) {
      errEl.textContent = 'Tytuł jest wymagany.';
      errEl.classList.add('visible');
      inpTytul.focus();
      return;
    }
    if (!dataCzas) {
      errEl.textContent = 'Data i godzina są wymagane.';
      errEl.classList.add('visible');
      inpData.focus();
      return;
    }
    errEl.classList.remove('visible');

    // Disable button, show spinner
    btnSave.disabled = true;
    while (btnSave.firstChild) btnSave.removeChild(btnSave.firstChild);
    btnSave.appendChild(el('span', { class: 'spinner', 'aria-hidden': 'true' }));
    btnSave.appendChild(document.createTextNode('Zapisywanie…'));

    try {
      await dodajZdarzenie({ typ, tytul, data_czas: dataCzas, opis });
      showToast('Zdarzenie dodano pomyślnie!');
      closeOverlay();
      await pobierzMiesiac();
    } catch (e) {
      errEl.textContent = e.message;
      errEl.classList.add('visible');
      btnSave.disabled = false;
      while (btnSave.firstChild) btnSave.removeChild(btnSave.firstChild);
      btnSave.appendChild(document.createTextNode('Zapisz'));
    }
  });

  btnRow.appendChild(btnCancel);
  btnRow.appendChild(btnSave);
  body.appendChild(btnRow);

  openOverlay();
  inpTytul.focus();
}

// ── Navigation ─────────────────────────────────────────────────────────────
document.getElementById('btnPrev').addEventListener('click', () => {
  state.miesiac--;
  if (state.miesiac < 1) { state.miesiac = 12; state.rok--; }
  pobierzMiesiac();
});
document.getElementById('btnNext').addEventListener('click', () => {
  state.miesiac++;
  if (state.miesiac > 12) { state.miesiac = 1; state.rok++; }
  pobierzMiesiac();
});
document.getElementById('popupClose').addEventListener('click', closeOverlay);
document.getElementById('overlay').addEventListener('click', e => {
  if (e.target === document.getElementById('overlay')) closeOverlay();
});
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') closeOverlay();
});

// ── Init ───────────────────────────────────────────────────────────────────
pobierzMiesiac();
</script>
</body>
</html>
