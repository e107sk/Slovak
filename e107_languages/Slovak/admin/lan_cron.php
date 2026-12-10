<?php
/*
+---------------------------------------------------------------+
|        e107 website content management system Slovak Language File
|        Released under the terms and conditions of the
|        GNU General Public License (http://gnu.org).
|        Last Modified: 2021/04/09 11:21:15 
|            
|        $URL: https://github.com/e107translations/Slovak/ $
|        $Revision: 2.3.1 $
|        $Author: Jimako $
+---------------------------------------------------------------+
*/
if (!defined("PAGE_NAME")) { define("PAGE_NAME", "Naplánovanie úloh"); }
define("LAN_CRON_M_02", "Obnoviť");
define("LAN_CRON_M_SETUP", "Nastavenie");
define("LAN_CRON_2", "Funkcia");
define("LAN_CRON_3", "Karta");
define("LAN_CRON_4", "Naposledy spustené");
define("LAN_CRON_01_1", "Otestovať e-mail");
define("LAN_CRON_01_2", "Poslať e-mail na [eml].");
define("LAN_CRON_01_3", "Doporučujeme plánovací systém otestovať.");
define("LAN_CRON_02_1", "Zásobník mailov");
define("LAN_CRON_02_2", "Spracovať zásobník mailov.");
define("LAN_CRON_03_1", "Skontrolovať odrazené maily");
define("LAN_CRON_03_2", "Kontrola odrazených mailov");
define("LAN_CRON_04_1", "Zakázať kontrolu reštartu");
define("LAN_CRON_04_2", "Spracovať opätovné spustenia pri vrátených emailoch.");
define("LAN_CRON_04_3", "Potrebné len v prípade, ak je reštartovanie blokovaní povolené.");
define("LAN_CRON_05_1", "Záloha databázy");
define("LAN_CRON_05_2", "Zálohovať systémovú databázu na");
define("LAN_CRON_06_1", "Spracovať spúšťač zákazov");
define("LAN_CRON_6", "Nepodarilo sa importovať preferencie");
define("LAN_CRON_7", "Nepodarilo sa importovať nastavenia času");
define("LAN_CRON_8", "Importované nastavenia času pre");
define("LAN_CRON_9", "pred [x] minútami a  [y] sekundami.");
define("LAN_CRON_10", "pred [y] sekundami.");
define("LAN_CRON_11", "Aktívne úlohy");
define("LAN_CRON_12", "Cron naposledy obnovený");
define("LAN_CRON_20_1", "Skontrolovať e107 aktualizácie");
define("LAN_CRON_20_2", "Skontrolovať e107.org kvôli aktualizácii jadra");
define("LAN_CRON_20_3", "Odporúčame mať aktualizovaný systém.");
define("LAN_CRON_20_4", "Aktualizovat z  Git repository");
define("LAN_CRON_20_5", "Aktualizovať e107 z najnovších súborov na githube.");
define("LAN_CRON_20_6", "Odporúčané len pre vývojárov.");
define("LAN_CRON_20_8", "Môže spôsobiť nestabilitu stránky!");
define("LAN_CRON_30", "Každú minútu");
define("LAN_CRON_31", "Každú druhú minútu");
define("LAN_CRON_32", "Každých 5 minút");
define("LAN_CRON_33", "Každých 10 minút");
define("LAN_CRON_34", "Každých 15 minút");
define("LAN_CRON_35", "Každých 30 minút");
define("LAN_CRON_36", "Každú hodinu");
define("LAN_CRON_37", "Každú druhú hodinu");
define("LAN_CRON_38", "Každé tri hodiny");
define("LAN_CRON_39", "Každých 6 hodin");
define("LAN_CRON_40", "Každý deň");
define("LAN_CRON_41", "Každý mesiac");
define("LAN_CRON_42", "Každý pracovný deň");
define("LAN_CRON_50", "Minúta(y):");
define("LAN_CRON_51", "Hodina(y):");
define("LAN_CRON_52", "Deň(dni):");
define("LAN_CRON_53", "Mesiac(e):");
define("LAN_CRON_54", "Deň v týždni(dni):");
define("LAN_CRON_55", "Záloha databázy sa nepodarila");
define("LAN_CRON_56", "Záloha databázy dokončená");
define("LAN_CRON_61", "Vygenerovať nový token pre cron");
define("LAN_CRON_62", "Spustiť funkciu konfigurácie [b][x][/b]");
define("LAN_CRON_63", "Funkcia konfigurácie [b][x][/b] NENÁJDENÁ.");
define("LAN_CRON_64", "Administrátor môže automatizovať úlohy pomocou nástroja e107 Naplánovanie úloh.[br]
Nič z toho sa nespustí, kým váš server nebude raz za minútu volať [b]cron.php[/b]. Karta Nastavenie ukazuje, ako to zariadiť, a ponúka príkaz na skopírovanie.[br]

Na karte Správa môžete úlohy upravovať, mazať a spúšťať.[br]

Pri úprave úlohy môžete nastaviť minúty, hodiny, dni, mesiac alebo deň v týždni, kedy sa má spúšťať. Znak * znamená každé obdobie, vlastnosť Aktívna úlohu zapína.[br]

Poznámka: Neodporúčame mazať štandardné úlohy.[br]");
define("LAN_CRON_BACKUP", "Zálohovanie");
define("LAN_CRON_LOGGING", "Logovanie");
define("LAN_CRON_RUNNING", "Bežiace");
define("LAN_CRON_65", "Aktualizovať git repozitár témy");
define("LAN_CRON_66", "Nenašiel sa žiadny git repozitár");
define("LAN_CRON_67", "V adresári témy sa nenašiel žiadny git repozitár");
define("LAN_CRON_SETUP_INTRO", "Aby sa naplánované úlohy spúšťali, musí váš server raz za minútu volať [b]cron.php[/b]. Vyberte jednu z možností nižšie, skopírujte zobrazený údaj do plánovača na serveri a použite iba jednu možnosť, inak sa úlohy, ktoré sú na rade, spustia dvakrát.");
define("LAN_CRON_SETUP_HTTP_TITLE", "Webová požiadavka");
define("LAN_CRON_SETUP_HTTP_WHY", "Plánovač každú minútu načíta URL adresu. Beží pod verziou PHP zvolenou pre tento web, nepotrebuje žiadne oprávnenia k súborom a funguje s úlohami cron v ovládacom paneli aj s externými cron službami.");
define("LAN_CRON_SETUP_CLI_TITLE", "Príkazový riadok PHP");
define("LAN_CRON_SETUP_CLI_WHY", "Plánovač spúšťa interpreter PHP so súborom cron.php. Beží pod tou binárkou PHP, ktorú príkaz uvádza, preto udržujte príkaz v súlade s verziou PHP webu.");
define("LAN_CRON_SETUP_SHEBANG_TITLE", "Shellový skript");
define("LAN_CRON_SETUP_SHEBANG_WHY", "Plánovač spúšťa cron.php priamo a jeho prvý riadok použije to php, ktoré je v PATH. Súbor musí byť spustiteľný a PATH v crone je krátka, takže nemusí nájsť žiadne php alebo nájde nesprávne.");
define("LAN_CRON_SETUP_COMMAND_LABEL", "Príkaz (vložte do úlohy cron v ovládacom paneli)");
define("LAN_CRON_SETUP_CRONTAB_LABEL", "Riadok pre crontab (spúšťa sa každú minútu)");
define("LAN_CRON_SETUP_URL_LABEL", "URL adresa (pre externé cron služby, napr. cron-job.org alebo EasyCron)");
define("LAN_CRON_SETUP_WINDOWS_COMMAND_LABEL", "Príkaz (pre akciu Plánovača úloh vo Windows)");
define("LAN_CRON_SETUP_SCHTASKS_LABEL", "Vytvoriť úlohu naraz (príkazový riadok správcu)");
define("LAN_CRON_SETUP_RECOMMENDED", "Odporúčané");
define("LAN_CRON_SETUP_PANEL_HOWTO", "V cPaneli, DirectAdmine alebo Plesku otvorte stránku úloh cron a pridajte úlohu, ktorá sa s týmto príkazom spúšťa každú minútu. Bez ovládacieho panela spustite [b]crontab -e[/b] a pridajte riadok pre crontab.");
define("LAN_CRON_SETUP_WGET_LABEL", "S wget namiesto curl");
define("LAN_CRON_SETUP_HTTP_FALLBACK_NOTE", "Ak váš server nedokáže načítať URL adresu vlastného webu (niektoré hostingy to blokujú), použite namiesto toho možnosť Príkazový riadok PHP.");
define("LAN_CRON_SETUP_PHP_FOUND", "PHP sa našlo v [x].");
define("LAN_CRON_SETUP_PHP_NOT_FOUND", "Nepodarilo sa overiť žiadnu binárku PHP, preto príkaz predpokladá, že [b]php[/b] je v PATH. Ak to tak nie je, opýtajte sa svojho poskytovateľa hostingu na cestu k binárke PHP [x] pre príkazový riadok.");
define("LAN_CRON_SETUP_OPEN_BASEDIR_NOTE", "open_basedir zabránilo vyhľadaniu binárok PHP.");
define("LAN_CRON_SETUP_EXECUTABLE", "Súbor cron.php je spustiteľný.");
define("LAN_CRON_SETUP_NOT_EXECUTABLE", "Súbor cron.php nie je spustiteľný. Najprv ho nastavte ako spustiteľný:");
define("LAN_CRON_SETUP_REGENERATE_WARNING", "Vygenerovaním nového tokenu prestane platiť príkaz, ktorý už máte nastavený. Potom nový príkaz skopírujte do plánovača.");
define("LAN_CRON_REFUSED_SUMMARY", "Počet odmietnutých požiadaviek na cron.php od [y]: [x], posledná o [z].");
define("LAN_CRON_REFUSED_LAST_FROM", "Posledná prišla z [x].");
define("LAN_CRON_REFUSED_TOKEN_INCORRECT", "Obsahovali token, ktorý nesúhlasí.");
define("LAN_CRON_REFUSED_TOKEN_MISSING", "Neobsahovali žiadny token.");
define("LAN_CRON_REFUSED_COPY_AGAIN", "Skopírujte príkaz znova z karty [x].");
define("LAN_CRON_NEVER_REPORTED", "Zatiaľ sa neohlásila žiadna naplánovaná úloha. Podľa karty [x] naplánujte spúšťanie cron.php na svojom serveri.");
define("LAN_CRON_LASTRUN_HTTP", "cez HTTP");
define("LAN_CRON_LASTRUN_HTTP_FROM", "cez HTTP z [x]");
define("LAN_CRON_LASTRUN_CLI", "z príkazového riadka");
define("LAN_CRON_SETUP_DETECTED_ENVIRONMENT", "Zistené prostredie: [x]");
define("LAN_CRON_SETUP_OPEN_PANEL", "Otvoriť [x]");
define("LAN_CRON_SETUP_CONTROL_PANEL", "Ovládací panel");
define("LAN_CRON_SETUP_SCHTASKS_ACCOUNT_NOTE", "Plánovač úloh spúšťa príkaz pod účtom, ktorý zvolíte; použite účet, ktorý môže čítať súbory webu.");
define("LAN_CRON_SETUP_CURL_EXE_NOTE", "curl.exe je súčasťou Windows 10 a novších; na starších systémoch použite možnosť Príkazový riadok PHP.");
define("LAN_CRON_TOKEN_REGENERATED", "Bol vygenerovaný nový token pre cron. Aktualizujte príkaz v plánovači na serveri.");
define("LAN_CRON_SCHEDULE_REFUSED", "Plán nebol uložený, pretože obsahuje hodnotu, ktorú jeho zoznamy neponúkajú.");
