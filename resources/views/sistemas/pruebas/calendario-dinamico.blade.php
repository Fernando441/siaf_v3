@extends('layouts.app')
@push('scripts')
{{-- <script src="{{ asset('js/Usuarios.js') }}"></script> --}}
<script src="{{ asset('js/sistemas/PruebasSistemas.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons (symbol icons) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
@endpush
@section('title')
  Inventario de usuarios inactivos
@endsection
@section('content')
  <style>
    body {
      background: #f4f5f7;
      padding: 20px;
    }
    .demo-wrap {
      max-width: 1100px;
      margin: 0 auto;
    }
    #output {
      margin-top: 16px;
      background: #052c65;
      color: #cfe2ff;
      padding: 12px;
      border-radius: 6px;
      font-family: monospace;
      white-space: pre;
      overflow: auto;
      max-height: 220px;
    }
  </style>


<div class="demo-wrap">

    <h1 class="h3 mb-3"><i class="bi bi-calendar3"></i> Calendario</h1>

    <div class="btn-toolbar gap-2 mb-3">
{{--       <button class="btn btn-outline-primary btn-sm" onclick="dsCalendar.showMonth()">
        <i class="bi bi-calendar-week"></i> MES
      </button>
      <button class="btn btn-outline-primary btn-sm" onclick="dsCalendar.showYear()">
        <i class="bi bi-calendar3"></i> AÑO
      </button> --}}
{{--       <button class="btn btn-outline-success btn-sm" onclick="demoAddNote()">
        <i class="bi bi-sticky"></i> Demo note
      </button>
      <button class="btn btn-outline-success btn-sm" onclick="demoAddSpan()">
        <i class="bi bi-calendar-range"></i> Demo span
      </button> --}}
      <button class="btn btn-outline-danger btn-sm" onclick="dsCalendar.clearNotes()">
        <i class="bi bi-trash"></i> Clear notes
      </button>
{{--       <button class="btn btn-outline-secondary btn-sm" onclick="showData()">
        <i class="bi bi-braces"></i> Get data
      </button> --}}
    </div>

    <!-- calendar renders here -->
    <div id="ds-calendar"></div>

    {{-- <div id="output">{}</div> --}}

  </div>

  <!-- Bootstrap 5.3 bundle (modal + tooltip) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- DsCalendar library -->
  <script src="DsCalendar.js"></script>
  <script>

    window.addEventListener("load", function () {

      initDsCalendar({
        target: 'ds-calendar',
        callback: 'onDayClick',
        view: 'month'
      });

    });

    // fired on every day click (month or year view)
    function onDayClick(info) {
      document.getElementById("output").innerHTML = JSON.stringify(info, null, 2);
    }

    function demoAddNote() {
      const today = new Date();
      const key = today.getFullYear() + '-'
        + String(today.getMonth() + 1).padStart(2, '0') + '-'
        + String(today.getDate()).padStart(2, '0');
      dsCalendar.addNote(key, 'Meeting', 'Full project sync-up with the whole team at 10:00.');
    }

    function demoAddSpan() {
      const y = new Date().getFullYear();
      const m = String(new Date().getMonth() + 1).padStart(2, '0');
      dsCalendar.addNoteSpan(`${y}-${m}-10`, `${y}-${m}-14`, 'Vacation', 'Away on holiday — back on the 15th.');
    }

    function showData() {
      document.getElementById("output").innerHTML = JSON.stringify(dsCalendar.getData(), null, 2);
    }

  </script>


<script>
/*
Damir Šijaković (c) 2026, BSD Licence
DsCalendar - responsive month/year calendar with notes & tooltips
version: 0.9.0
*/

