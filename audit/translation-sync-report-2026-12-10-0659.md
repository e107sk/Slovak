# Translation sync report – 2026-12-10-0659 UTC

Branch with changes: `sync-upstream-2026-12-10`. This report lives only on `audits-not-delete-me`.

## Baseline

| Repo | Branch | SHA |
|---|---|---|
| `e107sk/Slovak` | `master` | `6f204d40ec9f073928cd8914f4a25883f17690eb` |
| `e107translations/Slovak` | `master` | `6f204d40ec9f073928cd8914f4a25883f17690eb` |
| `e107inc/e107` | `master` | `8e098c9c378225c8e0d1685e8f28fe4a89684258` |

`e107sk/Slovak` master and `e107translations/Slovak` master were identical (0 ahead / 0 behind).

## Path mapping

Rule: replace `English` with `Slovak` in the upstream path (folder name and file-name prefix). Every upstream file maps to exactly one Slovak path.

| Upstream English | Slovak |
|---|---|
| `e107_languages/English/English.php` | `e107_languages/Slovak/Slovak.php` |
| `e107_languages/English/lan_*.php` | `e107_languages/Slovak/lan_*.php` |
| `e107_languages/English/admin/lan_*.php` | `e107_languages/Slovak/admin/lan_*.php` |
| `e107_languages/English/admin/help/*.php` | `e107_languages/Slovak/admin/help/*.php` |
| `e107_plugins/<p>/languages/English*.php` | `e107_plugins/<p>/languages/Slovak*.php` |
| `e107_plugins/<p>/languages/English/*.php` (e.g. `English_admin.php`, `admin_*.php`) | `e107_plugins/<p>/languages/Slovak/*.php` |
| `e107_themes/<t>/languages/English*.php` | `e107_themes/<t>/languages/Slovak*.php` |

Scope: 199 upstream files (`e107_tests/` excluded); 29 of them are `admin/help/*.php`.

### Slovak files with no upstream counterpart (not touched)

- `e107_languages/Slovak/Slovak.xml`
- `e107_plugins/clock_menu/languages/Slovak_front.php`
- `e107_plugins/clock_menu/languages/admin/Slovak.php`
- `e107_plugins/linkwords/languages/English_admin.php`
- `e107_plugins/linkwords/languages/English_global.php`
- `e107_plugins/linkwords/languages/English_log.php`
- `e107_plugins/log/languages/Slovak.php`
- `e107_plugins/log/languages/Slovak_admin.php`
- `e107_plugins/log/languages/Slovak_admin_log.php`
- `e107_plugins/log/languages/Slovak_global.php`
- `e107_plugins/log/languages/Slovak_log.php`
- `e107_plugins/log/languages/Slovak_log_help.php`
- `e107_plugins/metaweblog/languages/Slovak.php`
- `e107_plugins/rss/languages/Slovak_admin.php`
- `e107_plugins/rss/languages/Slovak_global.php`
- `e107_plugins/tagwords/languages/Slovak.php`
- `e107_plugins/tinymce4/langs/sk.js`
- `e107_plugins/tinymce4/languages/langs/sk_SK.js`
- `e107_plugins/trackback/languages/Slovak_admin_trackback.php`
- `e107_plugins/trackback/languages/Slovak_global.php`

Note: the flat `download/languages/Slovak_*.php` copies (define format) were deleted in the follow-up commit, because upstream master has no flat `download/languages/English_*.php` files. The folder copy `download/languages/Slovak/` is the one e107 2.4 loads.

## Per file

Counts after the sync. "Added" and "Placeholder fixes" are the changes made; "Obsolete" and "Untranslated" are listed, not changed.

