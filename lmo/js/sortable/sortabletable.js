/**
 * Sortable table for Liga Manager Online
 *
 * Makes the columns of a table sortable by a click on the header cell.
 *
 * @package lmo
 * @author  Dietmar Kersting
 *
 * Usage:
 *     const table = new SortableTable(document.getElementById('id'), ['None', 'Number', 'CaseInsensitiveString']);
 *     table.sort(1);         // sort column 1 (a second call changes the direction)
 *     table.sort(1, true);   // sort column 1 descending
 *
 * Sort types: None (column is not sortable), String (default), Number,
 * CaseInsensitiveString, Date. More types can be added with
 * SortableTable.prototype.addSortType() (see limSortFunctions.js).
 *
 * To sort a cell by another value than the visible text, put the value in an
 * HTML comment at the beginning of the cell: <td><!--1700000000-->19.11.2023</td>
 *
 * The header cells get an element "pre.sortarrow" with the additional class
 * "ascending" or "descending" for the arrow image (see lmo-style.php).
 */
class SortableTable {
    /**
     * @param {HTMLTableElement} oTable      Table with a thead and a tbody
     * @param {string[]}         oSortTypes  Sort type for every column
     */
    constructor(oTable, oSortTypes) {
        this.element = oTable;
        this.tHead = oTable.tHead;
        this.tBody = oTable.tBodies[0];
        this.sortColumn = null;
        this.descending = null;
        this.onbeforesort = null;
        this.onsort = null;

        this._headerOnclick = (e) => {
            this.sort(e.currentTarget.cellIndex);
        };
        this.initHeader(oSortTypes || []);
    }

    /**
     * Adds the arrows and the click events to the header cells.
     * The sort type is bound to the header cell, so that moving columns does not break it.
     *
     * @param {string[]} oSortTypes   Sort type for every column
     */
    initHeader(oSortTypes) {
        const cells = this.tHead.rows[0].cells;

        for (let i = 0; i < cells.length; i++) {
            const arrow = document.createElement('pre');

            arrow.appendChild(document.createTextNode('  '));
            arrow.className = 'sortarrow';
            cells[i].style.cursor = 'n-resize';
            cells[i].appendChild(arrow);
            if (oSortTypes[i] != null) {
                cells[i]._sortType = oSortTypes[i];
            }
            cells[i].addEventListener('click', this._headerOnclick, false);
        }
        this.updateHeaderArrows();
    }

    /**
     * Removes the arrows and the click events.
     */
    uninitHeader() {
        for (const cell of this.tHead.rows[0].cells) {
            cell.removeChild(cell.lastChild);
            cell.removeEventListener('click', this._headerOnclick, false);
        }
    }

    updateHeaderArrows() {
        const cells = this.tHead.rows[0].cells;

        for (let i = 0; i < cells.length; i++) {
            let className = 'sortarrow';

            if (i === this.sortColumn) {
                className += this.descending ? ' descending' : ' ascending';
            }
            cells[i].lastChild.className = className;
        }
    }

    /**
     * @param  {number} nColumn
     * @return {string} Sort type of the column ("String" if none is set)
     */
    getSortType(nColumn) {
        const type = this.tHead.rows[0].cells[nColumn]._sortType;

        return (type === undefined || type === '') ? 'String' : type;
    }

    /**
     * Sorts the table.
     *
     * @param {number}  nColumn      Column
     * @param {boolean} bDescending  true = descending; left out: ascending, a second call for the same column changes the direction
     * @param {string}  sSortType    Sort type; left out: the type of the column
     */
    sort(nColumn, bDescending, sSortType) {
        if (sSortType == null) {
            sSortType = this.getSortType(nColumn);
        }
        if (sSortType === 'None') {
            return;
        }

        if (bDescending == null) {
            this.descending = (this.sortColumn !== nColumn) ? this.defaultDescending : !this.descending;
        } else {
            this.descending = Boolean(bDescending);
        }
        this.sortColumn = nColumn;

        if (typeof this.onbeforesort === 'function') {
            this.onbeforesort();
        }

        const rows = this.getCache(sSortType, nColumn);

        rows.sort(this.getSortFunction(sSortType));
        if (this.descending) {
            rows.reverse();
        }
        for (const row of rows) {
            this.tBody.appendChild(row.element);
        }
        this.updateHeaderArrows();

        if (typeof this.onsort === 'function') {
            this.onsort();
        }
    }

