<?php
/* Liga Manager Online 4
 *
 * https://github.com/henshingly/lmo_php8/
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License as
 * published by the Free Software Foundation; either version 2 of
 * the License, or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU
 * General Public License for more details.
 *
 * REMOVING OR CHANGING THE COPYRIGHT NOTICES IS NOT ALLOWED!
 *
 *
*/

session_start();
if (file_exists('../composer.json')) {
    $string_json = file_get_contents('../composer.json', false);
}
if (file_exists('./composer.json')) {
    $string_json = file_get_contents('./composer.json', false);
}
$json_a = json_decode($string_json, true, 8);
$lmo_version_search = ['<', '>', '='];
$min_php_version = str_replace($lmo_version_search, '', $json_a['require']['php']);
$error = '';

// Sprachen des Installers: Kürzel => Name der Flagge in img/
$install_languages = [
    'DE' => 'Deutsch', 'EN' => 'English', 'FR' => 'Francais', 'ES' => 'Espanol', 'IT' => 'Italiano', 'NL' => 'Nederlands', 'PT' => 'Portugues',
    'NO' => 'Norsk', 'HU' => 'Magyar', 'CS' => 'Cestina', 'RO' => 'Romanian', 'HR' => 'Hrvatski', 'BS' => 'Bosanski', 'SL' => 'Slovenskega'
];

/** Beste Sprache laut Browser (Accept-Language), Englisch wenn keine davon unterstützt wird */
function lmo_install_browser_language($languages)
{
    $best = 'EN';
    $best_q = 0.0;
    $header = isset($_SERVER['HTTP_ACCEPT_LANGUAGE']) ? (string)$_SERVER['HTTP_ACCEPT_LANGUAGE'] : '';
    foreach (explode(',', $header) as $entry) {
        if (preg_match('/^\s*([a-z]{2,3})(?:-[a-z0-9-]+)?\s*(?:;\s*q\s*=\s*([01](?:\.\d+)?))?\s*$/i', $entry, $m) !== 1) {
            continue;
        }
        $code = strtoupper($m[1]);
        if ($code == 'NB' || $code == 'NN') {    // Bokmål und Nynorsk
            $code = 'NO';
        }
        $q = isset($m[2]) ? (float)$m[2] : 1.0;
        if (isset($languages[$code]) && $q > $best_q) {
            $best = $code;
            $best_q = $q;
        }
    }
    return $best;
}

// Reihenfolge: gewählte Flagge, bisherige Wahl, Sprache des Browsers
if (isset($_GET['userlang']) && is_string($_GET['userlang']) && isset($install_languages[$_GET['userlang']])) {
    $_SESSION['userlang'] = $_GET['userlang'];
} elseif (!isset($_SESSION['userlang']) || !is_string($_SESSION['userlang']) || !isset($install_languages[$_SESSION['userlang']])) {
    $_SESSION['userlang'] = lmo_install_browser_language($install_languages);
}
$userlang = $_SESSION['userlang'];

