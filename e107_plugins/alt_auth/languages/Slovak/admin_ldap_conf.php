<?php
/*
+---------------------------------------------------------------+
|        e107 website content management system Slovak Language File
|        Released under the terms and conditions of the
|        GNU General Public License (http://gnu.org).
|        Last Modified: 2026/09/15 13:48:46
|            
|        $URL: https://github.com/e107translations/Slovak/ $
|        $Revision: 2.4.0 $
|        $Author: Jimako $
+---------------------------------------------------------------+
*/

/**
 *	e107 Alternate authorisation plugin
 *
 *	@package	e107_plugins
 *	@subpackage	alt_auth
 *	@version 	$Id$;
 */


return [
    'LDAPLAN_1' => "Adresa servera",
    'LDAPLAN_2' => "Base DN alebo doména<br />LDAP - zadajte BaseDN<br />AD - zadajte fqdn, napr. ad.mojadomena.sk",
    'LDAPLAN_3' => "Užívateľ na prehliadanie LDAP<br />Úplný kontext užívateľa, ktorý môže prehľadávať adresár.",
    'LDAPLAN_4' => "Heslo na prehliadanie LDAP<br />Heslo užívateľa na prehliadanie LDAP.",
    'LDAPLAN_5' => "LDAP verzia",
    'LDAPLAN_6' => "Nastav LDAP overenie",
    'LDAPLAN_7' => "eDirectory vyhľadávací filter:",
    'LDAPLAN_8' => "Použije sa na overenie, či je užívateľské meno v správnom strome, <br />napr. '(objectclass=inetOrgPerson)'",
    'LDAPLAN_9' => "Súčasný vyhľadávací filter bude:",
    'LDAPLAN_10' => "nastavenia aktualizované",
    'LDAPLAN_11' => "VAROVANIE: Zdá sa, Idap modul nie je aktuálne dostupný; nastavenie vašej overovacej metódy na LDAP pravdepodobne nebude fungovať!",
    'LDAPLAN_12' => "Typ servera",
    'LDAPLAN_13' => "Aktualizovať nastavenia",
    'LDAPLAN_14' => "OU pre AD (napr. ou=itdept)",
    'SHOW_COPY_HELP' => true,
    'SHOW_CONVERSION_HELP' => true,
    'LAN_AUTHENTICATE_HELP' => "Táto metóda sa môže použiť na overenie voči väčšine LDAP serverov vrátane Novell\'s eDirectory and Microsoft\'s Active Directory. Vyžaduje nahrate PHP LDAP rozšírenia. Pozrite sa na wiki kvôli ďalším informáciam.",
];
