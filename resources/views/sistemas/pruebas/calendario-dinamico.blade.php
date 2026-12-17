@extends('layouts.app')
@push('scripts')
{{-- <script src="{{ asset('js/Usuarios.js') }}"></script> --}}
<script src="{{ asset('js/sistemas/PruebasSistemas.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
  {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
  <!-- Bootstrap Icons (symbol icons) -->
  {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"> --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.DS_CALENDAR_CONFIG = {
        index: "{{ route('sistemas.calendarioindex') }}",
        store: "{{ route('sistemas.addnota') }}",
        destroy: "{{ route('sistemas.deletenota', ['fecha' => '__FECHA__']) }}",
        clear: "{{ route('sistemas.destroynota') }}"
    };
</script>

<script src="{{ asset('js/sistemas/PruebasSistemas.js') }}"></script>

<script>
    window.addEventListener('load', function () {

        initDsCalendar({
            target: 'ds-calendar',
            callback: 'onDayClick',
            view: 'month'
        });

        dsCalendar.loadNotes();

    });

    function onDayClick(info) {
        console.log(info);
    }
</script>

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

  <div class="d-flex flex-row">
    <div class="flex-row-fluid">
      <div class="row">
        <div class="col-xl-12">
          <div class="card card-custom">
            <div class="card-header">
              <div class="card-title">
                <span class="card-icon">
                  <i class="flaticon2-file text-primary"></i>
                </span>
                <h3 class="card-label">Calendario</h3>
              </div>
            </div>

            <div class="card-body">
              <div class="demo-wrap">
                  <div class="btn-toolbar gap-2 mb-3">
                  </div>

                  <!-- calendar renders here -->
                  <div id="ds-calendar"></div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Bootstrap 5.3 bundle (modal + tooltip) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- DsCalendar library -->
  <script src="DsCalendar.js"></script>
  <script>

function initDsCalendar(conf = null) {

    const _conf = {
        target: null,
        callback: null,
        view: 'month',
        year: new Date().getFullYear(),
        month: new Date().getMonth() + 1,
        urls: window.DS_CALENDAR_CONFIG || {}
    };

    if (conf && typeof conf === 'object') {
        Object.assign(_conf, conf);
    }

    const _daysOfWeek = [
        'Domingo', 'Lunes', 'Martes', 'Miércoles',
        'Jueves', 'Viernes', 'Sábado'
    ];

    const _monthsOfYear = [
        'Enero', 'Febrero', 'Marzo', 'Abril',
        'Mayo', 'Junio', 'Julio', 'Agosto',
        'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    const _state = {
        view: _conf.view,
        year: _conf.year,
        month: _conf.month,
        selected: null
    };

    // Notas recibidas desde Laravel
    let _notes = {};

    let _root = null;
    let _modal = null;

    // ---------------------------------------------------------
    // CSS
    // ---------------------------------------------------------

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

    // ---------------------------------------------------------
    // UTILIDADES
    // ---------------------------------------------------------

    function _pad(n) {
        return String(n).padStart(2, '0');
    }

    function _dateKey(year, month, day) {
        return year + '-' + _pad(month) + '-' + _pad(day);
    }

    function _daysInMonth(year, month) {
        return new Date(year, month, 0).getDate();
    }

    function _firstWeekdayIndex(year, month) {
        const jsDay = new Date(year, month - 1, 1).getDay();
        return (jsDay + 6) % 7;
    }

    function _escape(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function _noteFor(key) {
        return _notes[key] || null;
    }

    function _eachDateInSpan(startKey, endKey, callback) {

        let start = new Date(startKey + 'T00:00:00');
        let end = new Date((endKey || startKey) + 'T00:00:00');

        if (end < start) {
            const temp = start;
            start = end;
            end = temp;
        }

        const current = new Date(start);

        while (current <= end) {

            callback(
                _dateKey(
                    current.getFullYear(),
                    current.getMonth() + 1,
                    current.getDate()
                )
            );

            current.setDate(current.getDate() + 1);
        }
    }

    function _csrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.content || '';
    }

    async function _request(url, method = 'GET', data = null) {

        const headers = {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': _csrfToken()
        };

        const options = {
            method: method,
            headers: headers
        };

        if (data !== null) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }

        const response = await fetch(url, options);

        let result = {};

        try {
            result = await response.json();
        } catch (e) {
            result = {};
        }

        if (!response.ok) {

            if (response.status === 422 && result.errors) {
                const messages = Object.values(result.errors).flat();
                throw new Error(messages.join('\n'));
            }

            throw new Error(
                result.message || 'Ocurrió un error en el servidor.'
            );
        }

        return result;
    }

    // ---------------------------------------------------------
    // CARGAR NOTAS DESDE LARAVEL
    // ---------------------------------------------------------

    async function _loadNotes() {

        const result = await _request(_conf.urls.index);

        _notes = result || {};

        _render();
    }

    // ---------------------------------------------------------
    // RENDERIZAR CALENDARIO MENSUAL
    // ---------------------------------------------------------

    function _renderMonthGrid(year, month) {

        const weekdays = [
            'Lunes', 'Martes', 'Miércoles',
            'Jueves', 'Viernes', 'Sábado', 'Domingo'
        ];

        let html = '<div class="ds-cal-grid">';

        weekdays.forEach(day => {
            html += `<div class="ds-cal-weekday">${day}</div>`;
        });

        const lead = _firstWeekdayIndex(year, month);
        const total = _daysInMonth(year, month);
        const cells = Math.ceil((lead + total) / 7) * 7;

        const now = new Date();

        const todayKey = _dateKey(
            now.getFullYear(),
            now.getMonth() + 1,
            now.getDate()
        );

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

            const title = note
                ? _escape(note.description || note.title)
                : '';

            const tip = note
                ? `title="${title}" data-bs-toggle="tooltip"`
                : '';

            html += `<div class="${cls}" data-date="${key}" ${tip}>`;

            html += `<span class="ds-cal-daynum">${day}</span>`;

            if (note && note.title) {

                html += `
                    <span class="ds-cal-note">
                        <i class="bi bi-sticky-fill"></i>
                        ${_escape(note.title)}
                    </span>
                `;
            }

            html += '</div>';
        }

        html += '</div>';

        return html;
    }

    // ---------------------------------------------------------
    // VISTA ANUAL
    // ---------------------------------------------------------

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
                    ? `title="${_escape(note.description || note.title)}"`
                    : '';

                body += `
                    <td class="${cls}"
                        data-date="${key}"
                        ${tip}>
                        ${day}
                    </td>
                `;
            }

            if ((cell + 1) % 7 === 0 && cell + 1 < cells) {
                body += '</tr><tr>';
            }
        }

        body += '</tr>';

        return `
            <table class="ds-cal-month-table">

                <caption data-month="${month}">
                    ${_monthsOfYear[month - 1]}
                </caption>

                <thead>
                    <tr>
                        <th>L</th><th>M</th><th>M</th>
                        <th>J</th><th>V</th><th>S</th><th>D</th>
                    </tr>
                </thead>

                <tbody>${body}</tbody>

            </table>
        `;
    }

    function _renderYear(year) {

        let html = '<div class="ds-cal-year">';

        for (let month = 1; month <= 12; month++) {
            html += _renderMonthTable(year, month);
        }

        html += '</div>';

        return html;
    }

    // ---------------------------------------------------------
    // BARRA DE HERRAMIENTAS
    // ---------------------------------------------------------

    function _renderToolbar() {

        const title = _state.view === 'year'
            ? _state.year
            : _monthsOfYear[_state.month - 1] + ' ' + _state.year;

        return `
            <div class="ds-cal-toolbar">

                <div class="ds-cal-toolbar-group">

                    <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        data-nav="prev">
                        Anterior
                    </button>


                    <button type="button"
                        class="btn btn-sm btn-outline-primary"
                        data-nav="next">
                        Siguiente
                    </button>

                </div>

                <div class="ds-cal-title">${title}</div>

                <div class="ds-cal-toolbar-group">

                    <div class="btn-group btn-group-sm">

                        <button type="button"
                            class="btn btn-outline-primary ${_state.view === 'month' ? 'active' : ''}"
                            data-view="month">
                            <i class="bi bi-calendar-week"></i> Mes
                        </button>

                        <button type="button"
                            class="btn btn-outline-primary ${_state.view === 'year' ? 'active' : ''}"
                            data-view="year">
                            <i class="bi bi-calendar3"></i> Año
                        </button>

                    </div>

                    <button type="button"
                        class="btn btn-sm btn-primary"
                        data-action="add-note">

                        <i class="bi bi-plus-lg"></i> Nota

                    </button>

                </div>

            </div>
        `;
    }

    // ---------------------------------------------------------
    // MODAL
    // ---------------------------------------------------------

    function _renderModal() {

        return `
            <div class="modal fade"
                id="dsCalNoteModal"
                tabindex="-1"
                aria-hidden="true">

                <div class="modal-dialog">

                    <div class="modal-content">

                        <div class="modal-header">

                            <h5 class="modal-title">
                                <i class="bi bi-sticky"></i>
                                Agregar / editar nota
                            </h5>

                            <button type="button"
                                class="btn-close"
                                data-bs-dismiss="modal">
                            </button>

                        </div>

                        <div class="modal-body">

                            <form id="dsCalNoteForm">

                                <div class="row g-2 mb-3">

                                    <div class="col">

                                        <label class="form-label">
                                            Desde
                                        </label>

                                        <input type="date"
                                            class="form-control"
                                            name="start"
                                            required>

                                    </div>

                                    <div class="col">

                                        <label class="form-label">
                                            Hasta
                                            <small class="text-muted">
                                                (opcional)
                                            </small>
                                        </label>

                                        <input type="date"
                                            class="form-control"
                                            name="end">

                                    </div>

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Título
                                    </label>

                                    <input type="text"
                                        class="form-control"
                                        name="title"
                                        placeholder="Nombre de la actividad"
                                        maxlength="60">

                                </div>

                                <div class="mb-3">

                                    <label class="form-label">
                                        Descripción
                                    </label>

                                    <textarea
                                        class="form-control"
                                        name="description"
                                        rows="3"
                                        placeholder="Descripción de la actividad">
                                    </textarea>

                                </div>

                            </form>

                        </div>

                        <div class="modal-footer">

                            <button type="button"
                                class="btn btn-outline-danger me-auto"
                                data-action="delete-note">

                                <i class="bi bi-trash"></i>
                                Eliminar

                            </button>

                            <button type="button"
                                class="btn btn-secondary"
                                data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button type="button"
                                class="btn btn-primary"
                                data-action="save-note">

                                <i class="bi bi-check-lg"></i>
                                Guardar

                            </button>

                        </div>

                    </div>

                </div>

            </div>
        `;
    }

    // ---------------------------------------------------------
    // MOSTRAR MODAL
    // ---------------------------------------------------------

    function _openModal(dateKey) {

        const form = document.getElementById('dsCalNoteForm');

        const note = dateKey ? _noteFor(dateKey) : null;

        form.elements.start.value = dateKey || '';
        form.elements.end.value = '';
        form.elements.title.value = note ? note.title : '';
        form.elements.description.value = note ? note.description : '';

        const deleteButton = document.querySelector(
            '[data-action="delete-note"]'
        );

        // Mostrar eliminar solamente si hay una nota
        deleteButton.style.display = note ? 'inline-block' : 'none';

        if (window.bootstrap && window.bootstrap.Modal) {

            _modal = window.bootstrap.Modal.getOrCreateInstance(
                document.getElementById('dsCalNoteModal')
            );

            _modal.show();
        }
    }

    function _closeModal() {

        if (_modal) {
            _modal.hide();
        }
    }

    // ---------------------------------------------------------
    // SELECCIONAR DÍA
    // ---------------------------------------------------------

    function _handleDayClick(dateKey) {

        _state.selected = dateKey;

        if (
            _conf.callback &&
            typeof window[_conf.callback] === 'function'
        ) {

            window[_conf.callback]({
                date: dateKey,
                note: _noteFor(dateKey),
                view: _state.view
            });
        }

        _render();
    }

    // ---------------------------------------------------------
    // GUARDAR NOTA EN LARAVEL
    // ---------------------------------------------------------

    async function _saveNote() {

        const form = document.getElementById('dsCalNoteForm');

        const start = form.elements.start.value;
        const end = form.elements.end.value;
        const title = form.elements.title.value.trim();
        const description = form.elements.description.value.trim();

        if (!start) {
            form.elements.start.focus();
            return;
        }

        if (end && end < start) {
            alert('La fecha final no puede ser anterior a la inicial.');
            return;
        }

        const button = document.querySelector(
            '[data-action="save-note"]'
        );

        button.disabled = true;

        try {

            const result = await _request(
                _conf.urls.store,
                'POST',
                {
                    start: start,
                    end: end || null,
                    title: title,
                    description: description
                }
            );

            const finalDate = end || start;

            const group = start !== finalDate
                ? 'span_' + Date.now()
                : null;

            // Actualizar calendario en memoria
            _eachDateInSpan(start, finalDate, function (key) {

                _notes[key] = {
                    title: title,
                    description: description,
                    group: group
                };

            });

            _state.selected = start;

            _closeModal();
            _render();

            {{-- alert(result.message || 'Nota guardada correctamente.'); --}}
            Swal.fire({
              title: "Finalizado!",
              text: "Tu nota se guardo correctamente!",
              icon: "success"
            });

        } catch (error) {

            console.error(error);
            alert(error.message);

        } finally {

            button.disabled = false;

        }
    }

    // ---------------------------------------------------------
    // ELIMINAR NOTA
    // ---------------------------------------------------------