// Verzeichnisse (777) und Dateien (666), die PHP beschreiben können muss
$filelist = [
    777 => ['ligen', 'output', 'config', 'ligen/dfb', 'config/viewer', 'config/smtp', 'addon/tipp/tipps', 'addon/tipp/tipps/auswert', 'addon/tipp/tipps/einsicht', 'addon/tipp/tipps/auswert/vereine', 'addon/spieler/stats'],
    666 => ['config/cfg.txt', 'config/lmo-auth.php', 'config/teams.php', 'config/tipp/cfg.txt', 'config/spieler/cfg.txt', 'config/ticker/cfg.txt', 'config/mini/cfg.txt', 'config/classlib/cfg.txt', 'config/smtp/cfg.php', 'config/smtp/key.php', 'addon/tipp/lmo-tipperauth.php', 'ligen/*.l98']
];
$lang = [
    'DE' => [
        'HEADER' => 'Installation des Liga Manager Online 4',
        'PROCEED' => 'Weiter',
        'SUCCESS' => 'Erfolg',
        'ERROR' => 'Fehler',
        'CHECK_AGAIN' => 'Neu prüfen',
        'PHP_ERROR_1' => 'Zur Installation dieses LMO´s ist ein Webserver mit PHP <b>[MIN_PHP]</b> oder höher erforderlich.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Ihr Webserver unterstützt dies derzeit nicht, ihre PHP Version ist: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Der Pfad ist nicht korrekt!',
        'ERROR_CONFIRM' => 'Es sind noch Fehler vorhanden! Der LMO wird NICHT funktionieren. Trotzdem fortfahren?',

        'STEP0' => 'Systemprüfung und Einrichtung',
        'STEP0_DESCRIPTION' => 'Der Installer legt die benötigten Verzeichnisse und Konfigurationsdateien (<code>cfg.txt</code> usw.) selbst an, füllt sie mit den Ausgangswerten und versucht, die nötigen Dateirechte (CHMOD) zu setzen. Eine FTP-Verbindung ist dafür nicht erforderlich. Vorhandene Einstellungen werden nicht überschrieben, fehlende Einstellungen werden bei einem Update lediglich ergänzt.',
        'MODE_UPDATE' => 'Update erkannt: Es sind bereits Einstellungen vorhanden. Vorhandene Dateien bleiben erhalten, es werden nur fehlende Dateien und Einstellungen ergänzt.',
        'MODE_NEW' => 'Neuinstallation: Alle Verzeichnisse und Konfigurationsdateien werden mit den Ausgangswerten neu angelegt.',
        'START' => 'Einrichtung starten',
        'ERROR_INSTALLED' => 'Der LMO ist bereits installiert, der Installer ist deshalb gesperrt. Bitte löschen Sie den Ordner <code>install</code> vom Server oder geben Sie dem Ordner chmod 000.',
        'ERROR_PATH_INVALID' => 'Der Pfad ist ungültig. Dort muss sich die Datei <code>init.php</code> des LMO befinden.',
        'ERROR_URL_INVALID' => 'Die URL ist ungültig. Beispiel: http://www.beispiel.de/lmo',

        'STEP2' => 'Verzeichnisse und Dateien',
        'STEP2_DESCRIPTION' => 'Ergebnis der Einrichtung. Alle Einträge sollten grün sein.',
        'ST_CREATED' => 'angelegt',
        'ST_MERGED' => 'ergänzt',
        'ST_CHMOD' => 'Rechte gesetzt',
        'ST_OK' => 'vorhanden',
        'RECHECK' => 'Erneut prüfen',
        'STEP2_MANUAL' => '<p><strong>Rote Einträge:</strong> PHP darf dort auf Ihrem Server nicht schreiben. Setzen Sie die angegebenen Rechte (CHMOD) einmalig mit Ihrem FTP-Programm und klicken Sie danach auf <em>Erneut prüfen</em>.</p>',

        'STEP3' => 'Konfigurationsdatei erstellen',
        'STEP3_PATH' => 'Geben Sie hier den <strong>kompletten Pfad</strong> zum LMO an',
        'STEP3_PATH_EXAMPLE' => 'Bsp.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Der Pfad ist korrekt!',
        'STEP3_PATH_WRONG' => 'Der Pfad ist nicht korrekt!',
        'STEP3_URL' => 'Geben Sie hier die absolute URL zum LMO an',
        'STEP3_URL_CORRECT' => ' Wenn Sie hier ein Bild sehen, ist die URL richtig!',
        'STEP3_URL_EXAMPLE' => 'Bsp.: <em><kbd>http://www.beispiel.de/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Konnte Datei <code>config/init-parameters.php</code> nicht öffnen! Bitte setzen Sie die Rechte auf chmod 666 und <a href="#" onclick="location.reload();return false;">aktualisieren Sie diese Seite</a>, um den Vorgang zu wiederholen.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Konnte die Konfiguration nicht speichern. Vergewissern Sie sich, dass die Datei <code>config/init-parameters.php</code> die Rechte 666 besitzt. Bitte setzen Sie die Rechte auf chmod 666 und <a href="#" onclick="location.reload();return false;">aktualisieren Sie diese Seite</a>, um den Vorgang zu wiederholen.',
        'STEP3_SUCCESS_INI_FILE' => 'Die Konfiguration wurde erfolgreich gespeichert',

        'STEP4' => 'Installation erfolgreich',
        'STEP4_TEXT1' => 'Der Liga Manager Online 4 ist installiert worden!',
        'STEP4_TEXT2' => 'Falls Fehler aufgetreten sind, wiederholen Sie die Installation oder legen Sie die Datei <code>config/init-parameters.php</code> mit einem Texteditor selbst an (siehe Hilfe) und vergeben Sie die Schreibrechte mit einem FTP-Programm.',
        'CLEAN_BUTTON' => 'Installationsordner jetzt löschen',
        'CLEAN_OK' => 'Der Ordner <code>install</code> wurde gelöscht. Der LMO ist einsatzbereit.',
        'CLEAN_CHMOD' => 'Der Ordner <code>install</code> konnte nicht gelöscht werden und wurde stattdessen mit chmod 000 gesperrt. Löschen Sie ihn bei Gelegenheit per FTP.',
        'CLEAN_FAIL' => 'Der Ordner <code>install</code> konnte nicht gelöscht werden. Bitte löschen Sie ihn selbst per FTP oder Dateimanager.',
        'STEP4_TEXT3' => 'Bitte löschen Sie jetzt unbedingt den Ordner <code>install</code> vom Server oder geben Sie dem Ordner chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link zum <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link zum Adminbereich:</strong> <a href="%s">%s</a> <small>(Standardlogin ist <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link zur Benutzeranleitung:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/SpendiermirnenKaffee.svg"></a>',
        'STEP4_TEXT6' => 'Viel Spaß!',
        'CHARSET_TITLE' => 'Kodierung der Dateien',
        'CHARSET_TEXT' => 'Die folgenden Dateien (Ligadateien, Tippspiel-Daten, Konfiguration) sind nicht UTF-8-kodiert. Dadurch werden Umlaute und Sonderzeichen falsch angezeigt (z. B. ? statt Š). Sie können sie hier nach UTF-8 umwandeln. Von jeder Datei wird vorher eine Sicherung mit der Endung <code>.bak</code> angelegt.',
        'CHARSET_SOURCE' => 'Ursprüngliche Kodierung',
        'CHARSET_BUTTON' => 'Dateien jetzt nach UTF-8 umwandeln',
        'CHARSET_RESULT' => 'Umgewandelt: %d Datei(en), Fehler: %d. Sicherungen (.bak) liegen neben den Originalen.',
        'CHARSET_OK' => 'Alle Dateien sind UTF-8-kodiert.',
        'CHARSET_MORE' => 'weitere Dateien',
    ],

    'EN' => [
        'HEADER' => 'Installation of Liga Manager Online 4',
        'PROCEED' => 'Proceed',
        'SUCCESS' => 'Success',
        'ERROR' => 'Error',
        'PHP_ERROR_1' => 'To install this LMO, a web server with PHP <b>[MIN_PHP]</b> or higher is required.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Your web server does not currently support this, your PHP version is: <b>[IS_PHP]</b>',
        'CHECK_AGAIN' => 'Test again',
        'ERROR_WRONG_PATH' => 'Incorrect path!',
        'ERROR_CONFIRM' => 'There are still errors left! Proceed?',

        'STEP0' => 'System check and setup',
        'STEP0_DESCRIPTION' => 'The installer creates the required directories and configuration files (<code>cfg.txt</code> etc.) itself, fills them with the default values and tries to set the necessary file permissions (CHMOD). No FTP connection is needed. Existing settings are never overwritten; when updating, only missing settings are added.',
        'MODE_UPDATE' => 'Update detected: settings already exist. Existing files are kept; only missing files and settings are added.',
        'MODE_NEW' => 'New installation: all directories and configuration files will be created with the default values.',
        'START' => 'Start setup',
        'ERROR_INSTALLED' => 'The LMO is already installed, so the installer is locked. Please delete the folder <code>install</code> from the server or chmod it to 000.',
        'ERROR_PATH_INVALID' => 'The path is invalid. The file <code>init.php</code> of the LMO must be located there.',
        'ERROR_URL_INVALID' => 'The URL is invalid. Example: http://www.example.com/lmo',

        'STEP2' => 'Directories and files',
        'STEP2_DESCRIPTION' => 'Result of the setup. All entries should be green.',
        'ST_CREATED' => 'created',
        'ST_MERGED' => 'completed',
        'ST_CHMOD' => 'permissions set',
        'ST_OK' => 'present',
        'RECHECK' => 'Check again',
        'STEP2_MANUAL' => '<p><strong>Red entries:</strong> PHP is not allowed to write there on your server. Set the listed permissions (CHMOD) once with your FTP program and then click <em>Check again</em>.</p>',

        'STEP3' => 'Create configuration file',
        'STEP3_PATH' => 'Please insert the <strong>absolute path</strong> to LMO',
        'STEP3_PATH_EXAMPLE' => 'e.g.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Path seems to be correct!',
        'STEP3_PATH_WRONG' => 'Path seems to be incorrect!',
        'STEP3_URL' => 'Please insert the <strong>absolute URL</strong> to LMO',
        'STEP3_URL_EXAMPLE' => 'e.g.: http://www.example.com/lmo',
        'STEP3_URL_CORRECT' => ' If you can see a picture in front of this message then the URL is correct!',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Could not open <code>config/init-parameters.php</code>! Please chmod the file with 666 and <a href="#" onclick="location.reload();return false;">[Reload]</a> this page to repeat the check.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Could not save configuration! Please make sure that the file <code>config/init-parameters.php</code> has the correct chmod of 666. Please chmod the file with 666 and <a href="#" onclick="location.reload();return false;">[Reload]</a> this page to repeat the check.',
        'STEP3_SUCCESS_INI_FILE' => 'Configuration successfully saved',

        'STEP4' => 'Installation successful',
        'STEP4_TEXT1' => 'Liga Manager Online 4 is successfully installed!',
        'STEP4_TEXT2' => 'If errors occurred, repeat the installation or create the file <code>config/init-parameters.php</code> yourself with a text editor (see help) and set the write permissions with an FTP program.',
        'CLEAN_BUTTON' => 'Delete installation folder now',
        'CLEAN_OK' => 'The folder <code>install</code> has been deleted. LMO is ready to use.',
        'CLEAN_CHMOD' => 'The folder <code>install</code> could not be deleted and was locked with chmod 000 instead. Please delete it via FTP when convenient.',
        'CLEAN_FAIL' => 'The folder <code>install</code> could not be deleted. Please delete it yourself via FTP or your file manager.',
        'STEP4_TEXT3' => 'Please delete the folder <code>install</code> or chmod it to 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link to <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link to admin area:</strong> <a href="%s">%s</a> <small>(Login is <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link to Help:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Have fun!',
        'CHARSET_TITLE' => 'Encoding of the files',
        'CHARSET_TEXT' => 'The following files (league files, tip data, configuration) are not UTF-8 encoded, so umlauts and special characters are displayed incorrectly (e.g. ? instead of Š). You can convert them to UTF-8 here. A backup with the extension <code>.bak</code> is created for each file first.',
        'CHARSET_SOURCE' => 'Original encoding',
        'CHARSET_BUTTON' => 'Convert files to UTF-8 now',
        'CHARSET_RESULT' => 'Converted: %d file(s), errors: %d. Backups (.bak) are stored next to the originals.',
        'CHARSET_OK' => 'All files are UTF-8 encoded.',
        'CHARSET_MORE' => 'more files',
    ],

    'FR' => [
        'HEADER' => 'Installation du Liga Manager Online 4',
        'PROCEED' => 'Continuer',
        'SUCCESS' => 'Succès',
        'ERROR' => 'Erreur',
        'PHP_ERROR_1' => 'Pour installer ce LMO, un serveur Web avec PHP <b>[MIN_PHP]</b> ou supérieur est requis.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Votre serveur Web ne le prend pas actuellement en charge, votre version PHP est : <b>[IS_PHP]</b>',
        'CHECK_AGAIN' => 'Vérifier de nouveau',
        'ERROR_WRONG_PATH' => 'Le chemin n\'est pas correct!',
        'ERROR_CONFIRM' => 'Il y a encore des erreurs! Désirez-vous quand même continuer?',

        'STEP0' => 'Vérification du système et configuration',
        'STEP0_DESCRIPTION' => 'Le programme d\'installation crée lui-même les répertoires et les fichiers de configuration nécessaires (<code>cfg.txt</code>, etc.), les remplit avec les valeurs par défaut et essaie de définir les droits d\'accès (CHMOD) requis. Aucune connexion FTP n\'est nécessaire. Les réglages existants ne sont jamais écrasés ; lors d\'une mise à jour, seuls les réglages manquants sont ajoutés.',
        'MODE_UPDATE' => 'Mise à jour détectée : des réglages existent déjà. Les fichiers existants sont conservés ; seuls les fichiers et réglages manquants sont ajoutés.',
        'MODE_NEW' => 'Nouvelle installation : tous les répertoires et fichiers de configuration seront créés avec les valeurs par défaut.',
        'START' => 'Lancer la configuration',
        'ERROR_INSTALLED' => 'Le LMO est déjà installé, le programme d\'installation est donc verrouillé. Veuillez supprimer le dossier <code>install</code> du serveur ou lui donner chmod 000.',
        'ERROR_PATH_INVALID' => 'Le chemin n\'est pas valide. Le fichier <code>init.php</code> du LMO doit s\'y trouver.',
        'ERROR_URL_INVALID' => 'L\'adresse URL n\'est pas valide. Exemple : http://www.exemple.fr/lmo',

        'STEP2' => 'Répertoires et fichiers',
        'STEP2_DESCRIPTION' => 'Résultat de la configuration. Toutes les entrées devraient être vertes.',
        'ST_CREATED' => 'créé',
        'ST_MERGED' => 'complété',
        'ST_CHMOD' => 'droits définis',
        'ST_OK' => 'présent',
        'RECHECK' => 'Vérifier à nouveau',
        'STEP2_MANUAL' => '<p><strong>Entrées rouges :</strong> PHP n\'a pas le droit d\'écrire à cet endroit sur votre serveur. Définissez une seule fois les droits indiqués (CHMOD) avec votre programme FTP, puis cliquez sur <em>Vérifier à nouveau</em>.</p>',

        'STEP3' => 'Création du fichier de configuration',
        'STEP3_PATH' => 'Veuillez entrer ici le <strong>chemin complet</strong> pour accèder au LMO',
        'STEP3_PATH_EXAMPLE' => 'Ex.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Le chemin est correct!',
        'STEP3_PATH_WRONG' => 'Le chemin est incorrect!',
        'STEP3_URL' => 'Veuillez entrer ici l\'adresse URL pour accèder au LMO',
        'STEP3_URL_CORRECT' => ' Si vous voyez une image, l\'adresse URL est correcte!',
        'STEP3_URL_EXAMPLE' => 'Ex.: <em><kbd>http://www.exemple.fr/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Impossible d\'ouvrir le fichier <code>config/init-parameters.php</code>!    Veuillez définir les droits d\'accès sur chmod 666 et actualisez cette page ([F5]), pour répeter cette étape.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Veuillez vérifier avant l\'installation que le fichier <code>config/init-parameters.php</code> a bien les droits d\'accès 666. Veuillez définir les droits d\'accès sur chmod 666 et actualisez cette page, pour répeter cette étape.',
        'STEP3_SUCCESS_INI_FILE' => 'La configuration a été sauvegardé avec succès',

        'STEP4' => 'L\'installation a été couronné de succès',
        'STEP4_TEXT1' => 'Le Liga Manager Online 4 a été installé!',
        'STEP4_TEXT2' => 'Si des erreurs sont survenues, répétez l\'installation ou créez vous-même le fichier <code>config/init-parameters.php</code> avec un éditeur de texte (voir l\'aide) et définissez les droits d\'écriture avec un programme FTP.',
        'CLEAN_BUTTON' => 'Supprimer maintenant le répertoire d\'installation',
        'CLEAN_OK' => 'Le répertoire <code>install</code> a été supprimé. LMO est prêt à l\'emploi.',
        'CLEAN_CHMOD' => 'Le répertoire <code>install</code> n\'a pas pu être supprimé et a été verrouillé avec chmod 000. Supprimez-le par FTP dès que possible.',
        'CLEAN_FAIL' => 'Le répertoire <code>install</code> n\'a pas pu être supprimé. Veuillez le supprimer vous-même par FTP ou avec le gestionnaire de fichiers.',
        'STEP4_TEXT3' => 'Veuillez supprimer à tout prix le répertoire <code>install</code> de votre serveur ou bien lui donner les droits d\accès chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Le <acronym title="Liga Manager Online">LMO</acronym>:</strong> <code><a href="%s">%s</a></code>
            <li><strong>Le secteur d\'administration:</strong> <code><a href="%s">%s</a></code> (L\'indentifiant par défaut est <kbd>admin</kbd>/<kbd>lmo</kbd>)
            <li><strong>Description d\'utlisation:</strong> <code><a href="%s">%s</a></code>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Distribueuncafe.svg"></a>',
        'STEP4_TEXT6' => 'Bon courage!',
        'CHARSET_TITLE' => 'Encodage des fichiers',
        'CHARSET_TEXT' => 'Les fichiers suivants (fichiers de ligue, données de pronostics, configuration) ne sont pas encodés en UTF-8, les caractères spéciaux sont donc mal affichés (p. ex. ? au lieu de Š). Vous pouvez les convertir ici en UTF-8. Une sauvegarde avec l\'extension <code>.bak</code> est créée au préalable pour chaque fichier.',
        'CHARSET_SOURCE' => 'Encodage d\'origine',
        'CHARSET_BUTTON' => 'Convertir maintenant les fichiers en UTF-8',
        'CHARSET_RESULT' => 'Convertis : %d fichier(s), erreurs : %d. Les sauvegardes (.bak) se trouvent à côté des originaux.',
        'CHARSET_OK' => 'Tous les fichiers sont encodés en UTF-8.',
        'CHARSET_MORE' => 'autres fichiers',
    ],

    'ES' => [
        'HEADER' => 'Installación de Liga Manager Online 4',
        'PROCEED' => 'Proceder',
        'SUCCESS' => 'Exitoso',
        'ERROR' => 'Error',
        'PHP_ERROR_1' => 'Para instalar este LMO, se requiere un servidor web con PHP <b>[MIN_PHP]</b> o superior.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Su servidor web no lo admite actualmente, su versión de PHP es: <b>[IS_PHP]</b>',
        'CHECK_AGAIN' => 'Intenta otra vez',
        'ERROR_WRONG_PATH' => 'Directorio incorrecto!',
        'ERROR_CONFIRM' => 'Aun hay errores! Continuar?',

        'STEP0' => 'Comprobación del sistema y configuración',
        'STEP0_DESCRIPTION' => 'El instalador crea por sí mismo los directorios y archivos de configuración necesarios (<code>cfg.txt</code>, etc.), los rellena con los valores predeterminados e intenta establecer los permisos de archivo (CHMOD) necesarios. No se necesita conexión FTP. Los ajustes existentes nunca se sobrescriben; en una actualización solo se añaden los ajustes que faltan.',
        'MODE_UPDATE' => 'Actualización detectada: ya existen ajustes. Los archivos existentes se conservan; solo se añaden los archivos y ajustes que faltan.',
        'MODE_NEW' => 'Instalación nueva: todos los directorios y archivos de configuración se crearán con los valores predeterminados.',
        'START' => 'Iniciar la configuración',
        'ERROR_INSTALLED' => 'LMO ya está instalado, por lo que el instalador está bloqueado. Elimine la carpeta <code>install</code> del servidor o asígnele chmod 000.',
        'ERROR_PATH_INVALID' => 'La ruta no es válida. Allí debe encontrarse el archivo <code>init.php</code> de LMO.',
        'ERROR_URL_INVALID' => 'La URL no es válida. Ejemplo: http://www.ejemplo.es/lmo',

        'STEP2' => 'Directorios y archivos',
        'STEP2_DESCRIPTION' => 'Resultado de la configuración. Todas las entradas deberían estar en verde.',
        'ST_CREATED' => 'creado',
        'ST_MERGED' => 'completado',
        'ST_CHMOD' => 'permisos establecidos',
        'ST_OK' => 'existente',
        'RECHECK' => 'Comprobar de nuevo',
        'STEP2_MANUAL' => '<p><strong>Entradas en rojo:</strong> PHP no puede escribir allí en su servidor. Establezca una sola vez los permisos indicados (CHMOD) con su programa FTP y haga clic después en <em>Comprobar de nuevo</em>.</p>',

        'STEP3' => 'Cree el archivo de configuración',
        'STEP3_PATH' => 'Por favor ingrese el <strong>directorio absoluto</strong> a LMO',
        'STEP3_PATH_EXAMPLE' => 'ej.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'El directorio parece ser correcto!',
        'STEP3_PATH_WRONG' => 'El directorio parece ser incorrecto!',
        'STEP3_URL' => 'Por favor ingrese la <strong>URL absoluta</strong> a LMO',
        'STEP3_URL_EXAMPLE' => 'ej.: http://www.ejemplo.com/lmo',
        'STEP3_URL_CORRECT' => ' Si usted puede ver una imagen delante de este mensaje entonces la URL es correcta!',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'No se puede abrir init-parameters.php! Por favor cambie los permisos del archivo a 666 y <a href="#" onclick="location.reload();return false;">[Recargue]</a> esta página para repetir el chequeo.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'No se puede guardar la configuración! Por favor aseguresé que el archivo <code>init-parameters.php</code> tiene permisos chmod de 666. Por favor cambie los permisos chmod del archivo a 666 y <a href="#" onclick="location.reload();return false;">[Recargue]</a> esta página para repetir el chequeo.',
        'STEP3_SUCCESS_INI_FILE' => 'Configuración guardada con éxito',

        'STEP4' => 'Instalación exitosa',
        'STEP4_TEXT1' => 'Liga Manager Online 4 instalada exitosamente!',
        'STEP4_TEXT2' => 'Si se han producido errores, repita la instalación o cree usted mismo el archivo <code>config/init-parameters.php</code> con un editor de texto (consulte la ayuda) y establezca los permisos de escritura con un programa FTP.',
        'CLEAN_BUTTON' => 'Eliminar ahora la carpeta de instalación',
        'CLEAN_OK' => 'La carpeta <code>install</code> se ha eliminado. LMO está listo para usarse.',
        'CLEAN_CHMOD' => 'No se pudo eliminar la carpeta <code>install</code>; se bloqueó con chmod 000. Elimínela por FTP cuando pueda.',
        'CLEAN_FAIL' => 'No se pudo eliminar la carpeta <code>install</code>. Elimínela usted mismo por FTP o con el administrador de archivos.',
        'STEP4_TEXT3' => 'Por favor elimine el archivo <code>install.php</code> o cambie los permisos chmod a 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Enlace a <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Enlace al área de administración:</strong> <a href="%s">%s</a> <small>(El login por defecto es <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Enlace a la guía del usuario:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Tomaruncafe.svg"></a>',
        'STEP4_TEXT6' => 'Disfrútalo!',
        'CHARSET_TITLE' => 'Codificación de los archivos',
        'CHARSET_TEXT' => 'Los siguientes archivos (archivos de liga, datos de pronósticos, configuración) no están codificados en UTF-8, por lo que los caracteres especiales se muestran mal (p. ej. ? en lugar de Š). Aquí puede convertirlos a UTF-8. Antes se crea una copia de seguridad con la extensión <code>.bak</code> de cada archivo.',
        'CHARSET_SOURCE' => 'Codificación original',
        'CHARSET_BUTTON' => 'Convertir ahora los archivos a UTF-8',
        'CHARSET_RESULT' => 'Convertidos: %d archivo(s), errores: %d. Las copias (.bak) están junto a los originales.',
        'CHARSET_OK' => 'Todos los archivos están codificados en UTF-8.',
        'CHARSET_MORE' => 'más archivos',
    ],

    'IT' => [
        'HEADER' => 'Installazione di Liga Manager Online 4',
        'PROCEED' => 'Avanti',
        'SUCCESS' => 'Operazione riuscita',
        'ERROR' => 'Errore',
        'CHECK_AGAIN' => 'Ricontrolla',
        'PHP_ERROR_1' => 'Per installare questo LMO è necessario un server web con PHP <b>[MIN_PHP]</b> o superiore.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Il tuo server web attualmente non lo supporta; la tua versione di PHP è: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Il percorso non è corretto!',
        'ERROR_CONFIRM' => 'Ci sono ancora errori! LMO NON funzionerà. Continuare comunque?',
        'STEP0' => 'Controllo del sistema e configurazione',
        'STEP0_DESCRIPTION' => 'Il programma di installazione crea da solo le cartelle e i file di configurazione necessari (<code>cfg.txt</code> ecc.), li riempie con i valori iniziali e prova a impostare i permessi richiesti (CHMOD). Non serve una connessione FTP. Le impostazioni esistenti non vengono sovrascritte; in caso di aggiornamento vengono aggiunte solo quelle mancanti.',
        'MODE_UPDATE' => 'Aggiornamento rilevato: esistono già delle impostazioni. I file esistenti vengono mantenuti; vengono aggiunti solo i file e le impostazioni mancanti.',
        'MODE_NEW' => 'Nuova installazione: tutte le cartelle e i file di configurazione vengono creati con i valori iniziali.',
        'START' => 'Avvia la configurazione',
        'ERROR_INSTALLED' => 'LMO è già installato, quindi il programma di installazione è bloccato. Elimina la cartella <code>install</code> dal server oppure imposta i suoi permessi su chmod 000.',
        'ERROR_PATH_INVALID' => 'Il percorso non è valido. Deve contenere il file <code>init.php</code> di LMO.',
        'ERROR_URL_INVALID' => 'L\'URL non è valido. Esempio: http://www.example.com/lmo',
        'STEP2' => 'Cartelle e file',
        'STEP2_DESCRIPTION' => 'Risultato della configurazione. Tutte le voci dovrebbero essere verdi.',
        'ST_CREATED' => 'creato',
        'ST_MERGED' => 'completato',
        'ST_CHMOD' => 'permessi impostati',
        'ST_OK' => 'presente',
        'RECHECK' => 'Controlla di nuovo',
        'STEP2_MANUAL' => '<p><strong>Voci rosse:</strong> sul tuo server PHP non può scrivere in quei punti. Imposta una sola volta i permessi indicati (CHMOD) con il tuo programma FTP, poi fai clic su <em>Controlla di nuovo</em>.</p>',
        'STEP3' => 'Creare il file di configurazione',
        'STEP3_PATH' => 'Inserisci qui il <strong>percorso completo</strong> di LMO',
        'STEP3_PATH_EXAMPLE' => 'Es.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Il percorso è corretto!',
        'STEP3_PATH_WRONG' => 'Il percorso non è corretto!',
        'STEP3_URL' => 'Inserisci qui l\'<strong>URL assoluto</strong> di LMO',
        'STEP3_URL_CORRECT' => ' Se qui vedi un\'immagine, l\'URL è corretto!',
        'STEP3_URL_EXAMPLE' => 'Es.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Impossibile aprire <code>config/init-parameters.php</code>! Imposta i permessi su chmod 666 e <a href="#" onclick="location.reload();return false;">ricarica questa pagina</a> per riprovare.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Impossibile salvare la configurazione. Assicurati che il file <code>config/init-parameters.php</code> abbia i permessi 666, poi <a href="#" onclick="location.reload();return false;">ricarica questa pagina</a> per riprovare.',
        'STEP3_SUCCESS_INI_FILE' => 'La configurazione è stata salvata',
        'STEP4' => 'Installazione riuscita',
        'STEP4_TEXT1' => 'Liga Manager Online 4 è stato installato!',
        'STEP4_TEXT2' => 'Se si sono verificati errori, ripeti l\'installazione oppure crea tu stesso il file <code>config/init-parameters.php</code> con un editor di testo (vedi guida) e imposta i permessi di scrittura con un programma FTP.',
        'CLEAN_BUTTON' => 'Elimina ora la cartella di installazione',
        'CLEAN_OK' => 'La cartella <code>install</code> è stata eliminata. LMO è pronto all\'uso.',
        'CLEAN_CHMOD' => 'Non è stato possibile eliminare la cartella <code>install</code>, che è stata invece bloccata con chmod 000. Eliminala appena possibile tramite FTP.',
        'CLEAN_FAIL' => 'Non è stato possibile eliminare la cartella <code>install</code>. Eliminala tu stesso tramite FTP o il gestore di file.',
        'STEP4_TEXT3' => 'Ora elimina assolutamente la cartella <code>install</code> dal server oppure imposta i suoi permessi su chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link a <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link all\'area di amministrazione:</strong> <a href="%s">%s</a> <small>(Accesso predefinito: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link alla guida:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Buon divertimento!',
        'CHARSET_TITLE' => 'Codifica dei file',
        'CHARSET_TEXT' => 'I seguenti file (file delle leghe, dati dei pronostici, configurazione) non sono codificati in UTF-8. Per questo le lettere accentate e i caratteri speciali vengono visualizzati in modo errato (ad es. ? al posto di Š). Qui puoi convertirli in UTF-8. Prima viene creata una copia di ogni file con l\'estensione <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Codifica originale',
        'CHARSET_BUTTON' => 'Converti ora i file in UTF-8',
        'CHARSET_RESULT' => 'Convertiti: %d file, errori: %d. Le copie di sicurezza (.bak) si trovano accanto agli originali.',
        'CHARSET_OK' => 'Tutti i file sono codificati in UTF-8.',
        'CHARSET_MORE' => 'altri file',
    ],

    'NL' => [
        'HEADER' => 'Installatie van Liga Manager Online 4',
        'PROCEED' => 'Verder',
        'SUCCESS' => 'Gelukt',
        'ERROR' => 'Fout',
        'CHECK_AGAIN' => 'Opnieuw testen',
        'PHP_ERROR_1' => 'Voor de installatie van deze LMO is een webserver met PHP <b>[MIN_PHP]</b> of hoger nodig.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Je webserver ondersteunt dit momenteel niet; je PHP-versie is: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Het pad is niet juist!',
        'ERROR_CONFIRM' => 'Er zijn nog fouten! De LMO zal NIET werken. Toch doorgaan?',
        'STEP0' => 'Systeemcontrole en inrichting',
        'STEP0_DESCRIPTION' => 'Het installatieprogramma maakt de benodigde mappen en configuratiebestanden (<code>cfg.txt</code> enz.) zelf aan, vult ze met de beginwaarden en probeert de nodige bestandsrechten (CHMOD) in te stellen. Een FTP-verbinding is niet nodig. Bestaande instellingen worden niet overschreven; bij een update worden alleen ontbrekende instellingen toegevoegd.',
        'MODE_UPDATE' => 'Update herkend: er zijn al instellingen aanwezig. Bestaande bestanden blijven behouden; alleen ontbrekende bestanden en instellingen worden toegevoegd.',
        'MODE_NEW' => 'Nieuwe installatie: alle mappen en configuratiebestanden worden met de beginwaarden aangemaakt.',
        'START' => 'Inrichting starten',
        'ERROR_INSTALLED' => 'De LMO is al geïnstalleerd, daarom is het installatieprogramma geblokkeerd. Verwijder de map <code>install</code> van de server of geef de map chmod 000.',
        'ERROR_PATH_INVALID' => 'Het pad is ongeldig. Het bestand <code>init.php</code> van de LMO moet zich daar bevinden.',
        'ERROR_URL_INVALID' => 'De URL is ongeldig. Voorbeeld: http://www.example.com/lmo',
        'STEP2' => 'Mappen en bestanden',
        'STEP2_DESCRIPTION' => 'Resultaat van de inrichting. Alle regels moeten groen zijn.',
        'ST_CREATED' => 'aangemaakt',
        'ST_MERGED' => 'aangevuld',
        'ST_CHMOD' => 'rechten ingesteld',
        'ST_OK' => 'aanwezig',
        'RECHECK' => 'Opnieuw controleren',
        'STEP2_MANUAL' => '<p><strong>Rode regels:</strong> PHP mag daar op je server niet schrijven. Stel de vermelde rechten (CHMOD) eenmalig in met je FTP-programma en klik daarna op <em>Opnieuw controleren</em>.</p>',
        'STEP3' => 'Configuratiebestand aanmaken',
        'STEP3_PATH' => 'Geef hier het <strong>volledige pad</strong> naar de LMO op',
        'STEP3_PATH_EXAMPLE' => 'Bijv.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Het pad is juist!',
        'STEP3_PATH_WRONG' => 'Het pad is niet juist!',
        'STEP3_URL' => 'Geef hier de <strong>absolute URL</strong> naar de LMO op',
        'STEP3_URL_CORRECT' => ' Als je hier een afbeelding ziet, is de URL juist!',
        'STEP3_URL_EXAMPLE' => 'Bijv.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Kan <code>config/init-parameters.php</code> niet openen! Stel de rechten in op chmod 666 en <a href="#" onclick="location.reload();return false;">vernieuw deze pagina</a> om het opnieuw te proberen.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Kan de configuratie niet opslaan. Controleer of het bestand <code>config/init-parameters.php</code> de rechten 666 heeft en <a href="#" onclick="location.reload();return false;">vernieuw deze pagina</a> om het opnieuw te proberen.',
        'STEP3_SUCCESS_INI_FILE' => 'De configuratie is opgeslagen',
        'STEP4' => 'Installatie geslaagd',
        'STEP4_TEXT1' => 'Liga Manager Online 4 is geïnstalleerd!',
        'STEP4_TEXT2' => 'Zijn er fouten opgetreden, herhaal dan de installatie of maak het bestand <code>config/init-parameters.php</code> zelf aan met een teksteditor (zie help) en stel de schrijfrechten in met een FTP-programma.',
        'CLEAN_BUTTON' => 'Installatiemap nu verwijderen',
        'CLEAN_OK' => 'De map <code>install</code> is verwijderd. De LMO is klaar voor gebruik.',
        'CLEAN_CHMOD' => 'De map <code>install</code> kon niet worden verwijderd en is in plaats daarvan met chmod 000 geblokkeerd. Verwijder hem bij gelegenheid via FTP.',
        'CLEAN_FAIL' => 'De map <code>install</code> kon niet worden verwijderd. Verwijder hem zelf via FTP of de bestandsbeheerder.',
        'STEP4_TEXT3' => 'Verwijder nu in elk geval de map <code>install</code> van de server of geef de map chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link naar <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link naar het beheergedeelte:</strong> <a href="%s">%s</a> <small>(Standaardlogin: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link naar de help:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Veel plezier!',
        'CHARSET_TITLE' => 'Codering van de bestanden',
        'CHARSET_TEXT' => 'De volgende bestanden (competitiebestanden, gegevens van de voorspelcompetitie, configuratie) zijn niet in UTF-8 gecodeerd. Daardoor worden letters met accenten en speciale tekens verkeerd weergegeven (bijv. ? in plaats van Š). Je kunt ze hier naar UTF-8 omzetten. Van elk bestand wordt vooraf een back-up met de extensie <code>.bak</code> gemaakt.',
        'CHARSET_SOURCE' => 'Oorspronkelijke codering',
        'CHARSET_BUTTON' => 'Bestanden nu naar UTF-8 omzetten',
        'CHARSET_RESULT' => 'Omgezet: %d bestand(en), fouten: %d. De back-ups (.bak) staan naast de originelen.',
        'CHARSET_OK' => 'Alle bestanden zijn in UTF-8 gecodeerd.',
        'CHARSET_MORE' => 'andere bestanden',
    ],

    'PT' => [
        'HEADER' => 'Instalação do Liga Manager Online 4',
        'PROCEED' => 'Continuar',
        'SUCCESS' => 'Sucesso',
        'ERROR' => 'Erro',
        'CHECK_AGAIN' => 'Testar novamente',
        'PHP_ERROR_1' => 'Para instalar este LMO é necessário um servidor web com PHP <b>[MIN_PHP]</b> ou superior.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;O seu servidor web não o suporta atualmente; a sua versão de PHP é: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'O caminho não está correto!',
        'ERROR_CONFIRM' => 'Ainda existem erros! O LMO NÃO vai funcionar. Continuar mesmo assim?',
        'STEP0' => 'Verificação do sistema e configuração',
        'STEP0_DESCRIPTION' => 'O instalador cria ele próprio as pastas e os ficheiros de configuração necessários (<code>cfg.txt</code>, etc.), preenche-os com os valores iniciais e tenta definir as permissões necessárias (CHMOD). Não é precisa uma ligação FTP. As definições existentes não são substituídas; numa atualização são apenas acrescentadas as que faltam.',
        'MODE_UPDATE' => 'Atualização detetada: já existem definições. Os ficheiros existentes são mantidos; são acrescentados apenas os ficheiros e as definições em falta.',
        'MODE_NEW' => 'Nova instalação: todas as pastas e ficheiros de configuração são criados com os valores iniciais.',
        'START' => 'Iniciar a configuração',
        'ERROR_INSTALLED' => 'O LMO já está instalado, por isso o instalador está bloqueado. Elimine a pasta <code>install</code> do servidor ou defina as permissões da pasta para chmod 000.',
        'ERROR_PATH_INVALID' => 'O caminho é inválido. O ficheiro <code>init.php</code> do LMO tem de estar aí.',
        'ERROR_URL_INVALID' => 'O URL é inválido. Exemplo: http://www.example.com/lmo',
        'STEP2' => 'Pastas e ficheiros',
        'STEP2_DESCRIPTION' => 'Resultado da configuração. Todas as entradas devem estar a verde.',
        'ST_CREATED' => 'criado',
        'ST_MERGED' => 'completado',
        'ST_CHMOD' => 'permissões definidas',
        'ST_OK' => 'existente',
        'RECHECK' => 'Verificar novamente',
        'STEP2_MANUAL' => '<p><strong>Entradas a vermelho:</strong> o PHP não pode escrever aí no seu servidor. Defina uma única vez as permissões indicadas (CHMOD) com o seu programa de FTP e clique depois em <em>Verificar novamente</em>.</p>',
        'STEP3' => 'Criar o ficheiro de configuração',
        'STEP3_PATH' => 'Indique aqui o <strong>caminho completo</strong> do LMO',
        'STEP3_PATH_EXAMPLE' => 'Ex.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'O caminho está correto!',
        'STEP3_PATH_WRONG' => 'O caminho não está correto!',
        'STEP3_URL' => 'Indique aqui o <strong>URL absoluto</strong> do LMO',
        'STEP3_URL_CORRECT' => ' Se vir aqui uma imagem, o URL está correto!',
        'STEP3_URL_EXAMPLE' => 'Ex.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Não foi possível abrir <code>config/init-parameters.php</code>! Defina as permissões para chmod 666 e <a href="#" onclick="location.reload();return false;">atualize esta página</a> para tentar novamente.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Não foi possível guardar a configuração. Certifique-se de que o ficheiro <code>config/init-parameters.php</code> tem as permissões 666 e <a href="#" onclick="location.reload();return false;">atualize esta página</a> para tentar novamente.',
        'STEP3_SUCCESS_INI_FILE' => 'A configuração foi guardada com sucesso',
        'STEP4' => 'Instalação concluída com sucesso',
        'STEP4_TEXT1' => 'O Liga Manager Online 4 foi instalado!',
        'STEP4_TEXT2' => 'Se ocorreram erros, repita a instalação ou crie o ficheiro <code>config/init-parameters.php</code> com um editor de texto (ver ajuda) e defina as permissões de escrita com um programa de FTP.',
        'CLEAN_BUTTON' => 'Eliminar agora a pasta de instalação',
        'CLEAN_OK' => 'A pasta <code>install</code> foi eliminada. O LMO está pronto a usar.',
        'CLEAN_CHMOD' => 'Não foi possível eliminar a pasta <code>install</code>, que foi bloqueada com chmod 000. Elimine-a por FTP assim que possível.',
        'CLEAN_FAIL' => 'Não foi possível eliminar a pasta <code>install</code>. Elimine-a por FTP ou com o gestor de ficheiros.',
        'STEP4_TEXT3' => 'Elimine agora sem falta a pasta <code>install</code> do servidor ou defina as permissões da pasta para chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Ligação ao <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Ligação à área de administração:</strong> <a href="%s">%s</a> <small>(Acesso predefinido: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Ligação à ajuda:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Divirta-se!',
        'CHARSET_TITLE' => 'Codificação dos ficheiros',
        'CHARSET_TEXT' => 'Os seguintes ficheiros (ficheiros das ligas, dados dos palpites, configuração) não estão codificados em UTF-8. Por isso, as letras acentuadas e os caracteres especiais são apresentados incorretamente (p. ex. ? em vez de Š). Pode convertê-los aqui para UTF-8. Antes disso é criada uma cópia de segurança de cada ficheiro com a extensão <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Codificação original',
        'CHARSET_BUTTON' => 'Converter agora os ficheiros para UTF-8',
        'CHARSET_RESULT' => 'Convertidos: %d ficheiro(s), erros: %d. As cópias de segurança (.bak) estão junto dos originais.',
        'CHARSET_OK' => 'Todos os ficheiros estão codificados em UTF-8.',
        'CHARSET_MORE' => 'outros ficheiros',
    ],

    'NO' => [
        'HEADER' => 'Installasjon av Liga Manager Online 4',
        'PROCEED' => 'Videre',
        'SUCCESS' => 'Vellykket',
        'ERROR' => 'Feil',
        'CHECK_AGAIN' => 'Test på nytt',
        'PHP_ERROR_1' => 'For å installere denne LMO kreves en webserver med PHP <b>[MIN_PHP]</b> eller høyere.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Webserveren din støtter ikke dette nå; PHP-versjonen din er: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Banen er ikke riktig!',
        'ERROR_CONFIRM' => 'Det er fortsatt feil! LMO vil IKKE fungere. Fortsette likevel?',
        'STEP0' => 'Systemkontroll og oppsett',
        'STEP0_DESCRIPTION' => 'Installasjonsprogrammet oppretter selv de nødvendige mappene og konfigurasjonsfilene (<code>cfg.txt</code> osv.), fyller dem med startverdier og prøver å sette nødvendige filrettigheter (CHMOD). Det trengs ingen FTP-tilkobling. Eksisterende innstillinger overskrives ikke; ved en oppdatering legges bare manglende innstillinger til.',
        'MODE_UPDATE' => 'Oppdatering oppdaget: Det finnes allerede innstillinger. Eksisterende filer beholdes; bare manglende filer og innstillinger legges til.',
        'MODE_NEW' => 'Ny installasjon: Alle mapper og konfigurasjonsfiler opprettes med startverdiene.',
        'START' => 'Start oppsettet',
        'ERROR_INSTALLED' => 'LMO er allerede installert, derfor er installasjonsprogrammet sperret. Slett mappen <code>install</code> fra serveren eller gi mappen chmod 000.',
        'ERROR_PATH_INVALID' => 'Banen er ugyldig. Filen <code>init.php</code> fra LMO må ligge der.',
        'ERROR_URL_INVALID' => 'URL-en er ugyldig. Eksempel: http://www.example.com/lmo',
        'STEP2' => 'Mapper og filer',
        'STEP2_DESCRIPTION' => 'Resultat av oppsettet. Alle oppføringer bør være grønne.',
        'ST_CREATED' => 'opprettet',
        'ST_MERGED' => 'supplert',
        'ST_CHMOD' => 'rettigheter satt',
        'ST_OK' => 'finnes',
        'RECHECK' => 'Kontroller på nytt',
        'STEP2_MANUAL' => '<p><strong>Røde oppføringer:</strong> PHP har ikke lov til å skrive der på serveren din. Sett de oppgitte rettighetene (CHMOD) én gang med FTP-programmet ditt, og klikk deretter på <em>Kontroller på nytt</em>.</p>',
        'STEP3' => 'Opprett konfigurasjonsfil',
        'STEP3_PATH' => 'Oppgi den <strong>fullstendige banen</strong> til LMO her',
        'STEP3_PATH_EXAMPLE' => 'F.eks.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Banen er riktig!',
        'STEP3_PATH_WRONG' => 'Banen er ikke riktig!',
        'STEP3_URL' => 'Oppgi den <strong>absolutte URL-en</strong> til LMO her',
        'STEP3_URL_CORRECT' => ' Hvis du ser et bilde her, er URL-en riktig!',
        'STEP3_URL_EXAMPLE' => 'F.eks.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Kunne ikke åpne <code>config/init-parameters.php</code>! Sett rettighetene til chmod 666 og <a href="#" onclick="location.reload();return false;">last inn denne siden på nytt</a> for å prøve igjen.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Kunne ikke lagre konfigurasjonen. Kontroller at filen <code>config/init-parameters.php</code> har rettighetene 666, og <a href="#" onclick="location.reload();return false;">last inn denne siden på nytt</a> for å prøve igjen.',
        'STEP3_SUCCESS_INI_FILE' => 'Konfigurasjonen er lagret',
        'STEP4' => 'Installasjonen var vellykket',
        'STEP4_TEXT1' => 'Liga Manager Online 4 er installert!',
        'STEP4_TEXT2' => 'Hvis det oppstod feil, gjenta installasjonen eller opprett filen <code>config/init-parameters.php</code> selv med et tekstredigeringsprogram (se hjelpen) og sett skriverettighetene med et FTP-program.',
        'CLEAN_BUTTON' => 'Slett installasjonsmappen nå',
        'CLEAN_OK' => 'Mappen <code>install</code> er slettet. LMO er klar til bruk.',
        'CLEAN_CHMOD' => 'Mappen <code>install</code> kunne ikke slettes og ble i stedet sperret med chmod 000. Slett den via FTP når det passer.',
        'CLEAN_FAIL' => 'Mappen <code>install</code> kunne ikke slettes. Slett den selv via FTP eller filbehandleren.',
        'STEP4_TEXT3' => 'Du må nå slette mappen <code>install</code> fra serveren eller gi mappen chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Lenke til <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Lenke til administrasjonsområdet:</strong> <a href="%s">%s</a> <small>(Standardinnlogging: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Lenke til hjelpen:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Ha det gøy!',
        'CHARSET_TITLE' => 'Filenes tegnkoding',
        'CHARSET_TEXT' => 'Følgende filer (ligafiler, tippedata, konfigurasjon) er ikke kodet i UTF-8. Derfor vises spesialtegn feil (f.eks. ? i stedet for Š). Du kan konvertere dem til UTF-8 her. Først lages en sikkerhetskopi av hver fil med filendelsen <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Opprinnelig tegnkoding',
        'CHARSET_BUTTON' => 'Konverter filene til UTF-8 nå',
        'CHARSET_RESULT' => 'Konvertert: %d fil(er), feil: %d. Sikkerhetskopiene (.bak) ligger ved siden av originalene.',
        'CHARSET_OK' => 'Alle filer er kodet i UTF-8.',
        'CHARSET_MORE' => 'flere filer',
    ],

    'HU' => [
        'HEADER' => 'A Liga Manager Online 4 telepítése',
        'PROCEED' => 'Tovább',
        'SUCCESS' => 'Sikeres',
        'ERROR' => 'Hiba',
        'CHECK_AGAIN' => 'Újbóli ellenőrzés',
        'PHP_ERROR_1' => 'Az LMO telepítéséhez PHP <b>[MIN_PHP]</b> vagy újabb verziójú webszerver szükséges.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;A webszerver ezt jelenleg nem támogatja, az Ön PHP-verziója: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Az elérési út nem megfelelő!',
        'ERROR_CONFIRM' => 'Még vannak hibák! Az LMO NEM fog működni. Mégis folytatja?',
        'STEP0' => 'Rendszerellenőrzés és beállítás',
        'STEP0_DESCRIPTION' => 'A telepítő maga hozza létre a szükséges mappákat és konfigurációs fájlokat (<code>cfg.txt</code> stb.), feltölti őket a kiinduló értékekkel, és megpróbálja beállítani a szükséges jogosultságokat (CHMOD). FTP-kapcsolat nem szükséges. A meglévő beállításokat nem írja felül; frissítéskor csak a hiányzókat egészíti ki.',
        'MODE_UPDATE' => 'Frissítés észlelve: már vannak beállítások. A meglévő fájlok megmaradnak, csak a hiányzó fájlok és beállítások kerülnek hozzáadásra.',
        'MODE_NEW' => 'Új telepítés: minden mappa és konfigurációs fájl a kiinduló értékekkel jön létre.',
        'START' => 'Beállítás indítása',
        'ERROR_INSTALLED' => 'Az LMO már telepítve van, ezért a telepítő zárolva van. Törölje az <code>install</code> mappát a szerverről, vagy állítsa a jogosultságát chmod 000 értékre.',
        'ERROR_PATH_INVALID' => 'Az elérési út érvénytelen. Ott kell lennie az LMO <code>init.php</code> fájljának.',
        'ERROR_URL_INVALID' => 'Az URL érvénytelen. Példa: http://www.example.com/lmo',
        'STEP2' => 'Mappák és fájlok',
        'STEP2_DESCRIPTION' => 'A beállítás eredménye. Minden bejegyzésnek zöldnek kell lennie.',
        'ST_CREATED' => 'létrehozva',
        'ST_MERGED' => 'kiegészítve',
        'ST_CHMOD' => 'jogosultság beállítva',
        'ST_OK' => 'megvan',
        'RECHECK' => 'Ellenőrzés újra',
        'STEP2_MANUAL' => '<p><strong>Piros bejegyzések:</strong> a PHP ezeken a helyeken nem írhat a szerveren. Állítsa be egyszer a megadott jogosultságokat (CHMOD) az FTP-programjával, majd kattintson az <em>Ellenőrzés újra</em> gombra.</p>',
        'STEP3' => 'Konfigurációs fájl létrehozása',
        'STEP3_PATH' => 'Adja meg az LMO <strong>teljes elérési útját</strong>',
        'STEP3_PATH_EXAMPLE' => 'Pl.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Az elérési út megfelelő!',
        'STEP3_PATH_WRONG' => 'Az elérési út nem megfelelő!',
        'STEP3_URL' => 'Adja meg az LMO <strong>abszolút URL-jét</strong>',
        'STEP3_URL_CORRECT' => ' Ha itt egy képet lát, az URL helyes!',
        'STEP3_URL_EXAMPLE' => 'Pl.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'A(z) <code>config/init-parameters.php</code> nem nyitható meg! Állítsa a jogosultságot chmod 666 értékre, és az ismétléshez <a href="#" onclick="location.reload();return false;">frissítse ezt az oldalt</a>.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'A konfiguráció nem menthető. Győződjön meg arról, hogy a(z) <code>config/init-parameters.php</code> fájl jogosultsága 666, és az ismétléshez <a href="#" onclick="location.reload();return false;">frissítse ezt az oldalt</a>.',
        'STEP3_SUCCESS_INI_FILE' => 'A konfiguráció mentése sikerült',
        'STEP4' => 'Sikeres telepítés',
        'STEP4_TEXT1' => 'A Liga Manager Online 4 telepítve van!',
        'STEP4_TEXT2' => 'Ha hibák történtek, ismételje meg a telepítést, vagy hozza létre saját maga a(z) <code>config/init-parameters.php</code> fájlt egy szövegszerkesztővel (lásd a súgót), és állítsa be az írási jogot FTP-programmal.',
        'CLEAN_BUTTON' => 'Telepítési mappa törlése most',
        'CLEAN_OK' => 'Az <code>install</code> mappa törölve. Az LMO használatra kész.',
        'CLEAN_CHMOD' => 'Az <code>install</code> mappát nem sikerült törölni, ezért chmod 000 értékkel zárolva lett. Alkalomadtán törölje FTP-n keresztül.',
        'CLEAN_FAIL' => 'Az <code>install</code> mappát nem sikerült törölni. Törölje saját maga FTP-n vagy fájlkezelővel.',
        'STEP4_TEXT3' => 'Most feltétlenül törölje az <code>install</code> mappát a szerverről, vagy állítsa a jogosultságát chmod 000 értékre.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Hivatkozás: <acronym title="Liga Manager Online">LMO</acronym></strong> <a href="%s">%s</a></li>
            <li><strong>Hivatkozás az adminisztrációs területre:</strong> <a href="%s">%s</a> <small>(Alapértelmezett belépés: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Hivatkozás a súgóra:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Jó szórakozást!',
        'CHARSET_TITLE' => 'A fájlok kódolása',
        'CHARSET_TEXT' => 'A következő fájlok (bajnokságfájlok, tippjáték adatai, konfiguráció) nem UTF-8 kódolásúak. Ezért az ékezetes betűk és különleges karakterek hibásan jelennek meg (pl. ? a Š helyett). Itt átalakíthatja őket UTF-8 kódolásra. Előtte minden fájlról <code>.bak</code> végződésű biztonsági másolat készül.',
        'CHARSET_SOURCE' => 'Eredeti kódolás',
        'CHARSET_BUTTON' => 'Fájlok átalakítása UTF-8-ra most',
        'CHARSET_RESULT' => 'Átalakítva: %d fájl, hibák: %d. A biztonsági másolatok (.bak) az eredetik mellett találhatók.',
        'CHARSET_OK' => 'Minden fájl UTF-8 kódolású.',
        'CHARSET_MORE' => 'további fájl',
    ],

    'CS' => [
        'HEADER' => 'Instalace Liga Manager Online 4',
        'PROCEED' => 'Pokračovat',
        'SUCCESS' => 'Úspěch',
        'ERROR' => 'Chyba',
        'CHECK_AGAIN' => 'Znovu otestovat',
        'PHP_ERROR_1' => 'K instalaci tohoto LMO je potřeba webový server s PHP <b>[MIN_PHP]</b> nebo vyšším.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Váš webový server to momentálně nepodporuje, vaše verze PHP je: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Cesta není správná!',
        'ERROR_CONFIRM' => 'Stále zbývají chyby! LMO NEBUDE fungovat. Přesto pokračovat?',
        'STEP0' => 'Kontrola systému a nastavení',
        'STEP0_DESCRIPTION' => 'Instalátor sám vytvoří potřebné složky a konfigurační soubory (<code>cfg.txt</code> atd.), naplní je výchozími hodnotami a pokusí se nastavit potřebná práva (CHMOD). Připojení FTP není potřeba. Stávající nastavení se nepřepisují; při aktualizaci se pouze doplní chybějící.',
        'MODE_UPDATE' => 'Zjištěna aktualizace: nastavení už existují. Stávající soubory zůstanou zachovány, doplní se jen chybějící soubory a nastavení.',
        'MODE_NEW' => 'Nová instalace: všechny složky a konfigurační soubory se vytvoří s výchozími hodnotami.',
        'START' => 'Spustit nastavení',
        'ERROR_INSTALLED' => 'LMO je již nainstalováno, proto je instalátor zablokován. Smažte složku <code>install</code> ze serveru nebo jí nastavte chmod 000.',
        'ERROR_PATH_INVALID' => 'Cesta je neplatná. Musí v ní být soubor <code>init.php</code> systému LMO.',
        'ERROR_URL_INVALID' => 'Adresa URL je neplatná. Příklad: http://www.example.com/lmo',
        'STEP2' => 'Složky a soubory',
        'STEP2_DESCRIPTION' => 'Výsledek nastavení. Všechny položky by měly být zelené.',
        'ST_CREATED' => 'vytvořeno',
        'ST_MERGED' => 'doplněno',
        'ST_CHMOD' => 'práva nastavena',
        'ST_OK' => 'existuje',
        'RECHECK' => 'Zkontrolovat znovu',
        'STEP2_MANUAL' => '<p><strong>Červené položky:</strong> PHP tam na vašem serveru nesmí zapisovat. Nastavte uvedená práva (CHMOD) jednou pomocí svého FTP programu a potom klikněte na <em>Zkontrolovat znovu</em>.</p>',
        'STEP3' => 'Vytvořit konfigurační soubor',
        'STEP3_PATH' => 'Zadejte <strong>úplnou cestu</strong> k LMO',
        'STEP3_PATH_EXAMPLE' => 'Např.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Cesta je správná!',
        'STEP3_PATH_WRONG' => 'Cesta není správná!',
        'STEP3_URL' => 'Zadejte <strong>absolutní adresu URL</strong> k LMO',
        'STEP3_URL_CORRECT' => ' Pokud zde vidíte obrázek, je adresa URL správná!',
        'STEP3_URL_EXAMPLE' => 'Např.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Soubor <code>config/init-parameters.php</code> nelze otevřít! Nastavte práva na chmod 666 a <a href="#" onclick="location.reload();return false;">obnovte tuto stránku</a>, abyste pokus zopakovali.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Konfiguraci nelze uložit. Ujistěte se, že soubor <code>config/init-parameters.php</code> má práva 666, a <a href="#" onclick="location.reload();return false;">obnovte tuto stránku</a>, abyste pokus zopakovali.',
        'STEP3_SUCCESS_INI_FILE' => 'Konfigurace byla úspěšně uložena',
        'STEP4' => 'Instalace proběhla úspěšně',
        'STEP4_TEXT1' => 'Liga Manager Online 4 je nainstalován!',
        'STEP4_TEXT2' => 'Pokud došlo k chybám, zopakujte instalaci nebo vytvořte soubor <code>config/init-parameters.php</code> sami v textovém editoru (viz nápověda) a nastavte práva k zápisu pomocí FTP programu.',
        'CLEAN_BUTTON' => 'Smazat instalační složku nyní',
        'CLEAN_OK' => 'Složka <code>install</code> byla smazána. LMO je připraveno k použití.',
        'CLEAN_CHMOD' => 'Složku <code>install</code> se nepodařilo smazat, proto byla zablokována pomocí chmod 000. Při příležitosti ji smažte přes FTP.',
        'CLEAN_FAIL' => 'Složku <code>install</code> se nepodařilo smazat. Smažte ji prosím sami přes FTP nebo správce souborů.',
        'STEP4_TEXT3' => 'Nyní bezpodmínečně smažte složku <code>install</code> ze serveru nebo jí nastavte chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Odkaz na <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Odkaz do administrace:</strong> <a href="%s">%s</a> <small>(Výchozí přihlášení: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Odkaz na nápovědu:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Příjemnou zábavu!',
        'CHARSET_TITLE' => 'Kódování souborů',
        'CHARSET_TEXT' => 'Následující soubory (soubory lig, data tipovací soutěže, konfigurace) nejsou v kódování UTF-8. Písmena s diakritikou a zvláštní znaky se proto zobrazují chybně (např. ? místo Š). Zde je můžete převést do UTF-8. Z každého souboru se předtím vytvoří záloha s příponou <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Původní kódování',
        'CHARSET_BUTTON' => 'Převést soubory do UTF-8 nyní',
        'CHARSET_RESULT' => 'Převedeno souborů: %d, chyb: %d. Zálohy (.bak) jsou uloženy vedle originálů.',
        'CHARSET_OK' => 'Všechny soubory jsou v kódování UTF-8.',
        'CHARSET_MORE' => 'další soubory',
    ],

    'RO' => [
        'HEADER' => 'Instalarea Liga Manager Online 4',
        'PROCEED' => 'Continuă',
        'SUCCESS' => 'Succes',
        'ERROR' => 'Eroare',
        'CHECK_AGAIN' => 'Testează din nou',
        'PHP_ERROR_1' => 'Pentru instalarea acestui LMO este necesar un server web cu PHP <b>[MIN_PHP]</b> sau mai nou.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Serverul dumneavoastră web nu îl acceptă în prezent; versiunea dumneavoastră PHP este: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Calea nu este corectă!',
        'ERROR_CONFIRM' => 'Mai există erori! LMO NU va funcționa. Continuați totuși?',
        'STEP0' => 'Verificarea sistemului și configurare',
        'STEP0_DESCRIPTION' => 'Programul de instalare creează singur dosarele și fișierele de configurare necesare (<code>cfg.txt</code> etc.), le completează cu valorile inițiale și încearcă să seteze drepturile necesare (CHMOD). Nu este nevoie de o conexiune FTP. Setările existente nu sunt suprascrise; la o actualizare sunt adăugate doar cele lipsă.',
        'MODE_UPDATE' => 'Actualizare detectată: există deja setări. Fișierele existente sunt păstrate; se adaugă doar fișierele și setările lipsă.',
        'MODE_NEW' => 'Instalare nouă: toate dosarele și fișierele de configurare sunt create cu valorile inițiale.',
        'START' => 'Pornește configurarea',
        'ERROR_INSTALLED' => 'LMO este deja instalat, de aceea programul de instalare este blocat. Ștergeți dosarul <code>install</code> de pe server sau setați-i chmod 000.',
        'ERROR_PATH_INVALID' => 'Calea nu este validă. Acolo trebuie să se afle fișierul <code>init.php</code> al LMO.',
        'ERROR_URL_INVALID' => 'Adresa URL nu este validă. Exemplu: http://www.example.com/lmo',
        'STEP2' => 'Dosare și fișiere',
        'STEP2_DESCRIPTION' => 'Rezultatul configurării. Toate intrările ar trebui să fie verzi.',
        'ST_CREATED' => 'creat',
        'ST_MERGED' => 'completat',
        'ST_CHMOD' => 'drepturi setate',
        'ST_OK' => 'existent',
        'RECHECK' => 'Verifică din nou',
        'STEP2_MANUAL' => '<p><strong>Intrări roșii:</strong> PHP nu are voie să scrie acolo pe serverul dumneavoastră. Setați o singură dată drepturile indicate (CHMOD) cu programul FTP, apoi faceți clic pe <em>Verifică din nou</em>.</p>',
        'STEP3' => 'Crearea fișierului de configurare',
        'STEP3_PATH' => 'Introduceți aici <strong>calea completă</strong> către LMO',
        'STEP3_PATH_EXAMPLE' => 'Ex.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Calea este corectă!',
        'STEP3_PATH_WRONG' => 'Calea nu este corectă!',
        'STEP3_URL' => 'Introduceți aici <strong>adresa URL absolută</strong> a LMO',
        'STEP3_URL_CORRECT' => ' Dacă vedeți aici o imagine, adresa URL este corectă!',
        'STEP3_URL_EXAMPLE' => 'Ex.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Fișierul <code>config/init-parameters.php</code> nu a putut fi deschis! Setați drepturile la chmod 666 și <a href="#" onclick="location.reload();return false;">reîncărcați această pagină</a> pentru a încerca din nou.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Configurația nu a putut fi salvată. Asigurați-vă că fișierul <code>config/init-parameters.php</code> are drepturile 666 și <a href="#" onclick="location.reload();return false;">reîncărcați această pagină</a> pentru a încerca din nou.',
        'STEP3_SUCCESS_INI_FILE' => 'Configurația a fost salvată cu succes',
        'STEP4' => 'Instalare reușită',
        'STEP4_TEXT1' => 'Liga Manager Online 4 a fost instalat!',
        'STEP4_TEXT2' => 'Dacă au apărut erori, repetați instalarea sau creați singur fișierul <code>config/init-parameters.php</code> cu un editor de text (vedeți ajutorul) și setați drepturile de scriere cu un program FTP.',
        'CLEAN_BUTTON' => 'Șterge acum dosarul de instalare',
        'CLEAN_OK' => 'Dosarul <code>install</code> a fost șters. LMO este gata de utilizare.',
        'CLEAN_CHMOD' => 'Dosarul <code>install</code> nu a putut fi șters și a fost blocat în schimb cu chmod 000. Ștergeți-l prin FTP când aveți ocazia.',
        'CLEAN_FAIL' => 'Dosarul <code>install</code> nu a putut fi șters. Ștergeți-l dumneavoastră prin FTP sau cu managerul de fișiere.',
        'STEP4_TEXT3' => 'Acum ștergeți neapărat dosarul <code>install</code> de pe server sau setați-i chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link către <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link către zona de administrare:</strong> <a href="%s">%s</a> <small>(Autentificare implicită: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link către ajutor:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Distracție plăcută!',
        'CHARSET_TITLE' => 'Codificarea fișierelor',
        'CHARSET_TEXT' => 'Următoarele fișiere (fișiere de ligă, datele pronosticurilor, configurație) nu sunt codificate în UTF-8. De aceea literele cu diacritice și caracterele speciale sunt afișate greșit (de ex. ? în loc de Š). Le puteți converti aici în UTF-8. Înainte se creează câte o copie de siguranță a fiecărui fișier, cu extensia <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Codificarea inițială',
        'CHARSET_BUTTON' => 'Convertește acum fișierele în UTF-8',
        'CHARSET_RESULT' => 'Convertite: %d fișier(e), erori: %d. Copiile de siguranță (.bak) se află lângă originale.',
        'CHARSET_OK' => 'Toate fișierele sunt codificate în UTF-8.',
        'CHARSET_MORE' => 'alte fișiere',
    ],

    'HR' => [
        'HEADER' => 'Instalacija Liga Manager Online 4',
        'PROCEED' => 'Dalje',
        'SUCCESS' => 'Uspjeh',
        'ERROR' => 'Pogreška',
        'CHECK_AGAIN' => 'Testiraj ponovno',
        'PHP_ERROR_1' => 'Za instalaciju ovog LMO-a potreban je web-poslužitelj s PHP-om <b>[MIN_PHP]</b> ili novijim.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Vaš web-poslužitelj to trenutačno ne podržava, vaša verzija PHP-a je: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Putanja nije ispravna!',
        'ERROR_CONFIRM' => 'Još uvijek postoje pogreške! LMO NEĆE raditi. Svejedno nastaviti?',
        'STEP0' => 'Provjera sustava i postavljanje',
        'STEP0_DESCRIPTION' => 'Instalacijski program sam stvara potrebne mape i konfiguracijske datoteke (<code>cfg.txt</code> itd.), popunjava ih početnim vrijednostima i pokušava postaviti potrebna prava (CHMOD). FTP veza nije potrebna. Postojeće postavke se ne prepisuju; pri ažuriranju se samo dodaju one koje nedostaju.',
        'MODE_UPDATE' => 'Otkriveno ažuriranje: postavke već postoje. Postojeće datoteke ostaju sačuvane, dodaju se samo datoteke i postavke koje nedostaju.',
        'MODE_NEW' => 'Nova instalacija: sve mape i konfiguracijske datoteke stvaraju se s početnim vrijednostima.',
        'START' => 'Pokreni postavljanje',
        'ERROR_INSTALLED' => 'LMO je već instaliran, stoga je instalacijski program zaključan. Izbrišite mapu <code>install</code> s poslužitelja ili joj postavite chmod 000.',
        'ERROR_PATH_INVALID' => 'Putanja nije valjana. Ondje se mora nalaziti LMO-ova datoteka <code>init.php</code>.',
        'ERROR_URL_INVALID' => 'URL nije valjan. Primjer: http://www.example.com/lmo',
        'STEP2' => 'Mape i datoteke',
        'STEP2_DESCRIPTION' => 'Rezultat postavljanja. Sve stavke trebale bi biti zelene.',
        'ST_CREATED' => 'stvoreno',
        'ST_MERGED' => 'dopunjeno',
        'ST_CHMOD' => 'prava postavljena',
        'ST_OK' => 'postoji',
        'RECHECK' => 'Provjeri ponovno',
        'STEP2_MANUAL' => '<p><strong>Crvene stavke:</strong> PHP ondje na vašem poslužitelju ne smije pisati. Jednom postavite navedena prava (CHMOD) svojim FTP programom i zatim kliknite na <em>Provjeri ponovno</em>.</p>',
        'STEP3' => 'Stvaranje konfiguracijske datoteke',
        'STEP3_PATH' => 'Ovdje unesite <strong>potpunu putanju</strong> do LMO-a',
        'STEP3_PATH_EXAMPLE' => 'Npr.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Putanja je ispravna!',
        'STEP3_PATH_WRONG' => 'Putanja nije ispravna!',
        'STEP3_URL' => 'Ovdje unesite <strong>apsolutni URL</strong> do LMO-a',
        'STEP3_URL_CORRECT' => ' Ako ovdje vidite sliku, URL je ispravan!',
        'STEP3_URL_EXAMPLE' => 'Npr.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Datoteku <code>config/init-parameters.php</code> nije moguće otvoriti! Postavite prava na chmod 666 i <a href="#" onclick="location.reload();return false;">osvježite ovu stranicu</a> za ponovni pokušaj.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Konfiguraciju nije moguće spremiti. Provjerite ima li datoteka <code>config/init-parameters.php</code> prava 666 i <a href="#" onclick="location.reload();return false;">osvježite ovu stranicu</a> za ponovni pokušaj.',
        'STEP3_SUCCESS_INI_FILE' => 'Konfiguracija je uspješno spremljena',
        'STEP4' => 'Instalacija uspješna',
        'STEP4_TEXT1' => 'Liga Manager Online 4 je instaliran!',
        'STEP4_TEXT2' => 'Ako je došlo do pogrešaka, ponovite instalaciju ili sami izradite datoteku <code>config/init-parameters.php</code> uređivačem teksta (vidi pomoć) i postavite prava pisanja FTP programom.',
        'CLEAN_BUTTON' => 'Izbriši instalacijsku mapu sada',
        'CLEAN_OK' => 'Mapa <code>install</code> je izbrisana. LMO je spreman za upotrebu.',
        'CLEAN_CHMOD' => 'Mapu <code>install</code> nije bilo moguće izbrisati pa je umjesto toga zaključana s chmod 000. Izbrišite je prvom prilikom putem FTP-a.',
        'CLEAN_FAIL' => 'Mapu <code>install</code> nije bilo moguće izbrisati. Izbrišite je sami putem FTP-a ili upravitelja datoteka.',
        'STEP4_TEXT3' => 'Sada obavezno izbrišite mapu <code>install</code> s poslužitelja ili joj postavite chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Poveznica na <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Poveznica na administraciju:</strong> <a href="%s">%s</a> <small>(Zadana prijava: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Poveznica na pomoć:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Ugodnu zabavu!',
        'CHARSET_TITLE' => 'Kodiranje datoteka',
        'CHARSET_TEXT' => 'Sljedeće datoteke (datoteke liga, podaci prognoza, konfiguracija) nisu kodirane u UTF-8. Zbog toga se dijakritički i posebni znakovi prikazuju pogrešno (npr. ? umjesto Š). Ovdje ih možete pretvoriti u UTF-8. Prije toga se za svaku datoteku izrađuje sigurnosna kopija s nastavkom <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Izvorno kodiranje',
        'CHARSET_BUTTON' => 'Pretvori datoteke u UTF-8 sada',
        'CHARSET_RESULT' => 'Pretvoreno datoteka: %d, pogrešaka: %d. Sigurnosne kopije (.bak) nalaze se uz izvornike.',
        'CHARSET_OK' => 'Sve su datoteke kodirane u UTF-8.',
        'CHARSET_MORE' => 'ostale datoteke',
    ],

    'BS' => [
        'HEADER' => 'Instalacija Liga Manager Online 4',
        'PROCEED' => 'Dalje',
        'SUCCESS' => 'Uspjeh',
        'ERROR' => 'Greška',
        'CHECK_AGAIN' => 'Testiraj ponovo',
        'PHP_ERROR_1' => 'Za instalaciju ovog LMO-a potreban je web-server s PHP-om <b>[MIN_PHP]</b> ili novijim.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Vaš web-server to trenutno ne podržava, vaša verzija PHP-a je: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Putanja nije ispravna!',
        'ERROR_CONFIRM' => 'Još uvijek postoje greške! LMO NEĆE raditi. Ipak nastaviti?',
        'STEP0' => 'Provjera sistema i postavljanje',
        'STEP0_DESCRIPTION' => 'Instalacioni program sam kreira potrebne foldere i konfiguracione fajlove (<code>cfg.txt</code> itd.), popunjava ih početnim vrijednostima i pokušava postaviti potrebna prava (CHMOD). FTP veza nije potrebna. Postojeće postavke se ne prepisuju; pri ažuriranju se samo dodaju one koje nedostaju.',
        'MODE_UPDATE' => 'Otkriveno ažuriranje: postavke već postoje. Postojeći fajlovi ostaju sačuvani, dodaju se samo fajlovi i postavke koji nedostaju.',
        'MODE_NEW' => 'Nova instalacija: svi folderi i konfiguracioni fajlovi kreiraju se s početnim vrijednostima.',
        'START' => 'Pokreni postavljanje',
        'ERROR_INSTALLED' => 'LMO je već instaliran, zato je instalacioni program zaključan. Izbrišite folder <code>install</code> sa servera ili mu postavite chmod 000.',
        'ERROR_PATH_INVALID' => 'Putanja nije važeća. Tamo se mora nalaziti LMO fajl <code>init.php</code>.',
        'ERROR_URL_INVALID' => 'URL nije važeći. Primjer: http://www.example.com/lmo',
        'STEP2' => 'Folderi i fajlovi',
        'STEP2_DESCRIPTION' => 'Rezultat postavljanja. Sve stavke trebaju biti zelene.',
        'ST_CREATED' => 'kreirano',
        'ST_MERGED' => 'dopunjeno',
        'ST_CHMOD' => 'prava postavljena',
        'ST_OK' => 'postoji',
        'RECHECK' => 'Provjeri ponovo',
        'STEP2_MANUAL' => '<p><strong>Crvene stavke:</strong> PHP tamo na vašem serveru ne smije pisati. Jednom postavite navedena prava (CHMOD) svojim FTP programom i zatim kliknite na <em>Provjeri ponovo</em>.</p>',
        'STEP3' => 'Kreiranje konfiguracionog fajla',
        'STEP3_PATH' => 'Ovdje unesite <strong>potpunu putanju</strong> do LMO-a',
        'STEP3_PATH_EXAMPLE' => 'Npr.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Putanja je ispravna!',
        'STEP3_PATH_WRONG' => 'Putanja nije ispravna!',
        'STEP3_URL' => 'Ovdje unesite <strong>apsolutni URL</strong> do LMO-a',
        'STEP3_URL_CORRECT' => ' Ako ovdje vidite sliku, URL je ispravan!',
        'STEP3_URL_EXAMPLE' => 'Npr.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Fajl <code>config/init-parameters.php</code> nije moguće otvoriti! Postavite prava na chmod 666 i <a href="#" onclick="location.reload();return false;">osvježite ovu stranicu</a> za ponovni pokušaj.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Konfiguraciju nije moguće sačuvati. Provjerite ima li fajl <code>config/init-parameters.php</code> prava 666 i <a href="#" onclick="location.reload();return false;">osvježite ovu stranicu</a> za ponovni pokušaj.',
        'STEP3_SUCCESS_INI_FILE' => 'Konfiguracija je uspješno sačuvana',
        'STEP4' => 'Instalacija uspješna',
        'STEP4_TEXT1' => 'Liga Manager Online 4 je instaliran!',
        'STEP4_TEXT2' => 'Ako je došlo do grešaka, ponovite instalaciju ili sami kreirajte fajl <code>config/init-parameters.php</code> uređivačem teksta (vidi pomoć) i postavite prava pisanja FTP programom.',
        'CLEAN_BUTTON' => 'Izbriši instalacioni folder sada',
        'CLEAN_OK' => 'Folder <code>install</code> je izbrisan. LMO je spreman za upotrebu.',
        'CLEAN_CHMOD' => 'Folder <code>install</code> nije bilo moguće izbrisati pa je umjesto toga zaključan s chmod 000. Izbrišite ga prvom prilikom putem FTP-a.',
        'CLEAN_FAIL' => 'Folder <code>install</code> nije bilo moguće izbrisati. Izbrišite ga sami putem FTP-a ili programa za upravljanje fajlovima.',
        'STEP4_TEXT3' => 'Sada obavezno izbrišite folder <code>install</code> sa servera ili mu postavite chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Link na <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Link na administraciju:</strong> <a href="%s">%s</a> <small>(Zadana prijava: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Link na pomoć:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Ugodnu zabavu!',
        'CHARSET_TITLE' => 'Kodiranje fajlova',
        'CHARSET_TEXT' => 'Sljedeći fajlovi (fajlovi liga, podaci prognoza, konfiguracija) nisu kodirani u UTF-8. Zbog toga se dijakritički i posebni znakovi prikazuju pogrešno (npr. ? umjesto Š). Ovdje ih možete pretvoriti u UTF-8. Prije toga se za svaki fajl pravi sigurnosna kopija s nastavkom <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Izvorno kodiranje',
        'CHARSET_BUTTON' => 'Pretvori fajlove u UTF-8 sada',
        'CHARSET_RESULT' => 'Pretvoreno fajlova: %d, grešaka: %d. Sigurnosne kopije (.bak) nalaze se uz originale.',
        'CHARSET_OK' => 'Svi fajlovi su kodirani u UTF-8.',
        'CHARSET_MORE' => 'ostali fajlovi',
    ],

    'SL' => [
        'HEADER' => 'Namestitev Liga Manager Online 4',
        'PROCEED' => 'Naprej',
        'SUCCESS' => 'Uspeh',
        'ERROR' => 'Napaka',
        'CHECK_AGAIN' => 'Preizkusi znova',
        'PHP_ERROR_1' => 'Za namestitev tega LMO je potreben spletni strežnik s PHP <b>[MIN_PHP]</b> ali novejšim.<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Vaš spletni strežnik tega trenutno ne podpira, vaša različica PHP je: <b>[IS_PHP]</b>',
        'ERROR_WRONG_PATH' => 'Pot ni pravilna!',
        'ERROR_CONFIRM' => 'Še vedno so prisotne napake! LMO NE bo deloval. Vseeno nadaljujem?',
        'STEP0' => 'Preverjanje sistema in nastavitev',
        'STEP0_DESCRIPTION' => 'Namestitveni program sam ustvari potrebne mape in konfiguracijske datoteke (<code>cfg.txt</code> itd.), jih napolni z začetnimi vrednostmi in poskusi nastaviti potrebne pravice (CHMOD). Povezava FTP ni potrebna. Obstoječe nastavitve se ne prepišejo; pri posodobitvi se dodajo samo manjkajoče.',
        'MODE_UPDATE' => 'Zaznana posodobitev: nastavitve že obstajajo. Obstoječe datoteke ostanejo ohranjene, dodajo se samo manjkajoče datoteke in nastavitve.',
        'MODE_NEW' => 'Nova namestitev: vse mape in konfiguracijske datoteke se ustvarijo z začetnimi vrednostmi.',
        'START' => 'Začni nastavitev',
        'ERROR_INSTALLED' => 'LMO je že nameščen, zato je namestitveni program zaklenjen. Izbrišite mapo <code>install</code> s strežnika ali ji nastavite chmod 000.',
        'ERROR_PATH_INVALID' => 'Pot ni veljavna. Tam mora biti datoteka <code>init.php</code> programa LMO.',
        'ERROR_URL_INVALID' => 'URL ni veljaven. Primer: http://www.example.com/lmo',
        'STEP2' => 'Mape in datoteke',
        'STEP2_DESCRIPTION' => 'Rezultat nastavitve. Vsi vnosi bi morali biti zeleni.',
        'ST_CREATED' => 'ustvarjeno',
        'ST_MERGED' => 'dopolnjeno',
        'ST_CHMOD' => 'pravice nastavljene',
        'ST_OK' => 'obstaja',
        'RECHECK' => 'Preveri znova',
        'STEP2_MANUAL' => '<p><strong>Rdeči vnosi:</strong> PHP na vašem strežniku tja ne sme pisati. Navedene pravice (CHMOD) enkrat nastavite s svojim programom FTP in nato kliknite <em>Preveri znova</em>.</p>',
        'STEP3' => 'Ustvarjanje konfiguracijske datoteke',
        'STEP3_PATH' => 'Tukaj vnesite <strong>celotno pot</strong> do LMO',
        'STEP3_PATH_EXAMPLE' => 'Npr.: <em><kbd>/home/www/htdocs/lmo</kbd></em>',
        'STEP3_PATH_CORRECT' => 'Pot je pravilna!',
        'STEP3_PATH_WRONG' => 'Pot ni pravilna!',
        'STEP3_URL' => 'Tukaj vnesite <strong>absolutni URL</strong> do LMO',
        'STEP3_URL_CORRECT' => ' Če tukaj vidite sliko, je URL pravilen!',
        'STEP3_URL_EXAMPLE' => 'Npr.: <em><kbd>http://www.example.com/lmo</kbd></em>',
        'STEP3_ERROR_INI_FILE_NOT_OPENABLE' => 'Datoteke <code>config/init-parameters.php</code> ni mogoče odpreti! Nastavite pravice na chmod 666 in <a href="#" onclick="location.reload();return false;">osvežite to stran</a>, da poskusite znova.',
        'STEP3_ERROR_INI_FILE_NOT_WRITEABLE' => 'Konfiguracije ni mogoče shraniti. Preverite, ali ima datoteka <code>config/init-parameters.php</code> pravice 666, in <a href="#" onclick="location.reload();return false;">osvežite to stran</a>, da poskusite znova.',
        'STEP3_SUCCESS_INI_FILE' => 'Konfiguracija je bila uspešno shranjena',
        'STEP4' => 'Namestitev uspešna',
        'STEP4_TEXT1' => 'Liga Manager Online 4 je nameščen!',
        'STEP4_TEXT2' => 'Če je prišlo do napak, ponovite namestitev ali sami ustvarite datoteko <code>config/init-parameters.php</code> z urejevalnikom besedil (glejte pomoč) in nastavite pravice za pisanje s programom FTP.',
        'CLEAN_BUTTON' => 'Izbriši namestitveno mapo zdaj',
        'CLEAN_OK' => 'Mapa <code>install</code> je bila izbrisana. LMO je pripravljen za uporabo.',
        'CLEAN_CHMOD' => 'Mape <code>install</code> ni bilo mogoče izbrisati, zato je bila zaklenjena s chmod 000. Ob priložnosti jo izbrišite prek FTP.',
        'CLEAN_FAIL' => 'Mape <code>install</code> ni bilo mogoče izbrisati. Izbrišite jo sami prek FTP ali upravitelja datotek.',
        'STEP4_TEXT3' => 'Zdaj obvezno izbrišite mapo <code>install</code> s strežnika ali ji nastavite chmod 000.',
        'STEP4_TEXT4' => '<ul class="attention">
            <li><strong>Povezava do <acronym title="Liga Manager Online">LMO</acronym>:</strong> <a href="%s">%s</a></li>
            <li><strong>Povezava do skrbniškega območja:</strong> <a href="%s">%s</a> <small>(Privzeta prijava: <kbd>admin</kbd> / <kbd>lmo</kbd>)</small></li>
            <li><strong>Povezava do pomoči:</strong> <a href="%s">%s</a></li>
            </ul>',
        'STEP4_TEXT5' => '<a href="https://paypal.me/LMOforum/"><input type="image" src="img/Spendacoffee.svg"></a>',
        'STEP4_TEXT6' => 'Veliko zabave!',
        'CHARSET_TITLE' => 'Kodiranje datotek',
        'CHARSET_TEXT' => 'Naslednje datoteke (datoteke lig, podatki napovedi, konfiguracija) niso kodirane v UTF-8. Zato so šumniki in posebni znaki prikazani napačno (npr. ? namesto Š). Tukaj jih lahko pretvorite v UTF-8. Pred tem se za vsako datoteko ustvari varnostna kopija s končnico <code>.bak</code>.',
        'CHARSET_SOURCE' => 'Izvirno kodiranje',
        'CHARSET_BUTTON' => 'Pretvori datoteke v UTF-8 zdaj',
        'CHARSET_RESULT' => 'Pretvorjenih datotek: %d, napak: %d. Varnostne kopije (.bak) so shranjene ob izvirnikih.',
        'CHARSET_OK' => 'Vse datoteke so kodirane v UTF-8.',
        'CHARSET_MORE' => 'druge datoteke',
    ],
];
/*    End of config area */

if (!empty($_GET['debug']) || !empty($_SESSION['debug'])) {
    $_SESSION['debug'] = true;
    @error_reporting(E_ALL);
    @ini_set('display_errors', 'On');
} else {
    @error_reporting(E_ERROR | E_PARSE);
    @ini_set('display_errors', 'Off');
}

$lmo_dir = dirname(__DIR__);
$lmo_dir_slash = str_replace('\\', '/', $lmo_dir);

/**
 * Kopiert die Vorlagen aus install/config und install/addon an ihren Platz im LMO-Verzeichnis, ohne FTP.
 * - fehlende Dateien werden aus der Vorlage angelegt (cfg.txt = Ausgangswerte),
 * - bei vorhandenen cfg.txt werden nur fehlende Einstellungen am Ende ergänzt (nichts wird überschrieben).
 * Rückgabe: array('relativer/pfad' => 'created'|'merged'|'ok'|'error')
 */
function lmo_install_templates($lmo_dir, $install_dir)
{
    $result = [];
    $skip = ['addon/tipp/lmo-tippauth.txt'];   // alte Tipperdatei, nicht mehr verwendet
    foreach (['config', 'addon'] as $top) {
        if (!is_dir($install_dir . '/' . $top)) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($install_dir . '/' . $top, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            if (!$f->isFile()) {
                continue;
            }
            $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($install_dir) + 1));
            if (in_array($rel, $skip, true)) {
                continue;
            }
            $target = $lmo_dir . '/' . $rel;
            if (!file_exists($target)) {
                if (!is_dir(dirname($target)) && !@mkdir(dirname($target), 0777, true)) {
                    $result[$rel] = 'error';
                    continue;
                }
                if ($rel === 'config/lmo-auth.php' && is_file($lmo_dir . '/lmo-auth.txt')) {
                    // alte Admin-Datei (LMO 3) in die neue, geschützte Datei übernehmen
                    $content = '<?php exit(); ?>' . "\n" . implode("\n", array_map('rtrim', file($lmo_dir . '/lmo-auth.txt'))) . "\n";
                    $ok = @file_put_contents($target, $content, LOCK_EX) !== false;
                } else {
                    $ok = @copy($f->getPathname(), $target);
                }
                if ($ok) {
                    @chmod($target, 0666);
                }
                $result[$rel] = $ok ? 'created' : 'error';
            } elseif (basename($rel) === 'cfg.txt') {
                $result[$rel] = lmo_install_merge_cfg($f->getPathname(), $target);
            } elseif ($rel === 'config/teams.php') {
                $result[$rel] = lmo_install_merge_teams($f->getPathname(), $target);
            }
        }
    }
    return $result;
}

