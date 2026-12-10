<?php
/*
+---------------------------------------------------------------+
|        e107 website content management system Slovak Language File
|        Released under the terms and conditions of the
|        GNU General Public License (http://gnu.org).
|        Last Modified: 2019/04/14 14:24:52 
|            
|        $URL: https://github.com/e107translations/Slovak/ $
|        $Revision: 2.2.0 $
|        $Author: Jimako $
+---------------------------------------------------------------+
*/
define("BANLAN_5", "Zadajte IP adresu, e-mailovú adresu alebo host");
define("BANLAN_7", "Dôvod");
define("BANLAN_9", "Zakázať užívateľov zo stránky");
define("BANLAN_10", "IP / Email / Dôvod");
define("BANLAN_11", "Auto-zákaz: Viac ako 10 neplatných pokusov o prihlásenie");
define("BANLAN_15", "Správy/Doby zákazu");
define("BANLAN_16", "Zákazy");
define("BANLAN_19", "Poznámka");
define("BANLAN_23", "dní");
define("BANLAN_24", "hodín");
define("BANLAN_28", "Typ banu");
define("BANLAN_29", "Správa zobrazená zakázaným užívateľom");
define("BANLAN_30", "Trvanie zákazu");
define("BANLAN_31", "(Ak chcete, aby sa užívateľovi zobrazila prázdna obrazovka, nechajte správu prázdnu)");
define("BANLAN_32", "Neurčito");
define("BANLAN_34", "Vypršané");
define("BANLAN_35", "Import/Export");
define("BANLAN_36", "Typy exportu");
define("BANLAN_37", "oddeľovač polí");
define("BANLAN_38", "Úvodzovky (okolo každej hodnoty)");
define("BANLAN_40", "Export zoznamu zákazov");
define("BANLAN_41", "Import zoznamu zákazov");
define("BANLAN_42", "Možnosti importu");
define("BANLAN_43", "Nahradiť všetky existujúce importované zákazy");
define("BANLAN_44", "Použiť dátum/čas vypršania z importu");
define("BANLAN_46", "Súbor na import:");
define("BANLAN_47", "Chyba pri nahrávaní súboru");
define("BANLAN_48", "Zmazané záznamy s vypršaným zákazom: [y]");
define("BANLAN_49", "CSV import: Nevyvážené úvodzovky v riadku");
define("BANLAN_50", "CSV import: Chyba pri zápise záznamu zákazu na riadku");
define("BANLAN_51", "CSV import: Úspech, zo súboru importovaných riadkov: [y]");
define("BANLAN_IMPORT_UNREADABLE", "CSV import: Súbor sa nepodarilo prečítať.");
define("BANLAN_IMPORT_TOO_LARGE", "CSV import: Súbor je väčší ako limit [x] bajtov.");
define("BANLAN_IMPORT_LINE_SKIPPED", "CSV import: Riadok [x] nebol importovaný: [y]");
define("BANLAN_IMPORT_ENTRY_INVALID", "položka IP, email alebo host nie je použiteľná");
define("BANLAN_IMPORT_FIELDS_INVALID", "príliš veľa polí (skontrolujte nastavenie oddeľovača a úvodzoviek)");
define("BANLAN_IMPORT_DATE_INVALID", "dátum nie je vo formáte YYYYMMDD_HHMMSS ani 0");
define("BANLAN_IMPORT_DUPLICATES", "CSV import: Položky, ktoré už sú v zozname zákazov, boli preskočené ([x]).");
define("BANLAN_IMPORT_NOTHING", "CSV import: Neboli importované žiadne položky.");
define("BANLAN_IMPORT_MORE_SKIPPED", "CSV import: Ďalšie riadky ([x]) neboli importované.");
define("BANLAN_IMPORT_REPLACE_INCOMPLETE", "CSV import: Nič nebolo importované. Nahradenie existujúcich importovaných zákazov vyžaduje import celého súboru a niektoré riadky ([x]) sa importovať nepodarilo. Opravte tieto riadky a importujte znova, alebo zrušte označenie 'Nahradiť všetky existujúce importované zákazy' a pridajte zvyšok k tomu, čo už v zozname je.");
define("BANLAN_IMPORT_LAPSED_KEPT", "CSV import: Položky s vypršaným zákazom ([x]) pre adresy, ktoré súbor znova zakázal, sú stále v zozname zákazov, takže každá z týchto adries má teraz dve položky. Vypršané položky zmažte ručne.");
define("BANLAN_IMPORT_REPLACE_KEPT", "CSV import: Niektoré predtým importované zákazy ([x]) sú stále v zozname zákazov popri položkách, ktoré pridal súbor.");
define("BANLAN_IMPORT_REPLACE_NOTHING", "CSV import: Existujúce importované zákazy boli ponechané, pretože súbor nepridal žiadne položky, ktoré by zoznam zákazov ešte neobsahoval.");
define("BANLAN_IMPORT_BUSY", "CSV import: Nič nebolo importované. Už prebieha iný import zoznamu zákazov a naraz môže bežať iba jeden. Importujte znova, keď skončí.");
define("BANLAN_IMPORT_LOCK_FAILED", "CSV import: Nič nebolo importované. Databáza neoznámila, či prebieha iný import, preto sa tento zastavil, aby nebežal súčasne s ním. Skúste to znova a ak sa to opakuje, pozrite sa do logu chýb databázy.");
define("BANLAN_IMPORT_ROLLBACK_FAILED", "Už zapísané položky ([x]) sa nepodarilo odstrániť a sú stále v zozname zákazov.");
define("BANLAN_IMPORT_RESTORE_FAILED", "Existujúce položky ([x]), ktoré import prepísal, sa nepodarilo vrátiť do pôvodného stavu, takže teraz obsahujú hodnoty zo súboru.");
define("BANLAN_IMPORT_LOG_SUMMARY", "Súbor: [file]<br />Importované: [imported], duplikáty: [duplicates], odmietnuté: [rejected]");
define("BANLAN_ENTRY_ALREADY_LISTED", "[x] už je v zozname s typom [y] (ID [z]), preto táto položka nebola uložená. Upravte radšej tú existujúcu.");
define("BANLAN_52", "Whitelist");
define("BANLAN_53", "Pridať do whitelistu");
define("BANLAN_54", "Whitelist neobsahuje žiadne záznamy");
define("BANLAN_55", "Dátum zadania");
define("BANLAN_56", "IP/Email, Užívateľ");
define("BANLAN_57", "Užívateľ");
define("BANLAN_58", "Pridať užívateľov na whitelist");
define("BANLAN_59", "Upraviť existujúci záznam whitelistu");
define("BANLAN_60", "Upraviť existujúci záznam banlistu");
define("BANLAN_61", "Editovať záznamy banlistu");
define("BANLAN_63", "Používat reverzné DNS pre blokovanie?");
define("BANLAN_64", "Spätné DNS vyhľadávanie pri pridávaní zákazu");
define("BANLAN_65", "Zapnutím tejto možnosti budete môcť zakazovať užívateľov podľa názvu hostiteľa, nie iba podľa IP alebo emailovej adresy.  <br />POZNÁMKA: Na niektorých hostingoch alebo ak server neodpovedá, to môže predĺžiť načítanie stránok");
define("BANLAN_66", "Pri udelení zákazu táto možnosť pridá k dôvodu doménu zakázanej adresy");
define("BANLAN_67", "Nastaviť maximálnu frekvenciu prístupov");
define("BANLAN_68", "Určuje maximálny počet prístupov na web za 5 minút");
define("BANLAN_69", "pre členov");
define("BANLAN_70", "pre hostí");
define("BANLAN_71", "Obnoviť dobu zákazu");
define("BANLAN_72", "Možnosti zákazu");
define("BANLAN_73", "Ak zakázaný užívateľ pristúpi na web, doba zákazu sa začne počítať odznova");
define("BANLAN_74", "Údržba zoznamu zákazov");
define("BANLAN_75", "Odstrániť zo zoznamu zákazy s vypršanou platnosťou");
define("BANLAN_76", "Vykonať");
define("BANLAN_77", "Správy/Doby zákazu");
define("BANLAN_78", "Prekročený počet prístupov ([x] požiadaviek v stanovenom čase)");
define("BANLAN_79", "Formát CSV exportu:");
define("BANLAN_80", "Formát CSV importu:");
define("BANLAN_81", "Log akcií zákazov");
define("BANLAN_82", "Log akcií zákazov neobsahuje žiadne záznamy");
define("BANLAN_83", "Dátum/Čas");
define("BANLAN_84", "IP adresa");
define("BANLAN_85", "Doplňujúce informácie");
define("BANLAN_86", "Udalosti súvisiace so zákazmi");
define("BANLAN_87", "Celkový počet záznamov v zozname: [y]");
define("BANLAN_88", "Vyprázdniť log akcií zákazov");
define("BANLAN_89", "Súbor logu zmazaný");
define("BANLAN_90", "Chyba pri mazaní súboru logu");
define("BANLAN_91", "Formát dátumu/času pre log zákazov");
define("BANLAN_92", "Pozrite si stránku funkcie strftime na php.net");
define("BANLAN_93", "");
define("BANLAN_100", "Neznáme");
define("BANLAN_101", "Ručne");
define("BANLAN_102", "Zahlcovanie");
define("BANLAN_103", "Počet prístupov");
define("BANLAN_104", "Neúspešné prihlásenie");
define("BANLAN_105", "Importované");
define("BANLAN_106", "Užívateľ");
define("BANLAN_107", "neznáme");
define("BANLAN_108", "neznáme");
define("BANLAN_109", "Staré");
define("BANLAN_110", "Pravdepodobne zákaz, ktorý bol udelený pred aktualizáciou e107 z verzie 0.7.x");
define("BANLAN_111", "Zadané administrátorom");
define("BANLAN_112", "Pokusy o príliš rýchle aktualizácie webu");
define("BANLAN_113", "Pokusy o príliš časté prístupy na web z rovnakej adresy");
define("BANLAN_114", "Viacero neúspešných pokusov o prihlásenie od rovnakého užívateľa");
define("BANLAN_115", "Pridané z externého zoznamu");
define("BANLAN_116", "IP adresa zakázaná z dôvodu zákazu užívateľa");
define("BANLAN_117", "Rezervovaný dôvod");
define("BANLAN_118", "Rezervovaný dôvod");
define("BANLAN_119", "Označuje chybu importu - predtým importované zákazy");
define("BANLAN_120", "Záznam vo whiteliste");
define("BANLAN_121", "Záznam v blackliste");
define("BANLAN_122", "Blacklist");
define("BANLAN_123", "Pridať na blacklist");
define("BANLAN_124", "Vyprší");
define("BANLAN_125", "Použiť moju IP");
define("BANLAN_126", "IP / Email");
define("BANLAN_127", "Zmazať z databázy všetky neúspešné prihlásenia ([x])");