function initDsCalendar(conf = null) {

  const _style = `
    .ds-calendar {
      font-family: sans-serif;
      width: 100%;
      box-sizing: border-box;
    }
    .ds-calendar *,
    .ds-calendar *::before,
    .ds-calendar *::after {
      box-sizing: border-box;
    }

    /* ---- toolbar ---- */
    .ds-cal-toolbar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 8px;
      margin-bottom: 10px;
      background: #f9f9f9;
      border: 1px solid #dee2e6;
      border-radius: 6px;
    }
    .ds-cal-toolbar .ds-cal-title {
      font-size: clamp(16px, 2.4vw, 22px);
      font-weight: 600;
      color: #052c65;
      text-transform: uppercase;
      flex: 1 1 auto;
      text-align: center;
    }
    .ds-cal-toolbar-group {
      display: flex;
      align-items: center;
      gap: 4px;
      flex: 0 0 auto;
    }

    /* ---- month grid view ---- */
    .ds-cal-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 4px;
    }
    .ds-cal-weekday {
      text-align: center;
      padding: 8px 2px;
      font-weight: 700;
      text-transform: uppercase;
      color: #0d6efd;
      background: #f9f9f9;
      border-radius: 4px;
      font-size: clamp(10px, 1.4vw, 14px);
    }
    .ds-cal-day {
      position: relative;
      border: 1px solid #ccc;
      border-radius: 4px;
      min-height: clamp(48px, 9vw, 96px);
      padding: 4px;
      display: flex;
      flex-direction: column;
      cursor: pointer;
      overflow: hidden;
      transition: background 0.15s ease;
    }
    .ds-cal-day.empty {
      background: #f9f9f9;
      cursor: default;
      border-style: dashed;
    }
    .ds-cal-day:not(.empty):hover {
      background: #e0e0e0;
    }
    .ds-cal-day.selected {
      background: #cfe2ff;
      border-color: #0d6efd;
    }
    .ds-cal-day.today .ds-cal-daynum {
      background: #0d6efd;
      color: #fff;
    }
    .ds-cal-daynum {
      font-size: clamp(12px, 1.8vw, 18px);
      font-weight: 600;
      color: #212529;
      line-height: 1.4;
      width: 1.9em;
      height: 1.9em;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }
    .ds-cal-day.has-note {
      background: #fff8e1;
    }
    .ds-cal-day.has-note:hover {
      background: #ffefb0;
    }
    .ds-cal-note {
      margin-top: 2px;
      font-size: clamp(9px, 1.2vw, 12px);
      color: #7a5c00;
      background: #ffe08a;
      border-radius: 3px;
      padding: 1px 4px;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .ds-cal-note .bi {
      font-size: 0.9em;
    }

    /* ---- year view (tables) ---- */
    .ds-cal-year {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 6px;
    }
    .ds-cal-month-table {
      flex: 1 1 240px;
      max-width: 340px;
      border-collapse: collapse;
    }
    .ds-cal-month-table th {
      text-align: center;
      padding: 6px 4px;
      background: #f9f9f9;
      color: #0d6efd;
      text-transform: uppercase;
      font-size: clamp(10px, 1.2vw, 13px);
      border: 1px solid #eee;
    }
    .ds-cal-month-table td {
      text-align: center;
      padding: 6px 2px;
      width: 14.28%;
      border: 1px solid #eee;
      font-size: clamp(10px, 1.3vw, 14px);
    }
    .ds-cal-month-table td.empty {
      background: #f9f9f9;
    }
    .ds-cal-month-table td.day {
      cursor: pointer;
    }
    .ds-cal-month-table td.day:hover {
      background: #e0e0e0;
    }
    .ds-cal-month-table td.day.has-note {
      background: #ffe08a;
      color: #7a5c00;
      font-weight: 700;
    }
    .ds-cal-month-table td.day.selected {
      background: #cfe2ff;
      color: #052c65;
    }
    .ds-cal-month-table caption {
      caption-side: top;
      font-weight: 700;
      color: #052c65;
      text-transform: uppercase;
      padding: 4px;
      cursor: pointer;
    }
    .ds-cal-month-table caption:hover {
      color: #0d6efd;
    }
  `;

  // ---- config ----------------------------------------------------------

  const _conf = {
    target: null,
    callback: null,
    view: 'month',
    year: new Date().getFullYear(),
    month: new Date().getMonth() + 1,
    storageKey: 'dsCalendarNotes'
  };

  if (conf !== null && typeof conf === 'object') {
    Object.assign(_conf, conf);
  }

  const _daysOfWeek = ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
  const _monthsOfYear = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];

  const _state = {
    view: _conf.view,
    year: _conf.year,
    month: _conf.month,
    selected: null
  };

  let _root = null;

  // ---- persistence (localStorage) -------------------------------------

  function _loadNotes() {
    const json = localStorage.getItem(_conf.storageKey);
    return json ? JSON.parse(json) : {};
  }

  function _saveNotes(notes) {
    localStorage.setItem(_conf.storageKey, JSON.stringify(notes));
  }

  // ---- date helpers ----------------------------------------------------

  function _pad(n) {
    return (n < 10 ? '0' : '') + n;
  }

  function _dateKey(year, month, day) {
    return year + '-' + _pad(month) + '-' + _pad(day);
  }

  function _daysInMonth(year, month) {
    return new Date(year, month, 0).getDate();
  }

  function _firstWeekdayIndex(year, month) {
    // index of the 1st day in a Monday-first week (0 = Monday .. 6 = Sunday)
    const jsDay = new Date(year, month - 1, 1).getDay(); // 0 = Sunday
    return (jsDay + 6) % 7;
  }

  function _escape(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  // ---- note lookups ----------------------------------------------------

  function _noteFor(key) {
    const notes = _loadNotes();
    return notes[key] || null;
  }

  function _writeNote(key, title, description, group) {
    const notes = _loadNotes();
    notes[key] = {
      title: title || '',
      description: description || '',
      group: group || null
    };
    _saveNotes(notes);
  }

  function _eachDateInSpan(startKey, endKey, fn) {
    let start = new Date(startKey + 'T00:00:00');
    let end = new Date(endKey + 'T00:00:00');
    if (end < start) { const t = start; start = end; end = t; }
    const cur = new Date(start);
    while (cur <= end) {
      fn(_dateKey(cur.getFullYear(), cur.getMonth() + 1, cur.getDate()));
      cur.setDate(cur.getDate() + 1);
    }
  }

  // ---- rendering: month grid ------------------------------------------

  function _renderMonthGrid(year, month) {
    const weekdays = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
    let html = '<div class="ds-cal-grid">';

    for (let i = 0; i < weekdays.length; i++) {
      html += `<div class="ds-cal-weekday">${weekdays[i]}</div>`;
    }

    const lead = _firstWeekdayIndex(year, month);
    const total = _daysInMonth(year, month);
    const cells = Math.ceil((lead + total) / 7) * 7;
    const todayKey = _dateKey(new Date().getFullYear(), new Date().getMonth() + 1, new Date().getDate());

    for (let cell = 0; cell < cells; cell++) {
      const day = cell - lead + 1;
      if (day < 1 || day > total) {
        html += '<div class="ds-cal-day empty"></div>';
        continue;
      }

      const key = _dateKey(year, month, day);
      const note = _noteFor(key);
      let cls = 'ds-cal-day';
      if (note) cls += ' has-note';
      if (key === todayKey) cls += ' today';
      if (key === _state.selected) cls += ' selected';

      const title = note ? _escape(note.description || note.title) : '';
      const tip = note ? `title="${title}" data-bs-toggle="tooltip" data-bs-placement="top"` : '';

      html += `<div class="${cls}" data-date="${key}" ${tip}>`;
      html += `<span class="ds-cal-daynum">${day}</span>`;
      if (note && note.title) {
        html += `<span class="ds-cal-note"><i class="bi bi-sticky-fill"></i> ${_escape(note.title)}</span>`;
      }
      html += '</div>';
    }

    html += '</div>';
    return html;
  }

  // ---- rendering: year (12 tables) ------------------------------------

  function _renderMonthTable(year, month) {
    const lead = _firstWeekdayIndex(year, month);
    const total = _daysInMonth(year, month);
    const cells = Math.ceil((lead + total) / 7) * 7;

    let body = '<tr>';
    for (let cell = 0; cell < cells; cell++) {
      const day = cell - lead + 1;
      if (day < 1 || day > total) {
        body += '<td class="empty"></td>';
      } else {
        const key = _dateKey(year, month, day);
        const note = _noteFor(key);
        let cls = 'day';
        if (note) cls += ' has-note';
        if (key === _state.selected) cls += ' selected';
        const tip = note
          ? `title="${_escape(note.description || note.title)}" data-bs-toggle="tooltip"`
          : '';
        body += `<td class="${cls}" data-date="${key}" ${tip}>${day}</td>`;
      }
      if ((cell + 1) % 7 === 0 && cell + 1 < cells) body += '</tr><tr>';
    }
    body += '</tr>';

    return `
      <table class="ds-cal-month-table">
        <caption data-month="${month}">${_monthsOfYear[month - 1]}</caption>
        <thead>
          <tr>
            <th>M</th><th>T</th><th>W</th><th>T</th><th>F</th><th>S</th><th>S</th>
          </tr>
        </thead>
        <tbody>${body}</tbody>
      </table>`;
  }

  function _renderYear(year) {
    let html = '<div class="ds-cal-year">';
    for (let m = 1; m <= 12; m++) {
      html += _renderMonthTable(year, m);
    }
    html += '</div>';
    return html;
  }

  // ---- toolbar ---------------------------------------------------------

  function _renderToolbar() {
    const title = _state.view === 'year'
      ? _state.year
      : _monthsOfYear[_state.month - 1] + ' ' + _state.year;

    return `
      <div class="ds-cal-toolbar">
        <div class="ds-cal-toolbar-group">
          <button type="button" class="btn btn-sm btn-outline-primary" data-nav="prev" title="Previous">
            <i class="bi bi-chevron-left"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-secondary" data-nav="today" title="Today">
            <i class="bi bi-calendar-check"></i>
          </button>
          <button type="button" class="btn btn-sm btn-outline-primary" data-nav="next" title="Next">
            <i class="bi bi-chevron-right"></i>
          </button>
        </div>
        <div class="ds-cal-title">${title}</div>
        <div class="ds-cal-toolbar-group">
          <div class="btn-group btn-group-sm" role="group">
            <button type="button" class="btn btn-outline-primary ${_state.view === 'month' ? 'active' : ''}" data-view="month">
              <i class="bi bi-calendar-week"></i> Month
            </button>
            <button type="button" class="btn btn-outline-primary ${_state.view === 'year' ? 'active' : ''}" data-view="year">
              <i class="bi bi-calendar3"></i> Year
            </button>
          </div>
          <button type="button" class="btn btn-sm btn-primary" data-action="add-note" title="Add note">
            <i class="bi bi-plus-lg"></i> Note
          </button>
        </div>
      </div>`;
  }

  // ---- note modal (Bootstrap form) ------------------------------------

  function _renderModal() {
    return `
      <div class="modal fade" id="dsCalNoteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title"><i class="bi bi-sticky"></i> Add / edit note</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form id="dsCalNoteForm">
                <div class="row g-2 mb-3">
                  <div class="col">
                    <label class="form-label">From</label>
                    <input type="date" class="form-control" name="start" required>
                  </div>
                  <div class="col">
                    <label class="form-label">To <small class="text-muted">(optional span)</small></label>
                    <input type="date" class="form-control" name="end">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label">Title</label>
                  <input type="text" class="form-control" name="title" placeholder="Short label shown on the day" maxlength="60">
                </div>
                <div class="mb-3">
                  <label class="form-label">Description</label>
                  <textarea class="form-control" name="description" rows="3" placeholder="Full text shown in the hover tooltip"></textarea>
                </div>
              </form>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-outline-danger me-auto" data-action="delete-note">
                <i class="bi bi-trash"></i> Delete
              </button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="button" class="btn btn-primary" data-action="save-note">
                <i class="bi bi-check-lg"></i> Save
              </button>
            </div>
          </div>
        </div>
      </div>`;
  }

  // ---- draw / redraw ---------------------------------------------------

  function _render() {
    let body = _state.view === 'year'
      ? _renderYear(_state.year)
      : _renderMonthGrid(_state.year, _state.month);

    _root.innerHTML = _renderToolbar() + body;
    _attachEvents();
    _initTooltips();
  }

  function _initTooltips() {
    if (!window.bootstrap || !window.bootstrap.Tooltip) return;
    const nodes = _root.querySelectorAll('[data-bs-toggle="tooltip"]');
    nodes.forEach((el) => {
      const existing = window.bootstrap.Tooltip.getInstance(el);
      if (existing) existing.dispose();
      new window.bootstrap.Tooltip(el);
    });
  }

  // ---- events ----------------------------------------------------------

  let _modal = null;

  function _openModal(dateKey) {
    const form = document.getElementById('dsCalNoteForm');
    const note = dateKey ? _noteFor(dateKey) : null;
    form.start.value = dateKey || '';
    form.end.value = '';
    form.title.value = note ? note.title : '';
    form.description.value = note ? note.description : '';

    if (window.bootstrap && window.bootstrap.Modal) {
      _modal = window.bootstrap.Modal.getOrCreateInstance(document.getElementById('dsCalNoteModal'));
      _modal.show();
    }
  }

  function _closeModal() {
    if (_modal) _modal.hide();
  }

  function _handleDayClick(dateKey) {
    _state.selected = dateKey;

    if (_conf.callback && typeof window[_conf.callback] === 'function') {
      window[_conf.callback]({
        date: dateKey,
        note: _noteFor(dateKey),
        view: _state.view
      });
    }

    _render();
  }

  function _attachEvents() {
    // navigation
    _root.querySelectorAll('[data-nav]').forEach((btn) => {
      btn.onclick = () => {
        const dir = btn.getAttribute('data-nav');
        if (dir === 'today') {
          _state.year = new Date().getFullYear();
          _state.month = new Date().getMonth() + 1;
        } else {
          const step = dir === 'next' ? 1 : -1;
          if (_state.view === 'year') {
            _state.year += step;
          } else {
            _state.month += step;
            if (_state.month > 12) { _state.month = 1; _state.year++; }
            if (_state.month < 1) { _state.month = 12; _state.year--; }
          }
        }
        _render();
      };
    });

    // view switch
    _root.querySelectorAll('[data-view]').forEach((btn) => {
      btn.onclick = () => {
        _state.view = btn.getAttribute('data-view');
        _render();
      };
    });

    // add-note button
    const addBtn = _root.querySelector('[data-action="add-note"]');
    if (addBtn) addBtn.onclick = () => _openModal(_state.selected || _dateKey(_state.year, _state.month, 1));

    // day cells (month grid)
    _root.querySelectorAll('.ds-cal-day[data-date]').forEach((cell) => {
      cell.onclick = () => _handleDayClick(cell.getAttribute('data-date'));
    });

    // day cells (year tables)
    _root.querySelectorAll('td.day[data-date]').forEach((cell) => {
      cell.onclick = () => _handleDayClick(cell.getAttribute('data-date'));
    });

    // year view: click month caption -> open that month
    _root.querySelectorAll('.ds-cal-month-table caption').forEach((cap) => {
      cap.onclick = () => {
        _state.month = parseInt(cap.getAttribute('data-month'), 10);
        _state.view = 'month';
        _render();
      };
    });
  }

  function _attachModalEvents() {
    document.querySelector('[data-action="save-note"]').onclick = () => {
      const form = document.getElementById('dsCalNoteForm');
      const start = form.start.value;
      const end = form.end.value;
      if (!start) { form.start.focus(); return; }

      const title = form.title.value;
      const description = form.description.value;

      if (end && end !== start) {
        const group = 'span_' + Date.now();
        _eachDateInSpan(start, end, (k) => _writeNote(k, title, description, group));
      } else {
        _writeNote(start, title, description);
      }

      _state.selected = start;
      _closeModal();
      _render();
    };

    document.querySelector('[data-action="delete-note"]').onclick = () => {
      const form = document.getElementById('dsCalNoteForm');
      const key = form.start.value;
      if (!key) return;
      const notes = _loadNotes();
      delete notes[key];
      _saveNotes(notes);
      _closeModal();
      _render();
    };
  }

  // ---- build -----------------------------------------------------------

  function _buildUi() {
    // inject css
    const style = document.createElement('style');
    style.innerHTML = _style;
    document.head.appendChild(style);

    // resolve / create target
    if (_conf.target) {
      _root = document.getElementById(_conf.target);
      if (!_root) throw new Error('DsCalendar: target element with id "' + _conf.target + '" not found!');
    } else {
      _root = document.createElement('div');
      document.body.appendChild(_root);
    }
    _root.classList.add('ds-calendar');

    // modal lives on body so it overlays correctly
    if (!document.getElementById('dsCalNoteModal')) {
      document.body.insertAdjacentHTML('beforeend', _renderModal());
    }

    _render();
    _attachModalEvents();
  }

  _buildUi();

  // ---- public api ------------------------------------------------------

  window.dsCalendar = {
    showMonth: function (year, month) {
      if (year) _state.year = year;
      if (month) _state.month = month;
      _state.view = 'month';
      _render();
    },
    showYear: function (year) {
      if (year) _state.year = year;
      _state.view = 'year';
      _render();
    },
    addNote: function (date, title, description) {
      _writeNote(date, title, description);
      _render();
    },
    addNoteSpan: function (startDate, endDate, title, description) {
      const group = 'span_' + Date.now();
      _eachDateInSpan(startDate, endDate, (k) => _writeNote(k, title, description, group));
      _render();
    },
    removeNote: function (date) {
      const notes = _loadNotes();
      delete notes[date];
      _saveNotes(notes);
      _render();
    },
    clearNotes: function () {
      _saveNotes({});
      _render();
    },
    next: function () {
      const btn = _root.querySelector('[data-nav="next"]');
      if (btn) btn.click();
    },
    prev: function () {
      const btn = _root.querySelector('[data-nav="prev"]');
      if (btn) btn.click();
    },
    getData: function () {
      return {
        view: _state.view,
        year: _state.year,
        month: _state.month,
        selected: _state.selected,
        notes: _loadNotes()
      };
    }
  };

  return window.dsCalendar;
}

</script>

@endsection