/** Ergänzt in $target alle Einstellungen aus der Vorlage $template, die dort noch fehlen. */
function lmo_install_merge_cfg($template, $target)
{
    $have = [];
    $old = @file_get_contents($target);
    if ($old === false) {
        return 'error';
    }
    foreach (preg_split('/\r\n|\r|\n/', $old) as $line) {
        if (preg_match('/^\s*([A-Za-z0-9_]+)\s*=/', $line, $m)) {
            $have[$m[1]] = true;
        }
    }
    $add = '';
    foreach (preg_split('/\r\n|\r|\n/', (string)@file_get_contents($template)) as $line) {
        if (preg_match('/^\s*([A-Za-z0-9_]+)\s*=/', $line, $m) && !isset($have[$m[1]])) {
            $add .= $line . "\n";
        }
    }
    if ($add === '') {
        return 'ok';
    }
    if ($old !== '' && substr($old, -1) !== "\n") {
        $add = "\n" . $add;
    }
    if (!is_writable($target)) {
        @chmod($target, 0666);
    }
    return @file_put_contents($target, $add, FILE_APPEND | LOCK_EX) !== false ? 'merged' : 'error';
}

/**
 * Trägt in der Teamtabelle $target alle Teams aus der Vorlage $template nach, die dort noch fehlen.
 * Vorhandene Zeilen (auch selbst angepasste oder selbst aufgenommene Teams) werden nie verändert.
 * Ein Team gilt als vorhanden, wenn seine ID oder sein Langname (auch als Alias) schon in der Tabelle steht.
 */
