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
- `e107_plugins/download/languages/Slovak_admin.php`
- `e107_plugins/download/languages/Slovak_front.php`
- `e107_plugins/download/languages/Slovak_global.php`
- `e107_plugins/download/languages/Slovak_log.php`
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

Note: `download` has two copies. e107 2.4 upstream uses `download/languages/English/English_*.php`, so the mapped (and updated) copy is `download/languages/Slovak/Slovak_*.php`. The flat `download/languages/Slovak_*.php` files differ from it and are define-format leftovers.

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
- `e107_plugins/download/languages/Slovak_admin.php`
- `e107_plugins/download/languages/Slovak_front.php`
- `e107_plugins/download/languages/Slovak_global.php`
- `e107_plugins/download/languages/Slovak_log.php`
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

- `php -l`: no syntax errors in all 48 changed/added files.
- Array check: all 48 files return an array when included in an isolated PHP process.
- Re-run comparison after the sync: 0 missing keys, 0 placeholder mismatches.
- `git status` on `sync-upstream-2026-12-10`: clean after 3 commits.
- Push: `sync-upstream-2026-12-10` pushed to `origin` (`e107sk/Slovak`); `master` untouched, no merge, no PR.
## Open points for review

- `LAN_PREFS` is already "Nastavenia" in `master` (same as `LAN_SETTINGS`). Not changed (existing translation). In new strings, the menu path "Admin -> Preferences" is written as "Admin -> Predvoľby" and "Admin -> Settings" as "Admin -> Nastavenia".
- "Admin History" is translated as "História administrácie" (no existing term in the pack).
- Privacy tiers: Functional = "Funkčná", Dark = "Tmavá"; the Privacy page = "Súkromie".
- "Multi-Site" kept in English (`ADLAN_SITE_FOLDER_NOTICE_LINK`, `DBLAN_MULTISITE`).
- User class = "užívateľská trieda" (12 uses in the pack vs 3 for "skupina").
- Folder = "adresár" (per `translation-rules.md`).
- `IMALAN_145`, `IMALAN_147`: the placeholder fix removed `<h4>`; the values stay untranslated (English text) and are in the untranslated TSV.
- `LAN_FORUM_0043`–`0048`: the placeholder fix removed `<b>` around "Môžete"/"Nemôžete". The existing source comment asks whether the bold is wanted ("FIXME").
- `LAN_ALT_CONVERSION_HELP` still contains `\'bez zmeny\ ` (stray backslashes, missing closing quote). Not a placeholder issue, so not changed.
- New file `admin/lan_privacy.php` uses the header of the other pack files (author line "Jimako" kept from that template).