async function _deleteNote() {

    const form = document.getElementById('dsCalNoteForm');
    const key = form.elements.start.value;

    if (!key) return;

    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "btn btn-success",
            cancelButton: "btn btn-danger"
        },
        buttonsStyling: false
    });

    // Confirmar eliminación
    const confirmation = await swalWithBootstrapButtons.fire({
        title: "¿Estás seguro?",
        text: "Esta nota se eliminará permanentemente.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "No, cancelar",
        reverseButtons: true
    });

    // Si cancela, no hacemos nada
    if (!confirmation.isConfirmed) {
        return;
    }

    const url = _conf.urls.destroy.replace(
        '__FECHA__',
        encodeURIComponent(key)
    );

    try {

        // Eliminar en Laravel
        const result = await _request(url, 'DELETE');

        // Actualizar calendario
        delete _notes[key];

        _closeModal();
        _render();

        // Confirmación de éxito
        await swalWithBootstrapButtons.fire({
            title: "¡Eliminada!",
            text: result.message || "La nota se eliminó correctamente.",
            icon: "success",
            confirmButtonText: "Aceptar"
        });

    } catch (error) {

        console.error(error);

        // Mostrar error
        swalWithBootstrapButtons.fire({
            title: "Error",
            text: error.message || "No fue posible eliminar la nota.",
            icon: "error",
            confirmButtonText: "Aceptar"
        });

    }
}


    // ---------------------------------------------------------
    // EVENTOS DEL MODAL
    // ---------------------------------------------------------

    function _attachModalEvents() {

        document.querySelector(
            '[data-action="save-note"]'
        ).onclick = _saveNote;

        document.querySelector(
            '[data-action="delete-note"]'
        ).onclick = _deleteNote;
    }

    // ---------------------------------------------------------
    // TOOLTIP
    // ---------------------------------------------------------

    function _initTooltips() {

        if (!window.bootstrap || !window.bootstrap.Tooltip) return;

        const nodes = _root.querySelectorAll(
            '[data-bs-toggle="tooltip"]'
        );

        nodes.forEach(el => {

            const existing = window.bootstrap.Tooltip.getInstance(el);

            if (existing) {
                existing.dispose();
            }

            new window.bootstrap.Tooltip(el);
        });
    }

    // ---------------------------------------------------------
    // EVENTOS DEL CALENDARIO
    // ---------------------------------------------------------

    function _attachEvents() {

        // Navegación
        _root.querySelectorAll('[data-nav]').forEach(btn => {

            btn.onclick = () => {

                const dir = btn.getAttribute('data-nav');

                if (dir === 'today') {

                    const today = new Date();

                    _state.year = today.getFullYear();
                    _state.month = today.getMonth() + 1;

                } else {

                    const step = dir === 'next' ? 1 : -1;

                    if (_state.view === 'year') {

                        _state.year += step;

                    } else {

                        _state.month += step;

                        if (_state.month > 12) {
                            _state.month = 1;
                            _state.year++;
                        }

                        if (_state.month < 1) {
                            _state.month = 12;
                            _state.year--;
                        }
                    }
                }

                _render();
            };
        });

        // Cambiar vista
        _root.querySelectorAll('[data-view]').forEach(btn => {

            btn.onclick = () => {

                _state.view = btn.getAttribute('data-view');

                _render();
            };
        });

        // Agregar nota
        const addBtn = _root.querySelector(
            '[data-action="add-note"]'
        );

        if (addBtn) {

            addBtn.onclick = () => {

                _openModal(
                    _state.selected ||
                    _dateKey(_state.year, _state.month, 1)
                );
            };
        }

        // Seleccionar días
        _root.querySelectorAll('.ds-cal-day[data-date]').forEach(cell => {

            cell.onclick = () => {
                _handleDayClick(cell.getAttribute('data-date'));
            };
        });

        _root.querySelectorAll('td.day[data-date]').forEach(cell => {

            cell.onclick = () => {
                _handleDayClick(cell.getAttribute('data-date'));
            };
        });

        // Seleccionar mes en vista anual
        _root.querySelectorAll(
            '.ds-cal-month-table caption'
        ).forEach(cap => {

            cap.onclick = () => {

                _state.month = parseInt(
                    cap.getAttribute('data-month'),
                    10
                );

                _state.view = 'month';

                _render();
            };
        });
    }

    // ---------------------------------------------------------
    // RENDERIZAR
    // ---------------------------------------------------------

    function _render() {

        const body = _state.view === 'year'
            ? _renderYear(_state.year)
            : _renderMonthGrid(_state.year, _state.month);

        _root.innerHTML = _renderToolbar() + body;

        _attachEvents();
        _initTooltips();
    }

    // ---------------------------------------------------------
    // CONSTRUIR INTERFAZ
    // ---------------------------------------------------------

    function _buildUi() {

        // CSS
        if (!document.getElementById('dsCalendarStyles')) {

            const style = document.createElement('style');

            style.id = 'dsCalendarStyles';
            style.textContent = _style;

            document.head.appendChild(style);
        }

        // Contenedor
        if (_conf.target) {

            _root = document.getElementById(_conf.target);

            if (!_root) {
                throw new Error(
                    'DsCalendar: No se encontró el contenedor.'
                );
            }

        } else {

            _root = document.createElement('div');

            document.body.appendChild(_root);
        }

        _root.classList.add('ds-calendar');

        // Modal
        if (!document.getElementById('dsCalNoteModal')) {

            document.body.insertAdjacentHTML(
                'beforeend',
                _renderModal()
            );
        }

        _render();
        _attachModalEvents();
    }

    // ---------------------------------------------------------
    // INICIALIZAR
    // ---------------------------------------------------------

    _buildUi();

    // ---------------------------------------------------------
    // API PÚBLICA
    // ---------------------------------------------------------

    window.dsCalendar = {

        // Consultar notas de MySQL
        loadNotes: async function () {
            await _loadNotes();
        },

        // Mostrar mes
        showMonth: function (year, month) {

            if (year) _state.year = year;
            if (month) _state.month = month;

            _state.view = 'month';

            _render();
        },

        // Mostrar año
        showYear: function (year) {

            if (year) _state.year = year;

            _state.view = 'year';

            _render();
        },

        // Agregar nota desde JavaScript
        addNote: async function (date, title, description) {

            const result = await _request(
                _conf.urls.store,
                'POST',
                {
                    start: date,
                    title: title,
                    description: description
                }
            );

            _notes[date] = {
                title: title,
                description: description,
                group: null
            };

            _render();

            return result;
        },

        // Agregar nota por rango
        addNoteSpan: async function (
            startDate,
            endDate,
            title,
            description
        ) {

            const result = await _request(
                _conf.urls.store,
                'POST',
                {
                    start: startDate,
                    end: endDate,
                    title: title,
                    description: description
                }
            );

            const group = 'span_' + Date.now();

            _eachDateInSpan(startDate, endDate, key => {

                _notes[key] = {
                    title: title,
                    description: description,
                    group: group
                };

            });

            _render();

            return result;
        },

        // Eliminar una nota
        removeNote: async function (date) {

            const url = _conf.urls.destroy.replace(
                '__FECHA__',
                encodeURIComponent(date)
            );

            const result = await _request(url, 'DELETE');

            delete _notes[date];

            _render();

            return result;
        },

        // Eliminar todas las notas
        clearNotes: async function () {

            if (!confirm('¿Deseas eliminar todas las notas?')) return;

            try {

                const result = await _request(
                    _conf.urls.clear,
                    'DELETE'
                );

                _notes = {};

                _render();

                alert(result.message || 'Calendario limpiado.');

                return result;

            } catch (error) {

                console.error(error);
                alert(error.message);

            }
        },

        // Navegar
        next: function () {

            const btn = _root.querySelector(
                '[data-nav="next"]'
            );

            if (btn) btn.click();
        },

        prev: function () {

            const btn = _root.querySelector(
                '[data-nav="prev"]'
            );

            if (btn) btn.click();
        },

        // Consultar datos actuales
        getData: function () {

            return {
                view: _state.view,
                year: _state.year,
                month: _state.month,
                selected: _state.selected,
                notes: _notes
            };
        }

    };

    return window.dsCalendar;
}

  </script>

@endsection