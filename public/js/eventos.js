document.addEventListener('DOMContentLoaded', function () {
    
    var table = document.getElementById('eventos-table');

    //ORDENAMIENTO

    if (!table) {
        return;
    }

    var tbody = table.tBodies[0];
    var headerDefinitions = [
        {
            headerId: 'eventos-column-fecha',
            value: function (row) {
                return parseDateValue(row.cells[0].textContent);
            }
        },
        {
            headerId: 'eventos-column-hora',
            value: function (row) {
                return parseTimeValue(row.cells[1].textContent);
            }
        },
        {
            headerId: 'eventos-column-tipo',
            value: function (row) {
                return normalizeString(row.cells[2].textContent);
            }
        },
        {
            headerId: 'eventos-column-turno',
            value: function (row) {
                return normalizeTurnValue(row.cells[3].textContent);
            }
        },
        {
            headerId: 'eventos-column-usuario',
            value: function (row) {
                return normalizeString(row.cells[4].textContent);
            }
        }
    ];

    var sortState = {
        columnId: null,
        direction: 'asc'
    };

    headerDefinitions.forEach(function (definition) {
        var header = document.getElementById(definition.headerId);

        if (!header) {
            return;
        }

        header.classList.add('eventos-table__header--sortable');
        header.setAttribute('role', 'button');
        header.setAttribute('tabindex', '0');
        header.setAttribute('aria-sort', 'none');
        header.style.cursor = 'pointer';

        var indicator = document.createElement('span');
        indicator.className = 'eventos-sort-indicator ms-1 text-muted';
        indicator.textContent = '';
        header.appendChild(indicator);

        header.addEventListener('click', function () {
            var nextDirection = 'asc';

            if (sortState.columnId === definition.headerId && sortState.direction === 'asc') {
                nextDirection = 'desc';
            }

            sortTableRows(definition, nextDirection);
        });

        header.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();

                var nextDirection = 'asc';

                if (sortState.columnId === definition.headerId && sortState.direction === 'asc') {
                    nextDirection = 'desc';
                }

                sortTableRows(definition, nextDirection);
            }
        });
    });

    function sortTableRows(definition, direction) {
        var rows = getSortableRows();

        if (!rows.length) {
            return;
        }

        sortState.columnId = definition.headerId;
        sortState.direction = direction;

        var sortedRows = rows
            .map(function (row, index) {
                return {
                    row: row,
                    value: definition.value(row),
                    index: index
                };
            })
            .sort(function (left, right) {
                if (left.value < right.value) {
                    return direction === 'asc' ? -1 : 1;
                }

                if (left.value > right.value) {
                    return direction === 'asc' ? 1 : -1;
                }

                return left.index - right.index;
            })
            .map(function (item) {
                return item.row;
            });

        clearSortIndicators();
        updateSortIndicator(definition.headerId, direction);

        var fragment = document.createDocumentFragment();

        sortedRows.forEach(function (row) {
            fragment.appendChild(row);
        });

        tbody.appendChild(fragment);
    }

    function getSortableRows() {
        var emptyRow = tbody.querySelector('.eventos-table__empty-row');

        if (emptyRow) {
            return [];
        }

        return Array.prototype.slice.call(tbody.querySelectorAll('tr.eventos-table__row'));
    }

    function clearSortIndicators() {
        headerDefinitions.forEach(function (definition) {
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

    function normalizeTurnValue(value) {
        var normalized = normalizeString(value);

        if (normalized === 'sin turno') {
            return '';
        }

        return normalized;
    }

    // Filtros

    

    // Exportación a Excel

    // Búsqueda (opcional)
});