| Slovak file | Added | Placeholder fixes | Obsolete | Untranslated |
|---|---:|---:|---:|---:|
| `e107_languages/Slovak/Slovak.php` | 4 | 0 | 0 | 2 |
| `e107_languages/Slovak/admin/lan_admin.php` | 10 | 0 | 0 | 11 |
| `e107_languages/Slovak/admin/lan_admin_log.php` | 0 | 0 | 0 | 6 |
| `e107_languages/Slovak/admin/lan_administrator.php` | 21 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_banlist.php` | 19 | 0 | 0 | 4 |
| `e107_languages/Slovak/admin/lan_cache.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_cpage.php` | 1 | 0 | 0 | 2 |
| `e107_languages/Slovak/admin/lan_cron.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_db.php` | 30 | 0 | 0 | 2 |
| `e107_languages/Slovak/admin/lan_db_verify.php` | 1 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_eurl.php` | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_footer.php` | 0 | 0 | 0 | 5 |
| `e107_languages/Slovak/admin/lan_image.php` | 2 | 2 | 0 | 3 |
| `e107_languages/Slovak/admin/lan_lancheck.php` | 3 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_language.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_log_messages.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_mailout.php` | 0 | 0 | 0 | 6 |
| `e107_languages/Slovak/admin/lan_newspost.php` | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_plugin.php` | 3 | 0 | 0 | 7 |
| `e107_languages/Slovak/admin/lan_prefs.php` | 7 | 0 | 0 | 3 |
| `e107_languages/Slovak/admin/lan_privacy.php` (new) | 83 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_theme.php` | 2 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_upload.php` | 1 | 0 | 1 | 0 |
| `e107_languages/Slovak/admin/lan_users.php` | 1 | 1 | 0 | 4 |
| `e107_languages/Slovak/admin/lan_users_extended.php` | 1 | 1 | 0 | 0 |
| `e107_languages/Slovak/lan_comment.php` | 0 | 0 | 0 | 2 |
| `e107_languages/Slovak/lan_email.php` | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/lan_fpw.php` | 3 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_installer.php` | 4 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_library_manager.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_online.php` | 0 | 0 | 0 | 3 |
| `e107_languages/Slovak/lan_ren_help.php` | 0 | 1 | 0 | 0 |
| `e107_languages/Slovak/lan_search.php` | 1 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_signup.php` | 1 | 0 | 0 | 1 |
| `e107_languages/Slovak/lan_user.php` | 0 | 0 | 0 | 2 |
| `e107_languages/Slovak/lan_user_extended.php` | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/lan_usersettings.php` | 2 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_alt_auth.php` | 0 | 1 | 0 | 4 |
| `e107_plugins/alt_auth/languages/Slovak/admin_e107db_conf.php` | 0 | 0 | 2 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_ldap_conf.php` | 2 | 0 | 0 | 2 |
| `e107_plugins/alt_auth/languages/Slovak/admin_otherdb_conf.php` | 2 | 0 | 0 | 3 |
| `e107_plugins/banner/languages/Slovak_admin.php` | 6 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_front.php` | 3 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/chatbox_menu/languages/Slovak/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/comment_menu/languages/Slovak.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/download/languages/Slovak/Slovak_admin.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/download/languages/Slovak/Slovak_front.php` | 0 | 1 | 0 | 0 |
| `e107_plugins/download/languages/Slovak/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/faqs/languages/Slovak/Slovak_admin.php` | 0 | 0 | 1 | 0 |
| `e107_plugins/faqs/languages/Slovak/Slovak_front.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/featurebox/languages/Slovak_admin_featurebox.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/featurebox/languages/Slovak_global.php` | 1 | 0 | 0 | 1 |
| `e107_plugins/forum/languages/Slovak/Slovak_admin.php` | 2 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_front.php` | 0 | 6 | 0 | 1 |
| `e107_plugins/forum/languages/Slovak/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/gallery/languages/Slovak/Slovak_admin.php` | 0 | 0 | 0 | 3 |
| `e107_plugins/hero/languages/Slovak/Slovak_admin.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/hero/languages/Slovak/Slovak_global.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/import/languages/Slovak_admin.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/import/languages/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/list_new/languages/Slovak_admin_list_new.php` | 0 | 2 | 0 | 1 |
| `e107_plugins/login_menu/languages/Slovak.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/newsletter/languages/Slovak.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/newsletter/languages/Slovak_admin.php` | 1 | 0 | 0 | 2 |
| `e107_plugins/newsletter/languages/Slovak_global.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/online/languages/Slovak.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/pm/languages/Slovak.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/pm/languages/Slovak_admin.php` | 0 | 0 | 18 | 1 |
| `e107_plugins/pm/languages/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_plugins/rss_menu/languages/Slovak_admin_rss_menu.php` | 0 | 1 | 0 | 2 |
| `e107_plugins/signin/languages/Slovak/Slovak_front.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/social/languages/Slovak/Slovak_admin.php` | 1 | 0 | 0 | 2 |
| `e107_plugins/social/languages/Slovak/Slovak_front.php` | 0 | 0 | 0 | 1 |
| `e107_plugins/social/languages/Slovak/Slovak_global.php` | 1 | 0 | 0 | 0 |
| `e107_themes/bootstrap5/languages/Slovak_admin.php` | 0 | 0 | 0 | 2 |

Files with all zeros are omitted.

### Placeholder fixes

- `e107_languages/Slovak/admin/lan_image.php`: `IMALAN_145`, `IMALAN_147`
- `e107_languages/Slovak/admin/lan_users.php`: `USRLAN_155`
- `e107_languages/Slovak/admin/lan_users_extended.php`: `EXTLAN_53`
- `e107_languages/Slovak/lan_ren_help.php`: `LANHELP_33`
- `e107_plugins/alt_auth/languages/Slovak/admin_alt_auth.php`: `LAN_ALT_CONVERSION_HELP`
- `e107_plugins/download/languages/Slovak/Slovak_front.php`: `LAN_dl_48`
- `e107_plugins/forum/languages/Slovak/Slovak_front.php`: `LAN_FORUM_0043`, `LAN_FORUM_0044`, `LAN_FORUM_0045`, `LAN_FORUM_0046`, `LAN_FORUM_0047`, `LAN_FORUM_0048`
- `e107_plugins/list_new/languages/Slovak_admin_list_new.php`: `LIST_ADMIN_13`, `LIST_ADMIN_16`
- `e107_plugins/rss_menu/languages/Slovak_admin_rss_menu.php`: `RSS_LAN_ERROR_1`

### Obsolete keys (in Slovak, not in upstream English; kept)

- `e107_languages/Slovak/admin/lan_upload.php`: `UPLLAN_62`
- `e107_plugins/alt_auth/languages/Slovak/admin_e107db_conf.php`: `IMPORTDB_LAN_7`, `IMPORTDB_LAN_8`
- `e107_plugins/faqs/languages/Slovak/Slovak_admin.php`: `LANA_FAQ_PREF_1`
- `e107_plugins/pm/languages/Slovak_admin.php`: `ADLAN_PM_59`, `ADLAN_PM_60`, `ADLAN_PM_62`, `ADLAN_PM_63`, `ADLAN_PM_64`, `ADLAN_PM_65`, `ADLAN_PM_66`, `ADLAN_PM_67`, `ADLAN_PM_68`, `ADLAN_PM_69`, `ADLAN_PM_70`, `ADLAN_PM_71`, `ADLAN_PM_72`, `ADLAN_PM_73`, `ADLAN_PM_74`, `ADLAN_PM_75`, `ADLAN_PM_78`, `ADLAN_PM_79`

## Files added

- `e107_languages/Slovak/admin/lan_privacy.php` (83 keys)

## Non-array files

Slovak files in `master` that do not return an array. Not converted in this task.

Define format (`define(...)`), all without an upstream counterpart:

- `e107_plugins/clock_menu/languages/Slovak_front.php`
- `e107_plugins/clock_menu/languages/admin/Slovak.php`
- `e107_plugins/linkwords/languages/English_admin.php`
- `e107_plugins/linkwords/languages/English_global.php`
- `e107_plugins/linkwords/languages/English_log.php`
- `e107_plugins/log/languages/Slovak.php`
- `e107_plugins/log/languages/Slovak_admin.php`
- `e107_plugins/log/languages/Slovak_admin_log.php`
- `e107_plugins/log/languages/Slovak_global.php`
- `e107_plugins/log/languages/Slovak_log.php`
- `e107_plugins/log/languages/Slovak_log_help.php`
- `e107_plugins/metaweblog/languages/Slovak.php`
- `e107_plugins/tagwords/languages/Slovak.php`
- `e107_plugins/trackback/languages/Slovak_admin_trackback.php`
- `e107_plugins/trackback/languages/Slovak_global.php`

No active entries (everything commented out or empty), same as the upstream English file:

- `e107_languages/Slovak/admin/lan_credits.php`
- `e107_languages/Slovak/admin/lan_message.php`
- `e107_plugins/banner/languages/Slovak_menu_banner.php`
- `e107_plugins/featurebox/languages/Slovak_front_featurebox.php`
- `e107_plugins/tagcloud/languages/Slovak/Slovak_admin.php`
- `e107_themes/bootstrap5/languages/Slovak.php`

`admin/help/*.php` (29 files) use `$caption` / `$text` + `tablerender()` in upstream English too. They are not key/value files and were not compared.

## Totals

| Item | Count |
|---|---:|
| Files added | 1 |
| Keys added (incl. new file) | 231 |
| Keys added to existing files | 148 |
| Placeholder fixes | 16 |
| Obsolete keys | 22 |
| Untranslated values | 105 |
| Missing keys after sync | 0 |
| Placeholder mismatches after sync | 0 |

## Method

- Every file was loaded by PHP in a separate process (`include` with `e107_INIT` and stub constants such as `e_ADMIN`, `SITENAME`), and the returned array was compared. No regex parsing of PHP.
- Placeholder check compares the multiset of: `%s`/`%d`/`%1$s`-style tokens, `[x]`-style tokens, `{NAME}` tokens, `[` and `]` counts, and HTML tag names (open/close).
- "Untranslated" = Slovak value identical to English, except values with no letters after removing placeholders/tags, and single words that are all caps or contain a digit.

## Checks

- `php -l`: no syntax errors in all 48 files changed/added by the sync commits, and in all 8 files changed by the follow-up commit.
- Array check: all of these files return an array when included in an isolated PHP process.
- Re-run comparison after both commits: 0 missing keys, 0 placeholder mismatches.
- `git status` on `sync-upstream-2026-12-10`: clean after 4 commits (3 sync + `translations: terminology fixes`).
- Push: `sync-upstream-2026-12-10` pushed to `origin` (`e107sk/Slovak`); `master` untouched, no merge, no PR.
## Follow-up: terminology fixes (commit `translations: terminology fixes`)

All changed keys are in the review TSV with `change` = `terminology fix` or `backslash fix`.

### Preferences -> "Predvoľby" (8 keys)

Values whose English text names the admin Preferences page (`e107_admin/prefs.php`). "Settings" stays "Nastavenia".

- `admin/lan_admin.php`: `LAN_PREFS` (menu label of prefs.php), `ADLAN_5` (menu description of prefs.php), `ADLAN_188`, `LAN_NO_SCRIPT_ACCESS_ASK`
- `Slovak.php`: `CORE_LAN1`
- `admin/lan_prefs.php`: `PRFLAN_53` (page caption in prefs.php)
- `gsitemap/languages/Slovak_admin.php`: `GSLAN_52` (link to prefs)
- `social/languages/Slovak/Slovak_front.php`: `LAN_SOCIAL_WARNING` ("admin-preferences")

Not changed, because the English text means preference data or another page, not prefs.php: `DBLAN_19`/`DBLAN_20` (preferences editor in db.php), `LAN_UPDATE_20`/`22`, `LANG_LAN_13`, `LAN_AL_PREFS_01`/`02` (log of any core pref save), `LAN_MAILOUT_259`, `NWSLAN_90`, `NWSLAN_116`, `LAN_NEWS_114`, `EPL_ADLAN_5`/`8`/`29`/`129`, `PRFLAN_106`, `TPVLAN_89`, `LANINS_117`, `LAN_AL_NEWS_06`, `LAN_AL_LISTNEW_01`, `LAN_PLUGIN_NEWSFEEDS_DESCRIPTION`, `ADLAN_PM_80`/`87`, `LAN_SOCIAL_100`/`200`, `ADMSLAN_PERMISSION_PREFERENCES` ("Every site setting").

### Admin History -> "História zmien" (3 keys)

Code: `e_admin_controller_ui::archiveBeforeChange()` / `backupToHistory()` (`e107_handlers/admin_ui.php`) write the stored values of a record to the `admin_history` table before an admin-UI update, restore or delete; `e107_admin/history.php` (main admin only) lists these rows and can restore a record. It is the history of record changes, not of visited admin pages. Dutch master: "beheergeschiedenis (Admin History)" / "beheerdersgeschiedenis"; help text "wijzigingsgeschiedenis". The Slovak help text already says "históriu zmien".

Keys: `LAN_UI_CHANGE_REFUSED_NO_ARCHIVE`, `LAN_UI_HISTORY_UTF8_SUBSTITUTED`, `LAN_UI_DELETE_REFUSED_NO_ARCHIVE`.

### Privacy tiers (4 keys)

Code: `e107\Outbound\Tier` (`e107_handlers/Outbound/Tier.php`). `permitsContact()` is false only for `dark`; `Gate::permits()` blocks every request to e107.org and the e107 download sites then. `functional` allows requests an administrator asks for, plus automatic ones whose switch is on (`Gate::permitsUnprompted()`). `survey` is accepted as a stored value and behaves like functional, but it is not offered (`Tier::OFFERED` = functional, dark) and has no LAN, so there is nothing to translate. Dutch master: "Functioneel", "Dark", "Uit: Dark niveau"; Dutch V-2.3.13 has no privacy strings.

- `LAN_PRIVACY_TIER_FUNCTIONAL`: "Spojenia s e107.org povolené"
- `LAN_PRIVACY_TIER_DARK`: "Bez spojenia s e107.org"
- `LAN_PRIVACY_STATE_DARK`: "Vypnuté: úroveň bez spojenia s e107.org"
- `ADLAN_PRIVACY_TIER_DARK_NO_CONTACT`: now names the tier as „Bez spojenia s e107.org“

### download

Upstream master has only `e107_plugins/download/languages/English/`. The flat `e107_plugins/download/languages/Slovak_{admin,front,global,log}.php` were deleted.

### LAN_ALT_CONVERSION_HELP

Stray backslashes removed: `\'bez zmeny\ ` -> `'bez zmeny',` (closing quote added) and `\'TRUE\' a \'FALSE\'` -> `'TRUE' a 'FALSE'`.

## Open points for review

- "Multi-Site" kept in English (`ADLAN_SITE_FOLDER_NOTICE_LINK`, `DBLAN_MULTISITE`).
- User class = "užívateľská trieda" (12 uses in the pack vs 3 for "skupina"). Folder = "adresár" (per `translation-rules.md`).
- `IMALAN_145`, `IMALAN_147`: the placeholder fix removed `<h4>`; the values stay untranslated and are in the untranslated TSV.
- `LAN_FORUM_0043`–`0048`: `<b>` removed; Slovak follows the current English (confirmed).
- `ADLAN_188`: "Date Display Options" translated as "Možnosti zobrazenia dátumu" (commit `translations: ADLAN_188`).
- New file `admin/lan_privacy.php` uses the header of the other pack files (author line "Jimako" kept from that template).