    /**
     * Sorts after the current script has finished.
     */
    asyncSort(nColumn, bDescending, sSortType) {
        window.setTimeout(() => {
            this.sort(nColumn, bDescending, sSortType);
        }, 1);
    }

    /**
     * Reads the values of a column.
     *
     * @return {{value: *, element: HTMLTableRowElement}[]}
     */
    getCache(sType, nColumn) {
        return Array.from(this.tBody.rows, (row) => ({
            value: this.getRowValue(row, sType, nColumn),
            element: row
        }));
    }

    getRowValue(oRow, sType, nColumn) {
        const info = this._sortTypeInfo[sType];

        // a sort type can read the value of a row by itself
        if (info && info.getRowValue) {
            return info.getRowValue(oRow, nColumn);
        }

        const cell = oRow.cells[nColumn];

        if (cell === undefined) {
            return '';
        }
        return this.getValueFromString(SortableTable.getInnerText(cell), sType);
    }

    getValueFromString(sText, sType) {
        const info = this._sortTypeInfo[sType];

        return info ? info.getValueFromString(sText) : sText;
    }

    getSortFunction(sType) {
        const info = this._sortTypeInfo[sType];

        return info ? info.compare : SortableTable.basicCompare;
    }

    /**
     * Removes the sorting from the table.
     */
    destroy() {
        this.uninitHeader();
        this.element = null;
        this.tHead = null;
        this.tBody = null;
        this._headerOnclick = null;
        this.onsort = null;
    }

    /**
     * Adds a sort type for all tables.
     *
     * @param {string}   sType                Name of the sort type
     * @param {Function} fGetValueFromString  Converts the text of a cell into the value to compare (default: the text)
     * @param {Function} fCompareFunction     Compare function for the values of two rows {value, element} (default: less than)
     * @param {Function} fGetRowValue         Returns the value of a row, function(row, column) (default: text of the cell)
     */
    addSortType(sType, fGetValueFromString, fCompareFunction, fGetRowValue) {
        this._sortTypeInfo[sType] = {
            type: sType,
            getValueFromString: fGetValueFromString || SortableTable.idFunction,
            compare: fCompareFunction || SortableTable.basicCompare,
            getRowValue: fGetRowValue
        };
    }

    removeSortType(sType) {
        delete this._sortTypeInfo[sType];
    }

    /**
     * Text of a cell: the text up to the first text node or HTML comment.
     * Elements (e.g. links) are searched through.
     *
     * @param  {Node} oNode
     * @return {string}
     */
    static getInnerText(oNode) {
        let s = '';

        if (oNode === undefined) {
            return s;
        }
        for (const child of oNode.childNodes) {
            switch (child.nodeType) {
                case Node.ELEMENT_NODE:
                    s += SortableTable.getInnerText(child);
                    break;
                case Node.TEXT_NODE:
                case Node.COMMENT_NODE:
                    return s + child.nodeValue;
            }
        }
        return s;
    }

    static basicCompare(n1, n2) {
        if (n1.value < n2.value) {
            return -1;
        }
        if (n2.value < n1.value) {
            return 1;
        }
        return 0;
    }

    static idFunction(x) {
        return x;
    }

    static toUpperCase(s) {
        return s.toUpperCase();
    }

    static toDate(s) {
        return Date.parse(s.trim());
    }
}

// default sort order: false = ascending, true = descending
SortableTable.prototype.defaultDescending = false;

// sort types, shared by all tables
SortableTable.prototype._sortTypeInfo = {};

SortableTable.prototype.addSortType('Number', Number);
SortableTable.prototype.addSortType('CaseInsensitiveString', SortableTable.toUpperCase);
SortableTable.prototype.addSortType('Date', SortableTable.toDate);
SortableTable.prototype.addSortType('String');
