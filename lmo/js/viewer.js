/**
 * JavaScript functions for the admin pages of the Viewer addon
 * for Liga Manager Online 4
 *
 * @package viewer
 * @author  Dietmar Kersting
 */

/**
 * Sets the checked state of all checkboxes in the form of an element.
 *
 * @param {HTMLElement} elm   Element inside the form
 * @param {Function}    fn    Receives the checkbox and returns the new state
 */
function setAllCheckboxes(elm, fn) {
    for (const field of elm.form.elements) {
        if (field.type === 'checkbox') {
            field.checked = fn(field);
        }
    }
}

/**
 * Checks all checkboxes in a form.
 *
 * @param {HTMLElement} elm   Element of the form that shall check all boxes
 */
function checkAll(elm) {
    setAllCheckboxes(elm, function () {
        return true;
    });
}

/**
 * Unchecks all checkboxes in a form.
 *
 * @param {HTMLElement} elm   Element of the form that shall uncheck all boxes
 */
function uncheckAll(elm) {
    setAllCheckboxes(elm, function () {
        return false;
    });
}

/**
 * Switches the state of all checkboxes in a form.
 *
 * @param {HTMLElement} elm   Element of the form that shall switch all boxes
 */
function switchAll(elm) {
    setAllCheckboxes(elm, function (field) {
        return !field.checked;
    });
}

/**
 * Enables the fields "by matchday" and disables the fields "by date".
 *
 * @param {HTMLElement} elm   Element inside the form
 */
function byDay(elm) {
    elm.form.anzahl_spieltage_vor.disabled = false;
    elm.form.anzahl_spieltage_zurueck.disabled = false;
    elm.form.anzahl_tage_plus.disabled = true;
    elm.form.anzahl_tage_minus.disabled = true;
}

/**
 * Enables the fields "by date" and disables the fields "by matchday".
 *
 * @param {HTMLElement} elm   Element inside the form
 */
function byDate(elm) {
    elm.form.anzahl_spieltage_vor.disabled = true;
    elm.form.anzahl_spieltage_zurueck.disabled = true;
    elm.form.anzahl_tage_plus.disabled = false;
    elm.form.anzahl_tage_minus.disabled = false;
}

/**
 * Shows the preview of the selected template (with sample data) in the preview frame.
 *
 * @param {HTMLFormElement} form   The form with the template selection and the colour scheme
 */
function viewerVorschau(form) {
    const frame = document.getElementById('viewer_vorschau');
    if (!frame || !form.elements.template) {
        return;
    }
    let url = frame.getAttribute('data-basis') + '?template=' + encodeURIComponent(form.elements.template.value);
    if (form.elements.vorschau_farbe && form.elements.vorschau_farbe.value === '1') {
        url += '&dunkel=1';
    }
    frame.src = url;
}

document.addEventListener('DOMContentLoaded', function () {
    const frame = document.getElementById('viewer_vorschau');
    if (frame) {
        const select = document.querySelector('select[name="template"]');
        if (select) {
            viewerVorschau(select.form);
        }
    }
});