function lmo_install_merge_teams($template, $target)
{
    $old = @file_get_contents($target);
    if ($old === false) {
        return 'error';
    }
    $norm = function ($name) {
        return mb_strtolower(preg_replace('/\s+/u', ' ', trim($name)), 'UTF-8');
    };
    $ids = [];
    $names = [];
    foreach (preg_split('/\r\n|\r|\n/', $old) as $line) {
        $r = explode(';', $line);
        if (count($r) < 4 || !ctype_digit($r[0])) {
            continue;
        }
        $ids[$r[0]] = true;
        $names[$norm($r[1])] = true;
        if (isset($r[4]) && $r[4] !== '') {
            foreach (explode('|', $r[4]) as $alias) {
                $names[$norm($alias)] = true;
            }
        }
    }
    $add = '';
    foreach (preg_split('/\r\n|\r|\n/', (string)@file_get_contents($template)) as $line) {
        $r = explode(';', $line);
        if (count($r) < 4 || !ctype_digit($r[0]) || isset($ids[$r[0]]) || isset($names[$norm($r[1])])) {
            continue;
        }
        $add .= $line . "\n";
    }
    if ($add === '') {
        return 'ok';
    }
    if ($old !== '' && substr($old, -1) !== "\n") {
        $add = "\n" . $add;
    }
    if (!is_writable($target)) {
        @chmod($target, 0666);
    }
    return @file_put_contents($target, $add, FILE_APPEND | LOCK_EX) !== false ? 'merged' : 'error';
}

