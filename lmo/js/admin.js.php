<?php include("../init.php");?>
/**
 * JavaScript functions for the admin pages of Liga Manager Online
 *
 * @package lmo
 * @author  Dietmar Kersting
 *
 * The function names are used by inline event handlers (onclick, onchange, ...)
 * of the admin pages and of the addons, so they must stay global.
 */

window.name = 'lmo3';

// Images for the buttons of the number fields (used with lmoimg())
var img0 = new Image();
var img1 = new Image();
var img2 = new Image();
var img3 = new Image();
var img4 = new Image();
var img5 = new Image();
img0.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin0.gif";
img1.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin1.gif";
img2.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin2.gif";
img3.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin3.gif";
img4.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin4.gif";
img5.src = "<?php echo URL_TO_IMGDIR;?>/lmo-admin5.gif";

// true as long as nothing was changed on the page
var lmotest = true;

/**
 * Returns the first element with the given name.
 *
 * @param  {string} name
 * @return {HTMLElement}
 */
function lmoByName(name) {
    return document.getElementsByName(name)[0];
}

/**
 * Changes the image of a button (mouse over / mouse out).
 *
 * @param {string} x   Name of the image without prefix "ximg"
 * @param {Image}  y   New image
 */
function lmoimg(x, y) {
    lmoByName('ximg' + x).src = y.src;
}

/**
 * Changes the value of a number field by one step and keeps it between min and max.
 *
 * @param {string} name   Name of the field
 * @param {number} z      1 = increase, -1 = decrease, 0 = only check the limits
 * @param {number} min    Lowest value
 * @param {number} max    Highest value
 */
function lmoStepNumber(name, z, min, max) {
    const field = lmoByName(name);
    let a = parseInt(field.value, 10);

    if (isNaN(a)) {
        a = 0;
    }
    if (a > max) {
        a = max;
    }
    if (a < min) {
        a = min;
    }
    if (z === 1 && a < max) {
        a++;
    }
    if (z === -1 && a > min) {
        a--;
    }
    field.value = a;
    lmotest = false;
}

// Number of teams (4 - 40)
function lmoteamauf(x, z) {
    lmoStepNumber(x, z, 4, 40);
}

// Number of matchdays (1 - 116)
function lmoanzstauf(x, z) {
    lmoStepNumber(x, z, 1, 116);
}

// Number of matches per matchday (1 - 40)
function lmoanzspauf(x, z) {
    lmoStepNumber(x, z, 1, 40);
}

/*
 * Control of the number fields with the arrow keys (keyCode 38 / 40).
 * This was only available in the Internet Explorer and has no function in current
 * browsers. The functions remain so that the onKeyDown attributes stay valid.
 */
function lmoteamclk(x, z) {
}

function lmoanzstclk(x, z) {
}

function lmoanzspclk(x, z) {
}

function lmotorclk(x, y, z) {
}

/**
 * Changes the goals of a match by one step and adjusts the goals of the other team.
 * "_" = not played (-1), "X" = match not played/wins by default (-2).
 *
 * @param {string} x   "a" (home) or "b" (away)
 * @param {number} y   Number of the match
 * @param {number} z   1 = increase, -1 = decrease, 0 = only check the value
 */
function lmotorauf(x, y, z) {
    const other = (x === 'a') ? 'b' : 'a';
    const field = lmoByName('xgoal' + x + y);
    const otherField = lmoByName('xgoal' + other + y);
    let a = field.value;
    let aa = otherField.value;

    if (a === '' || a === '_') {
        a = '-1';
    }
    if (a === 'X' || a === 'x') {
        a = '-2';
    }
    if (aa === '' || aa === '_') {
        aa = '-1';
    }
    const aaBefore = aa;

    a = isNaN(a) ? 0 : parseInt(a, 10);
    if (z === 1 && a < 9999) {
        a++;
    }
    if (z === -1 && a > -1) {
        a--;
    }
    if (a > -1 && aa < 0) {
        aa = 0;
    }
    if (a < 0 && aa > -1) {
        aa = -1;
    }
    if (a === -2) {
        a = 'X';
    }
    if (a === -1) {
        a = '_';
    }
    field.value = a;
    if (aaBefore !== aa) {
        otherField.value = (aa === -1) ? '_' : aa;
    }
    lmotest = false;
    if (a === 'X') {
        lmotorgte(x, y);
    }
}

/**
 * Match not played (X): takes over the goals of the other team and selects the winner.
 *
 * @param {string} x   "a" (home) or "b" (away)
 * @param {number} y   Number of the match
 */
function lmotorgte(x, y) {
    const field = lmoByName('xgoal' + x + y);
    const a = field.value;

    if (a === 'X' || a === 'x') {
        const winner = (x === 'a') ? 1 : 2;
        const other = (x === 'a') ? 'b' : 'a';

        field.value = lmoByName('xgoal' + other + y).value;
        lmoByName('xmsieg' + y).selectedIndex = winner;
    }
    lmotest = false;
}

/**
 * Reduces the entry in the field "xfile" to the file name without path and extension ".l98".
 */
function lmofilename() {
    const field = lmoByName('xfile');
    let s = field.value;

    if (s.length === 0) {
        s = 'noname';
    }
    s = s.replace(/\\/g, '/');
    if (s.lastIndexOf('/') > -1) {
        s = s.substring(s.lastIndexOf('/') + 1);
    }
    if (s.slice(-4).toLowerCase() === '.l98') {
        s = s.slice(0, -4);
    }
    field.value = s;
    lmotest = false;
}

/**
 * Sets a title if the field "xtitel" is empty.
 */
