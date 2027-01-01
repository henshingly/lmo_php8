<?php
/** Liga Manager Online 4
  *
  * https://github.com/liga-manager-online/lmo_core/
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
  */

if (!file_exists(dirname(__FILE__) . '/config/init-parameters.php') || isset($_POST['lmo_install_step'])) {
    include(dirname(__FILE__) . '/install/install.php');
} else {
    define('LMO_AUTH', 1);
    require(__DIR__ . '/init.php');
    $subdir = '';
    if (!isset($_SESSION['lmouserok'])) {
        $_SESSION['lmouserok'] = 0;
    }
    if (!isset($_SESSION['lmousername'])) {
        $_SESSION['lmousername'] = '';
    }
    if (!isset($_SESSION['lmouserpass'])) {
        $_SESSION['lmouserpass'] = '';
    }
    if (!isset($_SESSION['lmouserfile'])) {
        $_SESSION['lmouserfile'] = '';
    }
    if (!isset($_SESSION['lmouserokerweitert'])) {
        $_SESSION['lmouserokerweitert'] = 0;
    }

    $todo = isset($_REQUEST['todo']) ? $_REQUEST['todo'] : '';
    $st = isset($_REQUEST['st']) ? $_REQUEST['st'] : null;
    if ($todo == 'logout') {
        $_SESSION['lmouserok'] = 0;
        $_SESSION['lmouserpass'] = '';
    }
    // Ausgabe puffern: Der Login (Session-ID erneuern, Cookie) läuft erst nach dem HTML-Kopf, die Header dürfen bis dahin nicht gesendet sein
    ob_start();
    ?>
<!DOCTYPE html>
<html lang="<?php echo $text[798]; ?>">
<head>
<title>LMO Admin</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
  <link type="text/css" rel="stylesheet" href="<?php echo URL_TO_LMO; ?>/lmo-style-nc.php">
  <style type="text/css">@import url("<?php echo URL_TO_LMO; ?>/lmo-style.php");</style>
  <style type="text/css">.lmo-admin-scroll { max-width: 100%; overflow-x: auto; }</style>
</head>
<body class="lmo-page">
<div align="center" class="lmo-admin-scroll">
<?php
        $action = 'admin';
    $array = [];
    require(PATH_TO_LMO . '/lmo-adminauth.php');
    if (isset($_SESSION['lmouserok']) && $_SESSION['lmouserok'] > 0) {
        $file = !empty($_REQUEST['file']) ? $_REQUEST['file'] : '';
        if (!empty($file) && ($todo == 'open' || $todo == '')) {
            $todo = 'edit';
        }
        if ((!empty($file) && check_hilfsadmin($file)) || empty($file)) {
            require(PATH_TO_LMO . '/lmo-adminmain.php');
        }
    }
    ?>
</div>
</body>
</html><?php
}
?>