/** Legt Verzeichnisse an und versucht, fehlende Schreibrechte zu setzen. Liefert die Liste fürs Prüfprotokoll. */
function lmo_install_prepare($lmo_dir, $filelist)
{
    $states = lmo_install_templates($lmo_dir, __DIR__);
    $rows = [];
    foreach ($filelist as $mode => $entries) {
        foreach ($entries as $entry) {
            if (strpos($entry, '*') !== false) {
                $files = glob($lmo_dir . '/' . $entry);
                $files = $files ? $files : [];
                $files = array_map(function ($p) use ($lmo_dir) { return substr($p, strlen($lmo_dir) + 1); }, $files);
            } else {
                $files = [$entry];
            }
            foreach ($files as $rel) {
                $path = $lmo_dir . '/' . $rel;
                $state = isset($states[$rel]) ? $states[$rel] : 'ok';
                if ($mode == 777 && !is_dir($path)) {
                    if (@mkdir($path, 0777, true)) {
                        @chmod($path, 0777);
                        $state = 'created';
                    }
                }
                if (file_exists($path) && !is_writable($path)) {
                    if (@chmod($path, $mode == 777 ? 0777 : 0666)) {
                        clearstatcache();
                        $state = is_writable($path) ? 'chmod' : 'error';
                    } else {
                        $state = 'error';
                    }
                }
                $rows[] = [$rel, $mode, file_exists($path) && is_writable($path) ? $state : 'error'];
            }
        }
    }
    return $rows;
}

