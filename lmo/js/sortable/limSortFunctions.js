/**
 * Additional sort types for SortableTable (see sortabletable.js)
 *
 * @package lmo
 * @author  Dietmar Kersting
 */

/**
 * German date with time, e.g. "24.12.2026 18:30"
 *
 * @param  {string} str   Text in the format "d.m.Y H:i"
 * @return {number}       Time stamp (milliseconds), Infinity if the format does not fit
 */
function germanDateTime(str) {
    const parts = str.split(' ');

    if (parts.length !== 2) {
        return Number.POSITIVE_INFINITY;
    }

    const date = parts[0].split('.');
    const time = parts[1].split(':');

    return new Date(date[2], date[1] - 1, date[0], time[0], time[1]).valueOf();
}

SortableTable.prototype.addSortType('GermanDateTime', germanDateTime);

/**
 * Unix time stamp
 *
 * @param  {string} str
 * @return {number}
 */
function timeStamp(str) {
    return parseInt(str, 10);
}

SortableTable.prototype.addSortType('TimeStamp', timeStamp);

/**
 * Names of rounds: sorted by the length of the text and the number at the end,
 * e.g. "Final" before "Round 2"
 *
 * @param  {string} str
 * @return {number}
 */
function roundSort(str) {
    const parts = str.toUpperCase().split(' ', 2);
    const round = (parts.length > 1 && parts[1] > 0) ? parts[1] : '0';

    return parts[0].length * 100 + parseInt(round, 10);
}

SortableTable.prototype.addSortType('RoundSort', roundSort);
