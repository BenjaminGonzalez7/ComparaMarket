
@push('styles')
<style>
    /* CONTENEDOR PRINCIPAL */

    .cm-admin-page {
        width: 100%;
        max-width: 1520px;
        margin: 0 auto;
        padding: 32px 30px 64px;
    }

    .cm-admin-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 24px;
        margin-bottom: 22px;
    }

    .cm-admin-eyebrow {
        display: block;
        margin-bottom: 9px;
        color: #9A4542;
        font-size: 11px;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .cm-admin-title {
        margin: 0 0 8px;
        color: #404831;
        font-size: clamp(27px, 2.6vw, 38px);
        font-weight: 900;
        letter-spacing: -1px;
        line-height: 1.15;
    }

    .cm-admin-description {
        margin: 0;
        color: #70745E;
        font-size: 14px;
        line-height: 1.6;
    }

    .cm-admin-top-actions {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* BOTONES */

    .cm-admin-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 42px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 11px;
        font: inherit;
        font-size: 13px;
        font-weight: 800;
        text-align: center;
        cursor: pointer;
        white-space: nowrap;
        transition: background .2s, transform .2s;
    }

    .cm-admin-btn:hover {
        transform: translateY(-1px);
    }

    .cm-admin-btn--primary {
        background: #404831;
        color: white;
    }

    .cm-admin-btn--primary:hover {
        background: #54573A;
        color: white;
    }

    .cm-admin-btn--light {
        background: #FFFDF8;
        border-color: #40483129;
        color: #404831;
    }

    .cm-admin-btn--light:hover {
        background: #F5E5C6;
    }

    .cm-admin-btn--danger {
        background: #FFF4EE;
        border-color: #E2B2A6;
        color: #9A4542;
    }

    .cm-admin-btn--danger:hover {
        background: #F8E2D8;
    }

    .cm-admin-btn--success {
        background: #EDF4E6;
        border-color: #BDCFAE;
        color: #38562F;
    }

    .cm-admin-btn--success:hover {
        background: #E0ECD6;
    }

    .cm-admin-btn--small {
        min-height: 36px;
        padding: 7px 11px;
        font-size: 12px;
    }

    /* ESTADISTICAS */

    .cm-admin-statline {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 14px;
    }

    .cm-admin-stat {
        padding: 8px 12px;
        border-radius: 50px;
        background: #F0EADC;
        color: #404831;
        font-size: 12px;
        font-weight: 700;
    }

    .cm-admin-stat strong {
        font-weight: 900;
    }

    /* PANEL Y HERRAMIENTAS */

    .cm-admin-panel {
        background: #FFFDF9;
        border: 1px solid #4048311E;
        border-radius: 20px;
        box-shadow: 0 12px 36px #4048310A;
        overflow: hidden;
    }

    .cm-admin-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 20px 22px;
        border-bottom: 1px solid #40483118;
    }

    .cm-admin-toolbar-title {
        margin: 0 0 5px;
        color: #404831;
        font-size: 18px;
        font-weight: 850;
    }

    .cm-admin-toolbar-note {
        margin: 0;
        color: #70745E;
        font-size: 12px;
    }

    .cm-admin-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .cm-admin-input,
    .cm-admin-select {
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #40483130;
        border-radius: 10px;
        color: #404831;
        background: white;
        font: inherit;
        font-size: 13px;
    }

    .cm-admin-input {
        min-width: 230px;
        width: min(100%, 300px);
    }

    .cm-admin-input:focus,
    .cm-admin-select:focus {
        outline: 2px solid #CA7771;
        outline-offset: 2px;
    }

    /* TABLAS */

    .cm-admin-table-scroll {
        overflow-x: auto;
    }

    .cm-admin-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .cm-admin-table thead {
        background: #404831;
        color: white;
    }

    .cm-admin-table th {
        padding: 15px 19px;
        font-size: 11px;
        font-weight: 850;
        white-space: nowrap;
    }

    .cm-admin-table td {
        padding: 16px 19px;
        border-bottom: 1px solid #40483114;
        color: #404831;
        font-size: 13px;
        vertical-align: middle;
    }

    .cm-admin-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .cm-admin-table tbody tr:hover {
        background: #F8F6F0;
    }

    .cm-admin-entity {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 170px;
    }

    .cm-admin-entity-icon {
        display: grid;
        place-items: center;
        flex-shrink: 0;
        width: 37px;
        height: 37px;
        border-radius: 11px;
        background: #EAF0E5;
        color: #404831;
        font-size: 18px;
    }

    .cm-admin-entity-name {
        display: block;
        color: #404831;
        font-size: 13px;
        font-weight: 850;
    }

    .cm-admin-entity-detail {
        display: block;
        margin-top: 4px;
        color: #777A67;
        font-size: 11px;
        line-height: 1.45;
    }

    .cm-admin-muted {
        color: #737763;
    }

    .cm-admin-code {
        display: inline-block;
        padding: 5px 7px;
        border-radius: 6px;
        background: #F1EEE6;
        color: #555B42;
        font-family: Consolas, monospace;
        font-size: 11px;
    }

    /* ESTADOS Y ACCIONES */

    .cm-admin-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .cm-admin-status--on {
        background: #E8F3E4;
        color: #326B38;
    }

    .cm-admin-status--off {
        background: #F7E8E3;
        color: #9A4542;
    }

    .cm-admin-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 7px;
    }

    .cm-admin-actions form {
        margin: 0;
    }

    .cm-admin-table .cm-admin-action-col {
        text-align: right;
    }

    .cm-admin-empty {
        padding: 26px;
        text-align: center;
        color: #737763;
        font-size: 14px;
    }

    .cm-admin-foot {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 15px;
        padding: 13px 22px;
        border-top: 1px solid #40483118;
        color: #787B68;
        font-size: 12px;
    }

    .cm-admin-alert {
        margin-bottom: 16px;
        padding: 13px 16px;
        border-radius: 11px;
        font-size: 13px;
    }

    .cm-admin-alert--success {
        background: #E8F3E4;
        color: #2F6131;
    }

    .cm-admin-alert--error {
        background: #FBEBE7;
        color: #9A4542;
    }

    [data-cm-admin-row][hidden],
    [data-cm-admin-empty][hidden] {
        display: none !important;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {
        .cm-admin-page {
            padding: 23px 19px 48px;
        }

        .cm-admin-table {
            min-width: 850px;
        }

        .cm-admin-table th,
        .cm-admin-table td {
            padding: 13px 14px;
        }
    }

    @media (max-width: 600px) {
        .cm-admin-page {
            padding: 20px 14px 40px;
        }

        .cm-admin-top-actions {
            width: 100%;
        }

        .cm-admin-top-actions .cm-admin-btn {
            flex: 1;
        }

        .cm-admin-toolbar {
            padding: 17px;
        }

        .cm-admin-filters,
        .cm-admin-input,
        .cm-admin-select {
            width: 100%;
        }

        .cm-admin-input {
            min-width: 0;
        }

        .cm-admin-table {
            min-width: 740px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-cm-admin-panel]').forEach(function (panel) {
            const search = panel.querySelector('[data-cm-admin-search]');
            const status = panel.querySelector('[data-cm-admin-status]');
            const rows = Array.from(panel.querySelectorAll('[data-cm-admin-row]'));
            const empty = panel.querySelector('[data-cm-admin-empty]');
            const counter = panel.querySelector('[data-cm-admin-visible]');

            const normalize = text =>
                String(text || '')
                    .normalize('NFD')
                    .replace(/[\u0300-\u036f]/g, '')
                    .toLowerCase();

            function filter() {
                const term = normalize(search ? search.value.trim() : '');
                const selected = status ? status.value : 'todos';
                let visible = 0;

                rows.forEach(function (row) {
                    const content = normalize(
                        row.getAttribute('data-admin-search') || row.textContent
                    );

                    const matches =
                        (!term || content.includes(term)) &&
                        (selected === 'todos' || row.dataset.status === selected);

                    row.hidden = !matches;

                    if (matches) {
                        visible++;
                    }
                });

                if (empty) {
                    empty.hidden = visible !== 0;
                }

                if (counter) {
                    counter.textContent = visible;
                }
            }

            if (search) search.addEventListener('input', filter);
            if (status) status.addEventListener('change', filter);

            filter();
        });
    });
</script>
@endpush