function lmotitelname() {
    const field = lmoByName('xtitel');

    if (field.value.length === 0) {
        field.value = 'No Name';
    }
    lmotest = false;
}

/**
 * Marks the page as changed.
 */
function dolmoedit() {
    lmotest = false;
}

/**
 * Asks for confirmation if the page was changed (e.g. on a form with unsaved changes).
 *
 * @return {boolean}
 */
function chklmopass() {
    if (lmotest === true) {
        return confirm("<?php echo $text[117] ?>");
    }
    return true;
}

/**
 * Table positions: if a position is chosen twice, the other field takes the free position.
 *
 * @param {number} a   Number of teams
 * @param {string} s   Name of the changed field ("xplatz" + number)
 */
function dolmoedi2(a, s) {
    const s1 = lmoByName(s).value;

    for (let i = 1; i <= a; i++) {
        if (s !== 'xplatz' + i) {
            const s2 = lmoByName('xplatz' + i).value;

            if (s1 === s2) {
                let sumOthers = 0;
                let sumAll = 0;

                for (let j = 1; j <= a; j++) {
                    sumAll += j;
                    if (s !== 'xplatz' + j) {
                        sumOthers += Number(lmoByName('xplatz' + j).value);
                    }
                }
                lmoByName('xplatz' + i).selectedIndex = parseInt(sumAll - sumOthers - 1, 10);
            }
        }
    }
    lmotest = false;
}

/**
 * Checks the positions of the table before saving: every position only once.
 *
 * @param  {number} a   Number of teams
 * @return {boolean}    false = do not send the form
 */
function chklmopas2(a) {
    let ok = true;

    if (lmotest === true) {
        ok = confirm("<?php echo $text[117] ?>");
    }
    if (lmotest === false) {
        let duplicate = false;

        for (let i = 1; i < a; i++) {
            for (let j = i + 1; j <= a; j++) {
                if (lmoByName('xplatz' + i).value === lmoByName('xplatz' + j).value) {
                    duplicate = true;
                }
            }
        }
        if (duplicate) {
            alert("<?php echo $text[416]; ?>");
            ok = false;
        }
    }
    return ok;
}

/**
 * Asks for confirmation if the page was changed before leaving it through a link.
 *
 * @return {boolean}
 */
function chklmolink() {
    if (lmotest === false) {
        return confirm("<?php echo $text[119] ?>");
    }
    return true;
}

// Asks before overwriting a file
function siklmolink(adresse) {
    return confirm("<?php echo $text[249] ?>");
}

// Asks before deleting a file
function dellmolink(adresse, titel) {
    return confirm("<?php echo $text[296] ?>:\n" + titel);
}

/**
 * Sends a file by e-mail. With fetch() the result is shown behind the link,
 * otherwise in a small window.
 *
 * @param {string}      adresse     Address of the sending script
 * @param {string}      emailaddi   Suggested e-mail address
 * @param {HTMLElement} el          Link that was clicked
 */
function emllmolink(adresse, emailaddi, el) {
    const ema = prompt("<?php echo $text[346] ?>", emailaddi);

    if (!ema) {
        return;
    }
    if (!el || !el.parentNode || !window.fetch) {
        window.open(adresse + '&madr=' + encodeURIComponent(ema), 'lmoelm', 'width=250,height=150,resizable=yes,dependent=yes');
        return;
    }

    const li = el.parentNode;
    const old = li.querySelector('.lmo-mailstate');

    if (old) {
        li.removeChild(old);
    }

    const state = document.createElement('span');

    state.className = 'lmo-mailstate';
    state.setAttribute('role', 'status');
    state.style.marginLeft = '0.8em';
    state.textContent = '\u2026';
    li.appendChild(state);

    fetch(adresse + '&ajax=1&madr=' + encodeURIComponent(ema), {credentials: 'same-origin'})
        .then(function (r) {
            return r.json();
        })
        .then(function (d) {
            state.style.color = d.ok ? '#080' : '#c00';
            state.style.fontWeight = d.ok ? 'normal' : 'bold';
            state.textContent = (d.ok ? '\u2713 ' : '\u2717 ') + d.message;
            if (d.ok) {
                window.setTimeout(function () {
                    if (state.parentNode) {
                        state.parentNode.removeChild(state);
                    }
                }, 8000);
            }
        })
        .catch(function () {
            state.style.color = '#c00';
            state.textContent = '\u2717 Error';
        });
}

// Asks before deleting a team
function dteamlmolink(adresse, team) {
    return confirm("<?php echo $text[332] ?>:\n" + team);
}

// Asks before adding a team
function ateamlmolink(adresse) {
    return confirm("<?php echo $text[335] ?>");
}

/**
 * Opens the calendar to choose a date.
 *
 * @param  {string} feld       Name of the field that receives the date
 * @param  {string} startdat   Date that is shown first
 * @return {boolean}           false, so that the link is not followed
 */
function opencal(feld, startdat) {
    let url = "<?php echo URL_TO_LMO;?>/lmo-admincal.php?abs=lmoedit&feld=" + feld;

    if (startdat !== '') {
        url += '&calshow=' + startdat;
    }
    window.open(url, 'lmocalpop', 'width=220,height=200,resizable=yes,dependent=yes');
    lmotest = false;
    return false;
}

/**
 * Copies the value of a field to all fields of the form whose name contains
 * the first five characters of the name of the field.
 *
 * @param {HTMLInputElement} elm   Field
 */
function fillAll(elm) {
    const prefix = elm.name.substr(0, 5);

    for (const field of elm.form.elements) {
        if (field.name.indexOf(prefix) >= 0) {
            field.value = elm.value;
        }
    }
}
