document.addEventListener('DOMContentLoaded', function () {
    var table = document.getElementById('eventos-table');
    var tipoFilter = document.getElementById('filtro-tipo-evento');
    var turnoFilter = document.getElementById('filtro-turno-evento');
    var clearFiltersButton = document.getElementById('eventos-limpiar-filtros');
    var exportButton = document.getElementById('eventos-exportar-excel');
    var searchInput = document.getElementById('buscador-eventos');

    //Chequeo que se hayan cargado tabla y libreria de XLSX
    if (!table) {
        return;
    }

    if (typeof XLSX === 'undefined') {
        if (exportButton) {
            exportButton.disabled = true;
            exportButton.title = 'No fue posible cargar la librería de exportación.';
        }
    }

    //Seteo variables ordenamiento, filtros y busquedas por default
    var tbody = table.tBodies[0];
    var sortState = {
        columnId: null,
        direction: 'asc'
    };
    var filterState = {
        tipo: 'all',
        turno: 'all'
    };
    var searchState = {
        query: ''
    };

    //Traigo informacion de filas
    var rowData = collectRowData();
    var sortDefinitions = [
        {
            headerId: 'eventos-column-fecha',
            getValue: function (item) {
                return item.fechaValue;
            }
        },
        {
            headerId: 'eventos-column-hora',
            getValue: function (item) {
                return item.horaValue;
            }
        },
        {
            headerId: 'eventos-column-tipo',
            getValue: function (item) {
                return item.tipoSortValue;
            }
        },
        {
            headerId: 'eventos-column-turno',
            getValue: function (item) {
                return item.turnoSortValue;
            }
        },
        {
            headerId: 'eventos-column-usuario',
            getValue: function (item) {
                return item.usuarioSortValue;
            }
        }
    ];

    //Seteo ordenamiento, filtros y busquedas por default
    inicializarFiltros();
    inicializarOrdenamiento();

    //vinculo formas de ordenar tabla
    vincularEventosFiltros();
    vincularBusqueda();
    vincularExportacion();

    if (rowData.length) {
        actualizarTabla();
    }

    function collectRowData() {
        var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr.eventos-table__row'));

        return rows.map(function (row) {
            return {
                row: row,
                fechaValue: parseDateValue(getCellText(row, 0)),
                horaValue: parseTimeValue(getCellText(row, 1)),
                tipoSortValue: normalizeString(getCellText(row, 2)),
                tipoFilterValue: normalizeString(getCellText(row, 2)),
                tipoFiltroLabel: getCellText(row, 2).replace(/\s+/g, ' ').trim(),
                turnoSortValue: normalizeTurnSortValue(getCellText(row, 3)),
                turnoFilterValue: normalizeTurnFilterValue(getCellText(row, 3)),
                turnoFiltroLabel: getCellText(row, 3).replace(/\s+/g, ' ').trim(),
                usuarioSortValue: normalizeString(getCellText(row, 4)),
                searchText: normalizeString([
                    getCellText(row, 0),
                    getCellText(row, 1),
                    getCellText(row, 2),
                    getCellText(row, 3),
                    getCellText(row, 4),
                    getCellText(row, 5)
                ].join(' '))
            };
        });
    }

    function getCellText(row, index) {
        return row.cells[index] ? row.cells[index].textContent : '';
    }

    function inicializarFiltros() {
        llenarSelectConOpciones(tipoFilter, getUniqueOptions(rowData, 'tipoFilterValue', 'tipoFiltroLabel'));
        llenarSelectConOpciones(turnoFilter, getUniqueOptions(rowData, 'turnoFilterValue', 'turnoFiltroLabel'));
    }

    function getUniqueOptions(items, valueKey, labelKey) {
        var options = [];
        var seen = {};

        items.forEach(function (item) {
            var value = item[valueKey];
            var label = item[labelKey] || '';

            if (value === '' || seen[value]) {
                return;
            }

            seen[value] = true;
            options.push({
                value: value,
                label: label
            });
        });

        return options;
    }

    function llenarSelectConOpciones(select, options) {
        if (!select) {
            return;
        }

        select.innerHTML = '';
        select.appendChild(createOption('all', 'Todos'));

        options.forEach(function (optionData) {
            select.appendChild(createOption(optionData.value, optionData.label));
        });

        select.value = 'all';
    }

    function createOption(value, label) {
        var option = document.createElement('option');
        option.value = value;
        option.textContent = label;

        return option;
    }

    function vincularEventosFiltros() {
        if (tipoFilter) {
            tipoFilter.addEventListener('change', function () {
                filterState.tipo = tipoFilter.value;
                actualizarTabla();
            });
        }

        if (turnoFilter) {
            turnoFilter.addEventListener('change', function () {
                filterState.turno = turnoFilter.value;
                actualizarTabla();
            });
        }

        if (clearFiltersButton) {
            clearFiltersButton.addEventListener('click', function () {
                resetFilters();
            });
        }
    }

    function vincularBusqueda() {
        if (!searchInput) {
            return;
        }

        searchInput.addEventListener('input', function () {
            searchState.query = normalizeString(searchInput.value);
            actualizarTabla();
        });
    }

    function vincularExportacion() {
        if (!exportButton) {
            return;
        }

        exportButton.addEventListener('click', function () {
            exportarVisibleAExcel();
        });
    }

    function resetFilters() {
        if (tipoFilter) {
            tipoFilter.value = 'all';
        }

        if (turnoFilter) {
            turnoFilter.value = 'all';
        }

        filterState.tipo = 'all';
        filterState.turno = 'all';
        searchState.query = '';

        if (searchInput) {
            searchInput.value = '';
        }

        actualizarTabla();
    }

    function inicializarOrdenamiento() {
        sortDefinitions.forEach(function (definition) {
            var header = document.getElementById(definition.headerId);

            if (!header) {
                return;
            }

            header.classList.add('eventos-table__header--sortable');
            header.setAttribute('role', 'button');
            header.setAttribute('tabindex', '0');
            header.setAttribute('aria-sort', 'none');
            header.style.cursor = 'pointer';

            if (!header.querySelector('.eventos-sort-indicator')) {
                var indicator = document.createElement('span');
                indicator.className = 'eventos-sort-indicator ms-1 text-muted';
                indicator.textContent = '';
                header.appendChild(indicator);
            }

            header.addEventListener('click', function () {
                var nextDirection = 'asc';

                if (sortState.columnId === definition.headerId && sortState.direction === 'asc') {
                    nextDirection = 'desc';
                }

                sortState.columnId = definition.headerId;
                sortState.direction = nextDirection;

                actualizarTabla();
            });

            header.addEventListener('keydown', function (event) {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();

                    var nextDirection = 'asc';

                    if (sortState.columnId === definition.headerId && sortState.direction === 'asc') {
                        nextDirection = 'desc';
                    }

                    sortState.columnId = definition.headerId;
                    sortState.direction = nextDirection;

                    actualizarTabla();
                }
            });
        });
    }

    function actualizarTabla() {
        var rowsToRender = rowData.slice();

        if (sortState.columnId) {
            rowsToRender.sort(function (left, right) {
                var sortDefinition = getSortDefinition(sortState.columnId);
                var leftValue = sortDefinition ? sortDefinition.getValue(left) : 0;
                var rightValue = sortDefinition ? sortDefinition.getValue(right) : 0;

                if (leftValue < rightValue) {
                    return sortState.direction === 'asc' ? -1 : 1;
                }

                if (leftValue > rightValue) {
                    return sortState.direction === 'asc' ? 1 : -1;
                }

                return 0;
            });
        }

        clearSortIndicators();

        if (sortState.columnId) {
            updateSortIndicator(sortState.columnId, sortState.direction);
        }

        renderRows(rowsToRender);
        aplicarFiltros(rowsToRender);
        actualizarEstadoSinResultados(rowsToRender);
    }

    function renderRows(rowsToRender) {
        var fragment = document.createDocumentFragment();

        rowsToRender.forEach(function (item) {
            fragment.appendChild(item.row);
        });

        tbody.appendChild(fragment);
    }

    function aplicarFiltros(rowsToRender) {
        rowsToRender.forEach(function (item) {
            var visible = coincideConFiltros(item) && coincideConBusqueda(item);

            if (visible) {
                item.row.classList.remove('d-none');
            } else {
                item.row.classList.add('d-none');
            }
        });
    }

    function coincideConFiltros(item) {
        if (filterState.tipo !== 'all' && item.tipoFilterValue !== filterState.tipo) {
            return false;
        }

        if (filterState.turno !== 'all' && item.turnoFilterValue !== filterState.turno) {
            return false;
        }

        return true;
    }

    function coincideConBusqueda(item) {
        if (searchState.query === '') {
            return true;
        }

        return item.searchText.indexOf(searchState.query) !== -1;
    }

    function actualizarEstadoSinResultados(rowsToRender) {
        var visibleCount = 0;

        rowsToRender.forEach(function (item) {
            if (!item.row.classList.contains('d-none')) {
                visibleCount++;
            }
        });

        eliminarFilaSinResultados();

        if (visibleCount === 0) {
            agregarFilaSinResultados();
        }
    }

    //funcion para exportar a EXCEL
    function exportarVisibleAExcel() {
        if (typeof XLSX === 'undefined') {
            return;
        }

        var visibleRows = getVisibleRows();

        if (!visibleRows.length) {
            return;
        }

        var exportRows = visibleRows.map(function (item) {
            return {
                'Fecha': item.fechaText,
                'Hora': item.horaText,
                'Tipo de evento': item.tipoText,
                'Turno': item.turnoText,
                'Usuario': item.usuarioText,
                'Descripción': item.descripcionText
            };
        });

        var worksheet = XLSX.utils.json_to_sheet(exportRows);
        var workbook = XLSX.utils.book_new();

        XLSX.utils.book_append_sheet(workbook, worksheet, 'Eventos');
        XLSX.writeFile(workbook, getExcelFileName());
    }

    function getVisibleRows() {
        var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr.eventos-table__row'));

        return rows.filter(function (row) {
            return !row.classList.contains('d-none');
        }).map(function (row) {
            return {
                fechaText: getCellText(row, 0).trim(),
                horaText: getCellText(row, 1).trim(),
                tipoText: getCellText(row, 2).trim(),
                turnoText: getCellText(row, 3).trim(),
                usuarioText: getCellText(row, 4).trim(),
                descripcionText: getCellText(row, 5).trim()
            };
        });
    }

    function getExcelFileName() {
        var today = new Date();
        var year = today.getFullYear();
        var month = padTwoDigits(today.getMonth() + 1);
        var day = padTwoDigits(today.getDate());

        return 'eventos_' + year + '-' + month + '-' + day + '.xlsx';
    }

    function padTwoDigits(value) {
        return value < 10 ? '0' + value : String(value);
    }

    function agregarFilaSinResultados() {
        var row = document.createElement('tr');
        row.id = 'eventos-table-empty-filter-row';
        row.className = 'eventos-table__empty-row eventos-table__filtered-empty-row';

        var cell = document.createElement('td');
        cell.colSpan = 6;
        cell.className = 'text-center text-muted py-5';
        cell.textContent = 'No hay eventos que coincidan con los filtros.';

        row.appendChild(cell);
        tbody.appendChild(row);
    }

    function eliminarFilaSinResultados() {
        var row = document.getElementById('eventos-table-empty-filter-row');

        if (row && row.parentNode) {
            row.parentNode.removeChild(row);
        }
    }

    function getSortDefinition(headerId) {
        for (var i = 0; i < sortDefinitions.length; i++) {
            if (sortDefinitions[i].headerId === headerId) {
                return sortDefinitions[i];
            }
        }

        return null;
    }

    function clearSortIndicators() {
        sortDefinitions.forEach(function (definition) {
            var header = document.getElementById(definition.headerId);
            var indicator = header ? header.querySelector('.eventos-sort-indicator') : null;

            if (header) {
                header.setAttribute('aria-sort', 'none');
            }

            if (indicator) {
                indicator.textContent = '';
            }
        });
    }

    function updateSortIndicator(headerId, direction) {
        var header = document.getElementById(headerId);
        var indicator = header ? header.querySelector('.eventos-sort-indicator') : null;

        if (!header || !indicator) {
            return;
        }

        header.setAttribute('aria-sort', direction === 'asc' ? 'ascending' : 'descending');
        indicator.textContent = direction === 'asc' ? '▲' : '▼';
    }

    function parseDateValue(value) {
        var parts = normalizeString(value).split('-');

        if (parts.length !== 3) {
            return 0;
        }

        return Date.UTC(
            parseInt(parts[0], 10),
            parseInt(parts[1], 10) - 1,
            parseInt(parts[2], 10)
        );
    }

    function parseTimeValue(value) {
        var parts = normalizeString(value).split(':');

        if (parts.length < 2) {
            return 0;
        }

        return (parseInt(parts[0], 10) * 60) + parseInt(parts[1], 10);
    }

    function normalizeString(value) {
        return String(value || '').replace(/\s+/g, ' ').trim().toLowerCase();
    }

    function normalizeTurnSortValue(value) {
        var normalized = normalizeString(value);

        if (normalized === 'sin turno') {
            return '';
        }

        return normalized;
    }

    function normalizeTurnFilterValue(value) {
        return normalizeString(value);
    }

});