/** Löscht den Ordner install (rekursiv). Rückgabe: 'deleted' | 'chmod' | 'failed' */
function lmo_install_remove_self($dir)
{
    $real = realpath($dir);
    if ($real === false || basename($real) !== 'install' || !is_file($real . '/install.php') || !is_file(dirname($real) . '/init.php')) {
        return 'failed';
    }
    @chmod($real, 0777);
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($it as $f) {
        if ($f->isDir() && !$f->isLink()) {
            @chmod($f->getPathname(), 0777);
            @rmdir($f->getPathname());
        } else {
            @unlink($f->getPathname());
        }
    }
    if (@rmdir($real)) {
        return 'deleted';
    }
    return @chmod($real, 0) ? 'chmod' : 'failed';
}

/**
 * Findet alle von Nutzern angelegten Textdateien, die kein gültiges UTF-8 enthalten:
 * Ligadateien (*.l98), Tippspiel-Daten, Konfigurationsdateien und die Benutzerdateien.
 *
 * @return array<int,string> Pfade relativ zum LMO-Verzeichnis
 */
function lmo_install_scan_charset($lmo_dir)
{
    // Ordner => erlaubte Endungen (null = alle Dateien außer .bak/.dummy/.htaccess)
    $targets = [
        'ligen' => ['l98'],
        'addon/tipp/tipps' => ['tip', 'tipp', 'aus', 'ein', 'txt'],
        'addon/spieler/stats' => null,
        'config' => ['txt', 'cfg', 'stats', 'generalcfg'],
    ];
    $files = ['config/lmo-auth.php', 'addon/tipp/lmo-tipperauth.php'];
    $found = [];
    foreach ($targets as $sub => $exts) {
        $dir = $lmo_dir . '/' . $sub;
        if (!is_dir($dir)) {
            continue;
        }
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            $ext = strtolower($f->getExtension());
            if (!$f->isFile() || $f->isLink() || $ext === 'bak' || $f->getFilename()[0] === '.') {
                continue;
            }
            if ($exts !== null && !in_array($ext, $exts, true)) {
                continue;
            }
            $files[] = substr($f->getPathname(), strlen($lmo_dir) + 1);
        }
    }
    foreach ($files as $rel) {
        $path = $lmo_dir . '/' . $rel;
        if (is_file($path) && !is_link($path)) {
            $c = @file_get_contents($path);
            if ($c !== false && !mb_check_encoding($c, 'UTF-8')) {
                $found[$rel] = $rel;
            }
        }
    }
    sort($found);
    return array_values($found);
}

