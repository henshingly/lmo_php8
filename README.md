[![LMO für PHP 8](https://www.liga-manager-online.org/forum_files/md/logo.svg)](https://www.liga-manager-online.org/forum)  
[![GitHub release](https://img.shields.io/github/release/liga-manager-online/lmo_core?include_prereleases=&sort=semver&color=blue)](https://github.com/liga-manager-online/lmo_core/releases/)
[![commits](https://img.shields.io/github/commits-since/liga-manager-online/lmo_core/latest)](https://github.com/liga-manager-online/lmo_core/commits/main/)
[![download-badge](https://img.shields.io/github/downloads/liga-manager-online/lmo_core/total.svg?style=flat-square "Download status")](https://github.com/liga-manager-online/lmo_core/releases/latest "Download status")
[![discussion](https://img.shields.io/github/discussions/liga-manager-online/lmo_core)](https://github.com/liga-manager-online/lmo_core/discussions)
[![issues](https://img.shields.io/github/issues/liga-manager-online/lmo_core)](https://github.com/liga-manager-online/lmo_core/issues)
[![Message](https://img.shields.io/badge/CHANGELOG-blue)](https://github.com/liga-manager-online/lmo_core/blob/main/changelog.md)
[![Donate](https://img.shields.io/badge/-Buy%20me%20a%20coffee-brown.svg)](https://paypal.me/LMOforum)
# (ENGLISH) Making Liga Manager Online (LMO) fit for PHP 8
The aim of this project is to work together to ensure that the popular open-source league management system Liga Manager Online (LMO) runs fully on PHP 8.  
After the original project on the old website (<a target="_blank" href="https://www.liga-manager-online.de/">www.liga-manager-online.de</a>) was officially discontinued, the PHP script is now actively continued as a free, ad-free open-source project. The new central point of contact – including current downloads, documentation, the forum and the new generation LMOnext – can be found here:  
<a target="_blank" href="https://www.liga-manager-online.org/lmo/">https://www.liga-manager-online.org/lmo/</a>  
Here we work together to modernize the code for modern server environments, fix compatibility problems and keep the system running in the long term. Any help with testing and development is welcome!
## Description of the LMO
With this script you can offer your visitors a great results service for your favorite leagues. The best part is that all league management takes place directly on the server. So all you have to worry about is the results and your visitors will immediately receive the latest tables, statistics and more. This is really super convenient because it means you no longer have to deal with third-party software and also saves a lot of time that you would otherwise have to spend on exports and uploads.

Currently supported languages, also for the installation (_sorted alphabetically_)
- [![Bosnian](https://www.liga-manager-online.org/forum_files/md/Bosanski.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Bosanski) Bosnian
- [![Croatian](https://www.liga-manager-online.org/forum_files/md/Hrvatski.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Hrvatski) Croatian
- [![Czech](https://www.liga-manager-online.org/forum_files/md/Cestina.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Cestina) Czech
- [![Dutch](https://www.liga-manager-online.org/forum_files/md/Nederlands.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Nederlands) Dutch (also [help files](https://liga-manager-online.github.io/))
- [![English](https://www.liga-manager-online.org/forum_files/md/English.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=English) English (also [help files](https://liga-manager-online.github.io/))
- [![French](https://www.liga-manager-online.org/forum_files/md/Francais.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Francais) French (also [help files](https://liga-manager-online.github.io/))
- [![German](https://www.liga-manager-online.org/forum_files/md/Deutsch.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Deutsch) German (also [help files](https://liga-manager-online.github.io/))
- [![Hungarian](https://www.liga-manager-online.org/forum_files/md/Magyar.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Magyar) Hungarian
- [![Italian](https://www.liga-manager-online.org/forum_files/md/Italiano.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Italiano) Italian
- [![Norwegian](https://www.liga-manager-online.org/forum_files/md/Norsk.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Norsk) Norwegian
- [![Portuguese](https://www.liga-manager-online.org/forum_files/md/Portugues.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Portugues) Portuguese
- [![Romanian](https://www.liga-manager-online.org/forum_files/md/Romanian.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Romanian) Romanian
- [![Slovenian](https://www.liga-manager-online.org/forum_files/md/Slovenskega.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Slovenskega) Slovenian
- [![Spanish](https://www.liga-manager-online.org/forum_files/md/Espanol.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Espanol) Spanish (also [help files](https://liga-manager-online.github.io/))

### System requirement
> [!IMPORTANT]
> Web server with at least PHP 8.2 - maximum PHP 8.6

> [!NOTE]
> Tested under PHP 8.6. No errors were found, but that does not mean there are none. Please report errors in the forum or in the GitHub repository. Thank you!

> [!NOTE]
> PHP extensions: `mbstring`, `session` and `json` are required. Optional: `zip` (download of all leagues, zip attachments in e-mails) and `openssl` (SMTP with TLS/SSL). Add-ons may need more, see their READMEs.

> [!NOTE]
This LMO version is still a beta version. Please note this. Before copying over an existing LMO, make a backup first! For an update, upload the **complete new LMO including the `install` folder** and run the update installation (`install/install.php`, started automatically when you open the admin area). It is required for every update.

As Joker has now removed the forum from the LMO project page (due to the General Data Protection Regulation, GDPR), I am offering a support forum for this LMO on my website (https://www.liga-manager-online.org/forum/).  
Joker has not only removed the forum software, but also the entire content of the website. He has also stated that the “**Liga Manager Online**” project has come to an end.  
However, I do not want this online management tool to be forgotten, or simply to no longer be supported by current web servers.  
That is why the **LMO** is still available [here](https://www.liga-manager-online.org/lmo/) for download and updates.

--------------------------------------------------------------------------------------------------------
# (DEUTSCH) Liga Manager Online (LMO) fit für PHP 8 machen
Ziel dieses Projekts ist es, gemeinsam die volle Lauffähigkeit der beliebten Open-Source-Ligaverwaltung Liga Manager Online (LMO) unter PHP 8 sicherzustellen.  
Nachdem das ursprüngliche Projekt auf der alten Webseite (<a target="_blank" href="https://www.liga-manager-online.de/">www.liga-manager-online.de</a>) offiziell eingestellt wurde, wird das PHP Script inzwischen aktiv als kostenloses, werbefreies Open-Source-Projekt weitergeführt. Die neue zentrale Anlaufstelle – inklusive aktueller Downloads, Dokumentation, Forum und der neuen Generation LMOnext – findest du hier:  
<a target="_blank" href="https://www.liga-manager-online.org/lmo/">https://www.liga-manager-online.org/lmo/</a>  
Hier arbeiten wir zusammen daran, den Code für moderne Serverumgebungen zu modernisieren, Kompatibilitätsprobleme zu beheben und das System langfristig lauffähig zu halten. Jede Unterstützung beim Testen und Entwickeln ist willkommen!
## Beschreibung des LMO's
Mit diesem Skript kannst du deinen Besuchern einen tollen Ergebnisdienst über deine Lieblingsligen anbieten. Das Beste daran ist, dass die gesamte Verwaltung der Ligen direkt auf dem Server abläuft. Du musst dich also nur noch um die Ergebnisse kümmern und deine Besucher erhalten sofort die aktuellen Tabellen, Statistiken und mehr. Das ist wirklich super praktisch, denn so musst du dich nicht mehr mit Fremdsoftware befassen und sparst dir auch noch viel Zeit, die du sonst für Exporte und Uploads aufwenden müsstest.

Momentan unterstützte Sprachen, auch für die Installation (_alphabetisch sortiert_)
- [![Bosnian](https://www.liga-manager-online.org/forum_files/md/Bosanski.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Bosanski) Bosnisch
- [![German](https://www.liga-manager-online.org/forum_files/md/Deutsch.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Deutsch) Deutsch (auch [Hilfedateien](https://liga-manager-online.github.io/))
- [![English](https://www.liga-manager-online.org/forum_files/md/English.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=English) Englisch (auch [Hilfedateien](https://liga-manager-online.github.io/))
- [![French](https://www.liga-manager-online.org/forum_files/md/Francais.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Francais) Französisch (auch [Hilfedateien](https://liga-manager-online.github.io/))
- [![Italian](https://www.liga-manager-online.org/forum_files/md/Italiano.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Italiano) Italienisch
- [![Croatian](https://www.liga-manager-online.org/forum_files/md/Hrvatski.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Hrvatski) Kroatisch
- [![Dutch](https://www.liga-manager-online.org/forum_files/md/Nederlands.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Nederlands) Niederländisch (auch [Hilfedateien](https://liga-manager-online.github.io/))
- [![Norwegian](https://www.liga-manager-online.org/forum_files/md/Norsk.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Norsk) Norwegisch
- [![Portuguese](https://www.liga-manager-online.org/forum_files/md/Portugues.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Portugues) Portugiesisch
- [![Romanian](https://www.liga-manager-online.org/forum_files/md/Romanian.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Romanian) Rumänisch
- [![Slovenian](https://www.liga-manager-online.org/forum_files/md/Slovenskega.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Slovenskega) Slowenisch
- [![Spanish](https://www.liga-manager-online.org/forum_files/md/Espanol.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Espanol) Spanisch (auch [Hilfedateien](https://liga-manager-online.github.io/))
- [![Czech](https://www.liga-manager-online.org/forum_files/md/Cestina.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Cestina) Tschechisch
- [![Hungarian](https://www.liga-manager-online.org/forum_files/md/Magyar.svg)](https://www.liga-manager-online.org/test/lmo_git/lmo.php?file=1l_2023-24.l98&lmouserlang=Magyar) Ungarisch

### Systemvoraussetzung
> [!IMPORTANT]
> Webserver mit mindestens PHP 8.2  -  maximal PHP 8.6

> [!NOTE]
> Getestet unter PHP 8.6. Es wurden keine Fehler gefunden, was aber nicht heißt, dass keine Fehler vorhanden sind. Fehler bitte im Forum oder in der GitHub-Repository melden/posten. Danke!

> [!NOTE]
> PHP-Erweiterungen: `mbstring`, `session` und `json` sind nötig. Optional: `zip` (Download aller Ligen, Zip-Anhänge im Mailversand) und `openssl` (SMTP mit TLS/SSL). Addons können weitere brauchen, siehe deren README.

> [!NOTE]
Bei dieser LMO Version handelt es sich immer noch um eine Beta Version. Beachte das bitte. Vor dem Drüberkopieren über einen vorhandenen LMO mache zuerst eine Sicherung! Für ein Update lädst du den **kompletten neuen LMO einschließlich des Ordners `install`** hoch und führst die Update-Installation (`install/install.php`, wird beim Aufruf des Adminbereichs automatisch angeboten) durch. Sie ist bei jedem Update erforderlich.

Da Joker das Forum nun von der LMO-Projektseite entfernt hat (aufgrund der Datenschutz-Grundverordnung, DSGVO), biete ich auf meiner Website (https://www.liga-manager-online.org/forum/) ein Support-Forum für dieses LMO an.  
Joker hat ja nun nicht nur die Forensoftware entfernt, sondern auch den gesamten Inhalt der Website. Außerdem hat er erklärt, dass das Projekt „**Liga Manager Online**“ beendet sei.  
Ich möchte jedoch nicht, dass dieses Online-Management-Tool in Vergessenheit gerät, oder einfach nicht mehr von den aktuellen Webservern unterstützt wird.  
Deshalb steht der **LMO** weiterhin [hier](https://www.liga-manager-online.org/lmo/) zum Download und für Updates zur Verfügung.