/**
 * Wandelt eine Datei zeilenweise nach UTF-8 um: Gültige UTF-8-Zeilen bleiben unverändert (gemischte Dateien),
 * alle anderen werden aus $from gelesen. Vorher wird eine Sicherung <datei>.bak angelegt.
 */
function lmo_install_convert_file($path, $from)
{
    $c = @file_get_contents($path);
    if ($c === false || !@copy($path, $path . '.bak')) {
        return false;
    }
    $lines = explode("\n", $c);
    foreach ($lines as $k => $l) {
        if (!mb_check_encoding($l, 'UTF-8')) {
            $lines[$k] = mb_convert_encoding($l, 'UTF-8', $from);
        }
    }
    return file_put_contents($path, implode("\n", $lines), LOCK_EX) !== false;
}

$lmo_install_step = isset($_REQUEST['lmo_install_step']) ? (int)$_REQUEST['lmo_install_step'] : 0;
if (isset($_POST['check'])) {
    $lmo_install_step = 3;
}

$patherror = $urlerror = $installerror = '';
$rows = [];

// Sperre: Ist der LMO schon installiert, darf der Installer nur noch in der laufenden Installation (gleiche Sitzung)
// oder durch den eingeloggten Voll-Admin (Update) benutzt werden. Sonst könnte jeder per POST die Pfade überschreiben.
$installed = is_file($lmo_dir . '/config/init-parameters.php');
$is_admin = isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] == 2;
$cleanup_ok = isset($_POST['lmo_cleanup'], $_SESSION['lmo_cleanup_token']) && is_string($_POST['lmo_cleanup'])
    && hash_equals($_SESSION['lmo_cleanup_token'], $_POST['lmo_cleanup']);
$charset_ok = isset($_POST['lmo_charset'], $_SESSION['lmo_charset_token']) && is_string($_POST['lmo_charset'])
    && hash_equals($_SESSION['lmo_charset_token'], $_POST['lmo_charset']);
if ($installed && empty($_SESSION['lmo_install_run']) && !$is_admin && !$cleanup_ok && !$charset_ok) {
    http_response_code(403);
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . $lang[$userlang]['HEADER'] . '</title></head><body><h1>' . $lang[$userlang]['HEADER'] . '</h1><p style="color:#a00">' . $lang[$userlang]['ERROR_INSTALLED'] . '</p></body></html>';
    exit();
}
if ($cleanup_ok) {
    unset($_SESSION['lmo_cleanup_token']);
    $cleanup_result = lmo_install_remove_self(__DIR__);
    $lmo_install_step = 5;
} else {
    $_SESSION['lmo_install_run'] = true;
}

// Ligadateien nach UTF-8 umwandeln (nur nach Bestätigung, mit Sicherung)
$charset_sources = ['Windows-1252', 'Windows-1250', 'ISO-8859-1', 'ISO-8859-2', 'Windows-1251'];
$charset_result = '';
if ($charset_ok) {
    $from = isset($_POST['charset_from']) && in_array($_POST['charset_from'], $charset_sources, true) ? $_POST['charset_from'] : 'Windows-1252';
    $ok = $bad = 0;
    foreach (lmo_install_scan_charset($lmo_dir) as $rel) {
        if (lmo_install_convert_file($lmo_dir . '/' . $rel, $from)) {
            $ok++;
        } else {
            $bad++;
        }
    }
    $charset_result = sprintf($lang[$userlang]['CHARSET_RESULT'], $ok, $bad);
    $lmo_install_step = 4;
}

// Determine HTTP / HTTPS
if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off' or (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) {
    $protocol = 'https:';
} else {
    $protocol = 'http:';
}

$path = $lmo_dir_slash;
if (strpos(dirname($_SERVER['SCRIPT_NAME']), '/install') !== false) {
    $url = $protocol . '//' . $_SERVER['HTTP_HOST'] . dirname(dirname($_SERVER['SCRIPT_NAME']));
} else {
    $url = $protocol . '//' . $_SERVER['HTTP_HOST'] . dirname(($_SERVER['SCRIPT_NAME']));
}
$url = rtrim(str_replace('\\', '/', $url), '/');

// Vorhandene Einstellungen (Update): Pfad und URL aus config/init-parameters.php vorbelegen
$is_update = $installed || is_file($lmo_dir . '/config/cfg.txt') || is_file($lmo_dir . '/lmo-auth.txt');
if ($installed) {
    $ini = (string)@file_get_contents($lmo_dir . '/config/init-parameters.php');
    if (preg_match('/\$lmo_dateipfad\s*=\s*([\'"])(.*?)\1\s*;/', $ini, $m) && $m[2] !== '' && is_file($m[2] . '/init.php')) {
        $path = rtrim(str_replace('\\', '/', $m[2]), '/');
    }
    if (preg_match('/\$lmo_url\s*=\s*([\'"])(https?:\/\/[^\'"\s]+)\1\s*;/i', $ini, $m)) {
        $url = rtrim($m[2], '/');
    }
}

if ($lmo_install_step == 1) {
    // Verzeichnisse und Konfigurationsdateien anlegen, Rechte prüfen/setzen
    $rows = lmo_install_prepare($lmo_dir, $filelist);
    $lmo_install_step = 2;
}

if ($lmo_install_step == 3 || ($lmo_install_step == 4 && isset($_POST['path']))) {
    $was_step4 = ($lmo_install_step == 4);
    $path = isset($_POST['path']) ? rtrim(str_replace('\\', '/', trim($_POST['path'])), '/') : $path;
    $url = isset($_POST['url']) ? rtrim(trim($_POST['url']), '/') : $url;

    $_SESSION['url1'] = $url;

    $path_ok = $path !== '' && preg_match('/^[^\x00-\x1f\'"]+$/', $path) === 1 && is_file($path . '/init.php');
    $url_ok = preg_match('/^https?:\/\/[^\s\'"<>]+$/i', $url) === 1 && filter_var($url, FILTER_VALIDATE_URL) !== false;
    if (!$path_ok) {
        $installerror .= '<p class="error"><img src="img/wrong.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . $lang[$userlang]['ERROR_PATH_INVALID'] . '</p>';
    } elseif (!$url_ok) {
        $installerror .= '<p class="error"><img src="img/wrong.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . $lang[$userlang]['ERROR_URL_INVALID'] . '</p>';
    } else {
        $filename = $path . '/config/init-parameters.php';
        $somecontent = "<?php \n\t\$lmo_dateipfad=" . var_export($path, true) . "; //Dateipfad zum LMO\n\t\$lmo_url=" . var_export($url, true) . "; //abolute URL zum LMO\n?>";
        if (@file_put_contents($filename, $somecontent, LOCK_EX) === false) {
            $installerror .= '<p class="error"><img src="img/wrong.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . $lang[$userlang]['STEP3_ERROR_INI_FILE_NOT_WRITEABLE'] . '</p>';
        } else {
            @chmod($filename, 0666);
            $installerror .= '<p><em><img src="img/right.svg" border="0" height="20" alt="' . $lang[$userlang]['SUCCESS'] . '"> ' . $lang[$userlang]['STEP3_SUCCESS_INI_FILE'] . '</em></p>';
        }
    }
    if ($was_step4) {
        $lmo_install_step = (strpos($installerror, 'class="error"') !== false) ? 3 : 4;
    }
}

?>
<!DOCTYPE html>
<html lang="<?php echo strtolower($userlang);?>">
    <head>
        <title><?php echo $lang[$userlang]['HEADER'];?></title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <style type="text/css">
            @media all {
                body         {    max-width:60em;margin: 0.5em auto;padding:0 0.9em;font-size:85%;background-color: #ffffff;color: #000000;font-family:Tahoma, Verdana, sans-serif;border:1px solid #999;-moz-border-radius:8px;}
                acronym    {    cursor:help;border-bottom:1px dotted;}
                table        {    margin:auto;}
                em             {    font-style:normal;font-weight:bold;color:#080;}
                img            {    border:0;}
                ul             {    margin:2em 0;padding:0.2em;font-weight:bold;list-style-type: none;background:#009;border:2px solid #fcfcff;color:#fcfcff;}
                li             {    padding:0;margin:0.5em 0;}
                dd             {    margin: 0.5em 3em;}
                dt             {    padding:0.1em 1em;line-height:135%;font-weight:bold;background-color:#009;color:#fcfcff;}
                ul a,dt a{    color:#fcfcff;}
                dl             {    border:1px solid #aca;background:#e0e7ff;padding:0.4em;}
                strong     {    color:#fa6;}
                h1, h2     {    font-family:"Trebuchet MS", Georgia, sans-serif;}
                h1             {    font-size:135%;text-align:center;}
                h2             {    font-size:115%;}
                p                {    margin:0.3em;}
                .error     {    border:1px solid #d99;background:#ffe7e0;padding:0.4em;}
                .foot        {    text-align:left;margin-top:1em;font-size:85%;}
                .flag { float:right; margin:0.5em; }
                .flag a { display: block;    /*width: 100%;*/}
                .w3cbutton3 {    float:right; margin:0.5em;    border: 1px solid #999;    font-family: helvetica,arial,sans-serif;    font-size: 70%;    font-weight: bold;}
                .w3cbutton3 a {    display: block;    /*width: 100%;*/}
                .w3cbutton3 a:link,
                .w3cbutton3 a:visited,
                .w3cbutton3 a:hover {     background-color: #fc6;    color: #000;    text-decoration: none;}
                .w3cbutton3 span.w3c {    padding: 0 0.4em;    background-color: #fff;    color: #0c479d;}

                /* Darstellung auf kleinen Bildschirmen */
                * {box-sizing:border-box;}
                table {width:100%;}
                input[type=text] {width:100%;max-width:40em;}
                dd {margin:0.5em 1em;overflow-wrap:anywhere;}
                .foot {overflow:hidden;}
                .foot > div:last-child {clear:both;}

                /*CSS3-values*/
                dl, .error {-moz-border-radius:8px;-webkit-border-radius:8px;border-radius:8px;}
            }
            /* Fußzeile auf schmalen Bildschirmen: Flaggen ab links oben, Copyright darunter */
            @media (max-width:50em) {
                .foot {display:flex;flex-flow:row-reverse wrap-reverse;justify-content:flex-end;align-items:center;}
                .foot .copy {order:-1;flex:0 0 100%;margin:0.5em;}
            }
        </style>
    </head>
    <body>
    <h1><?php echo $lang[$userlang]['HEADER'];?></h1><?php

if ($lmo_install_step == 0) {
    $php_ok = !version_compare(PHP_VERSION, $min_php_version, '<');?>
    <h2><?php echo $lang[$userlang]['STEP0'];?></h2>
    <table>
        <tr>
            <td><?php echo $lang[$userlang]['STEP0_DESCRIPTION'];?></td>
        </tr>
        <tr>
            <td><p><em><?php echo $lang[$userlang][$is_update ? 'MODE_UPDATE' : 'MODE_NEW'];?></em></p></td>
        </tr>
        <tr>
            <td>
                <dl>
                    <dt>PHP &ge; <?php echo $min_php_version; ?></dt>
                    <dd><?php
    if ($php_ok) {
        echo '<img src="img/right.svg" border="0" height="20" alt="' . $lang[$userlang]['SUCCESS'] . '"> PHP: ' . PHP_VERSION;
    } else {
        echo '<img src="img/wrong.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . str_replace(['[MIN_PHP]', '[IS_PHP]'], [$min_php_version, PHP_VERSION], $lang[$userlang]['PHP_ERROR_1']);
    }?></dd>
<?php if ($php_ok) { ?>
                    <dt>
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post">
                            <input type="hidden" name="lmo_install_step" value="1">
                            <input type="submit" value="<?php echo $lang[$userlang]['START'];?>">
                        </form>
                    </dt>
<?php } ?>
                </dl>
            </td>
        </tr>
    </table><?php
}

if ($lmo_install_step == 2) {
    $error = 0;
    $labels = ['created' => $lang[$userlang]['ST_CREATED'], 'merged' => $lang[$userlang]['ST_MERGED'], 'chmod' => $lang[$userlang]['ST_CHMOD'], 'ok' => $lang[$userlang]['ST_OK'], 'error' => ''];?>
    <h2><?php echo $lang[$userlang]['STEP2'];?></h2>
    <table>
        <tr>
            <td><?php echo $lang[$userlang]['STEP2_DESCRIPTION'];?></td>
        </tr>
        <tr>
            <td>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post" onSubmit="return check();">
                    <dl><?php
    $last = 0;
    foreach ($rows as $row) {
        list($rel, $mode, $state) = $row;
        if ($mode != $last) {
            echo '<dt>chmod ' . $mode . '</dt>';
            $last = $mode;
        }
        if ($state == 'error') {
            $error++;
            echo "\n                        <dd><img src='img/wrong.svg' border='0' height='20' alt='" . $lang[$userlang]['ERROR'] . "'> " . htmlspecialchars($rel) . ' <small>(' . $mode . ')</small></dd>';
        } else {
            echo "\n                        <dd><img src='img/right.svg' border='0' height='20' alt='" . $lang[$userlang]['SUCCESS'] . "'> " . htmlspecialchars($rel) . ' <small>(' . $mode . ($state != 'ok' ? ', ' . $labels[$state] : '') . ')</small></dd>';
        }
    }
    if ($error > 0) {
        echo '<dt>' . $lang[$userlang]['ERROR'] . '</dt><dd>' . $lang[$userlang]['STEP2_MANUAL'] . '</dd>';
    }?>

                        <dt>
                            <input type="hidden" name="lmo_install_step" value="3">
                            <input type="submit" value="<?php echo $lang[$userlang]['PROCEED'];?>">
                            <button type="submit" name="lmo_install_step" value="1" onclick="this.form.onsubmit=null;"><?php echo $lang[$userlang]['RECHECK'];?></button>
                        </dt>
                    </dl>
                </form>
                <script type="text/javascript">
                function check() {
                    if (<?php echo (int)$error?> > 0) {
                        return confirm("<?php echo $lang[$userlang]['ERROR_CONFIRM'];?>");
                    }
                    return true;
                }
                </script>
            </td>
        </tr>
    </table><?php
}

if ($lmo_install_step == 3) {?>
    <h2><?php echo $lang[$userlang]['STEP3'];?></h2>
    <table>
        <tr>
            <td>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post">
                    <dl>
                        <dt><?php echo $lang[$userlang]['STEP3_PATH'];?></dt>
                        <dd>
                            <a href="#" onclick="document.getElementsByName('path')[0].value='<?php echo addslashes($lmo_dir_slash);?>';return false;"><em>[Auto]</em></a>
                            <input name="path" type="text" size="55" value="<?php echo htmlspecialchars($path)?>"> <?php echo $lang[$userlang]['STEP3_PATH_EXAMPLE'];?>
                        </dd>
                        <dd><?php
                            if (is_file($path . '/init.php')) {
                                echo '<img src="img/right.svg" border="0" height="20" alt="' . $lang[$userlang]['SUCCESS'] . '"> ' . $lang[$userlang]['STEP3_PATH_CORRECT'];
                            } else {
                                echo '<img src="img/wrong.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . $lang[$userlang]['STEP3_PATH_WRONG'];
                            }?>
                        </dd>
                        <dt><?php echo $lang[$userlang]['STEP3_URL'];?></dt>
                        <dd>
                            <a href="#" onclick="document.getElementsByName('url')[0].value='<?php echo addslashes($url)?>';return false;"><em>[Auto]</em></a>
                            <input name="url" type="text" size="55" value="<?php echo htmlspecialchars($url)?>"> <?php echo $lang[$userlang]['STEP3_URL_EXAMPLE'];?>
                        </dd>
                        <dd><?php
                            echo '<img src="' . htmlspecialchars($url) . '/img/right.svg" border="0" height="20" alt="' . $lang[$userlang]['ERROR'] . '"> ' . $lang[$userlang]['STEP3_URL_CORRECT'];
    ?>
                        </dd>
                        <dd><?php echo $installerror; ?></dd>
                        <dt>
                            <input type="hidden" name="lmo_install_step" value="4">
                            <input type="submit" name="check" value="<?php echo $lang[$userlang]['CHECK_AGAIN'];?>">
                            <input type="submit" value="<?php echo $lang[$userlang]['PROCEED'];?>">
                        </dt>
                    </dl>
                </form>
            </td>
        </tr>
    </table><?php
}

if ($lmo_install_step == 4) {
    // Installation abgeschlossen: ab jetzt ist der Installer für fremde Aufrufe gesperrt
    unset($_SESSION['lmo_install_run']);
    $_SESSION['lmo_cleanup_token'] = bin2hex(random_bytes(16));
    $u = isset($_SESSION['url1']) ? htmlspecialchars($_SESSION['url1']) : '';?>
    <h2><?php echo $lang[$userlang]['STEP4'];?></h2>
    <?php
    $charset_files = lmo_install_scan_charset($lmo_dir);
    if ($charset_result !== '') {?>
    <p><em><?php echo htmlspecialchars($charset_result);?></em></p><?php
    }
    if ($charset_files) {
        $_SESSION['lmo_charset_token'] = bin2hex(random_bytes(16));?>
    <dl>
        <dt><?php echo $lang[$userlang]['CHARSET_TITLE'];?></dt>
        <dd><?php echo $lang[$userlang]['CHARSET_TEXT'];?></dd>
        <dd><ul style="font-weight:normal;font-size:90%;margin:0.5em 0"><?php
        foreach (array_slice($charset_files, 0, 15) as $cf) {
            echo '<li>' . htmlspecialchars($cf) . '</li>';
        }
        if (count($charset_files) > 15) {
            echo '<li>… ' . (count($charset_files) - 15) . ' ' . $lang[$userlang]['CHARSET_MORE'] . '</li>';
        }?></ul>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post">
                <input type="hidden" name="lmo_charset" value="<?php echo htmlspecialchars($_SESSION['lmo_charset_token']);?>">
                <input type="hidden" name="lmo_install_step" value="4">
                <label><?php echo $lang[$userlang]['CHARSET_SOURCE'];?>:
                    <select name="charset_from"><?php
        foreach ($charset_sources as $cs) {
            echo '<option>' . $cs . '</option>';
        }?></select></label>
                <input type="submit" value="<?php echo $lang[$userlang]['CHARSET_BUTTON'];?>">
            </form></dd>
    </dl><?php
    }?>
    <dl>
        <dt><?php echo $lang[$userlang]['STEP4_TEXT1'];?></dt>
        <dd><?php echo $lang[$userlang]['STEP4_TEXT2'];?></dd>
        <dd class="error"><?php echo $lang[$userlang]['STEP4_TEXT3'];?>
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="post" style="margin-top:0.5em">
                <input type="hidden" name="lmo_cleanup" value="<?php echo htmlspecialchars($_SESSION['lmo_cleanup_token']);?>">
                <input type="submit" value="<?php echo $lang[$userlang]['CLEAN_BUTTON'];?>">
            </form></dd>
        <dd><?php echo sprintf($lang[$userlang]['STEP4_TEXT4'], $u . '/lmo.php', $u . '/lmo.php', $u . '/lmoadmin.php', $u . '/lmoadmin.php', 'https://liga-manager-online.github.io/', 'https://liga-manager-online.github.io/'); ?></dd>
        <dd class="error"><?php echo $lang[$userlang]['STEP4_TEXT5'];?></dd>
        <dt><?php echo $lang[$userlang]['STEP4_TEXT6'];?></dt>
    </dl><?php
}?>

<?php
if ($lmo_install_step == 5) {
    $keys = ['deleted' => 'CLEAN_OK', 'chmod' => 'CLEAN_CHMOD', 'failed' => 'CLEAN_FAIL'];?>
    <h2><?php echo $lang[$userlang]['STEP4'];?></h2>
    <p class="<?php echo $cleanup_result == 'deleted' ? '' : 'error';?>"><?php echo $lang[$userlang][$keys[$cleanup_result]];?></p>
    <p><a href="<?php echo htmlspecialchars(isset($_SESSION['url1']) ? $_SESSION['url1'] : '..');?>/lmoadmin.php">lmoadmin.php</a></p><?php
}?>

    <div class="foot">

    <div class="w3cbutton3">
        <a href="http://validator.w3.org/check/referer"><span class="w3c">W3C</span>
        <span class="spec">HTML 5</span></a></div>
        <div class="w3cbutton3">
        <a href=" http://jigsaw.w3.org/css-validator/check/referer"><span class="w3c">W3C</span>
        <span class="spec">CSS 2.1</span></a></div>
<?php
// Die Flaggen stehen rechtsbündig (float), deshalb in umgekehrter Reihenfolge
foreach (array_reverse($install_languages, true) as $code => $name) {?>
        <div class="flag">
        <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>?userlang=<?php echo $code;?>"><img src="<?php echo htmlspecialchars($url);?>/img/<?php echo $name;?>.svg" title="<?php echo $name;?>" alt="<?php echo $code;?>" height="14"></a>
        </div>
<?php
}?>
        <div class="w3cbutton3">
        <a href="<?php echo $_SERVER['PHP_SELF'];?>"><span class="w3c">RE</span>
        <span class="spec">START</span></a></div>
        <span class="copy">© René Marth/LMO Group<br>
         <a href="https://www.liga-manager-online.org/lmo/" target="_blank" rel="noopener">Henshingly</a></span>
    </div>
    </body>
</html>
