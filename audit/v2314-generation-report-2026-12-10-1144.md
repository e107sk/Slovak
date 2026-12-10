# e107 2.3.14 Slovak define-format pack: generation report

Generated: 2026-12-10 11:44 UTC

## Baseline

- `master` used as source (`origin/master` = `upstream/master`, merge of PR #3): `5e7cb92f3fbb343352d6b9801b5e9e4587ab4c55`
- Base commit of `v2.3.14`: `aab4a1074b46fe618d4d7d367515056100ac621a` (2025-12-11, "Merge branch 'master' of https://github.com/e107translations/Slovak")
- Reference `e107inc/e107` tag `v2.3.14`: `161b3d06b4251f25fa476a4ae7df36eb63995926`
- `v2.3.14` head after this work: `5d1d71759f58ae7443ba40ea201aa9e8dc0495b8` (generation `8e4006a` + follow-up)
- `remove-obsolete-define-files` head: `df87a6a0f47b17dcaa919c3c2659bd5f87039c93` (from `master` `48cd8a7ec0083db631a7b52e717486c75019e260`)
- `master` after merging `remove-obsolete-define-files` (`--no-ff`): `9f1cc0f66a05aae825b24df185b4fd77ca7c4ee7`

Note: `master` moved after the generation (13 commits up to `48cd8a7`, terminology work incl. "e-mail"). The v2.3.14 values come from `5e7cb92`. Per instruction, email/e-mail was not unified on v2.3.14.

## Why not bf95578 / 8dc1f50

The expected base was the parent of "2.4 array version" (`bf95578`), i.e. `8dc1f50`. It is not fully in define format:
- `c13f26f` (2026-03-31, "LANs update for 2.4 + 2.3.4 Lite") converted 5 files to array format: `lan_user.php`, `lan_signup.php`, `lan_user_extended.php`, `admin/lan_prefs.php`, `admin/lan_users_extended.php`.
- `8dc1f50` (2026-08-10, "pm plugin") converted 5 `pm` plugin files to array format.
- So `8dc1f50` contains 10 array files that e107 2.3.x cannot load.
- `aab4a10` is the direct parent of `c13f26f` and the last commit where all 178 language files use `define()` (verified by loading each file in PHP). Approved by the maintainer.
- Translations added in `c13f26f` / `8dc1f50` are not lost: values are taken from `master` first.

## Path mapping

Every English file at `v2.3.14` maps to the same path with `English` replaced by `Slovak` (2.3.x layout):
- `e107_languages/English/English.php` → `e107_languages/Slovak/Slovak.php`
- `e107_languages/English/lan_*.php`, `admin/lan_*.php`, `admin/help/*.php` → `e107_languages/Slovak/...`
- `e107_plugins/<plugin>/languages/English*.php` → `.../Slovak*.php`; `languages/English/English_*.php` → `languages/Slovak/Slovak_*.php`
- `e107_themes/<theme>/languages/English*.php` → `.../Slovak*.php` (bootstrap3, bootstrap5, voux)
- `e107_tests/` skipped. `admin/help/index.html` kept from base.

## Method

- Keys: constants defined by the English file, read by including it in an isolated PHP process (`get_defined_constants(true)['user']` before/after).
- Source order: `master` array file → obsolete define files in `master` → base file → English (untranslated).
- Placeholder check against the 2.3.14 English value (printf tokens, `[x]`/`[y]`, `{N}` tokens, `[` `]`, HTML tags, constants concatenated into the value). Mismatch → re-translated from 2.3.14 English.
- Maintainer decision: 49 keys whose 2.3.14 English differs in meaning from 2.4 were re-translated from the 2.3.14 English (reason "english differs in 2.3.14").
- 233 further keys differ from the 2.4 English only by whitespace, case or punctuation; the `master` value was kept.
- Output in define format, header and quoting in the style of the base files (base header reused where the file existed), UTF-8 without BOM, no closing `?>`. `if (!defined(...))` guards and `setlocale()` reproduced from the English / base files.

## Totals

- Files generated: 168 (new: 12)
- Keys: 6744
  - master: 6690
  - obsolete define: 0
  - base: 2
  - English: 1
  - re-translated: 51
- Re-translated: 51 (49 english differs in 2.3.14, 2 placeholder mismatch)
- Untranslated: 1 at generation, 0 after follow-up (`lan_print.php` `PAGE_NAME`)
- Files deleted on `v2.3.14`: 26
- Files deleted on `remove-obsolete-define-files`: 17 (15 define + 2 `rss` array files)

## Per file

| file | keys | master | obsolete define | base | English | re-translated |
|---|---:|---:|---:|---:|---:|---:|
| `e107_languages/Slovak/Slovak.php` | 130 | 130 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_admin.php` | 426 | 426 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_admin_log.php` | 91 | 90 | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_administrator.php` | 39 | 39 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_banlist.php` | 119 | 118 | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_cache.php` | 26 | 26 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_cpage.php` | 45 | 45 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_credits.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_cron.php` | 101 | 101 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_db.php` | 135 | 135 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_db_verify.php` | 21 | 21 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_docs.php` | 5 | 5 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_e107_update.php` | 39 | 39 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_emoticon.php` | 28 | 28 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_eurl.php` | 82 | 82 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_fileinspector.php` | 70 | 70 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_filemanager.php` | 25 | 25 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_fla.php` | 10 | 10 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_footer.php` | 20 | 20 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_frontpage.php` | 12 | 12 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_header.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_image.php` | 180 | 180 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_lancheck.php` | 36 | 36 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_language.php` | 58 | 58 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_links.php` | 33 | 33 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_log_messages.php` | 231 | 231 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_mailout.php` | 248 | 248 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_menus.php` | 44 | 44 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_message.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_meta.php` | 10 | 10 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_newspost.php` | 128 | 128 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_notify.php` | 30 | 30 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_phpinfo.php` | 8 | 8 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_plugin.php` | 258 | 255 | 0 | 0 | 0 | 3 |
| `e107_languages/Slovak/admin/lan_prefs.php` | 275 | 269 | 0 | 0 | 0 | 6 |
| `e107_languages/Slovak/admin/lan_search.php` | 33 | 33 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_theme.php` | 113 | 112 | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_ugflag.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_updateadmin.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_upload.php` | 43 | 43 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_userclass2.php` | 47 | 47 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_users.php` | 215 | 213 | 0 | 0 | 0 | 2 |
| `e107_languages/Slovak/admin/lan_users_extended.php` | 95 | 95 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/admin/lan_validator.php` | 22 | 21 | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/admin/lan_wmessage.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_comment.php` | 62 | 62 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_contact.php` | 25 | 25 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_date.php` | 23 | 23 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_email.php` | 23 | 23 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_error.php` | 47 | 47 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_form_handler.php` | 18 | 18 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_fpw.php` | 35 | 34 | 0 | 0 | 0 | 1 |
| `e107_languages/Slovak/lan_installer.php` | 108 | 106 | 0 | 0 | 0 | 2 |
| `e107_languages/Slovak/lan_library_manager.php` | 20 | 20 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_login.php` | 37 | 37 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_mail_handler.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_membersonly.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_news.php` | 29 | 29 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_notify.php` | 15 | 15 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_np.php` | 13 | 13 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_online.php` | 49 | 49 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_page.php` | 14 | 14 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_print.php` | 4 | 3 | 0 | 0 | 1 | 0 |
| `e107_languages/Slovak/lan_rate.php` | 18 | 18 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_ren_help.php` | 65 | 55 | 0 | 0 | 0 | 10 |
| `e107_languages/Slovak/lan_search.php` | 91 | 91 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_signup.php` | 108 | 108 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_sitedown.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_sitelinks.php` | 1 | 1 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_submitnews.php` | 18 | 16 | 0 | 0 | 0 | 2 |
| `e107_languages/Slovak/lan_top.php` | 14 | 14 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_upload.php` | 37 | 37 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_upload_handler.php` | 19 | 19 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_user.php` | 109 | 109 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_user_extended.php` | 44 | 44 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_user_select.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_userclass.php` | 13 | 13 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_userposts.php` | 17 | 17 | 0 | 0 | 0 | 0 |
| `e107_languages/Slovak/lan_usersettings.php` | 55 | 55 | 0 | 0 | 0 | 0 |
| `e107_plugins/_blank/languages/Slovak/Slovak_global.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/Slovak_log.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_alt_auth.php` | 96 | 96 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_e107db_conf.php` | 5 | 5 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_importdb_conf.php` | 4 | 4 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_ldap_conf.php` | 17 | 17 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_otherdb_conf.php` | 17 | 17 | 0 | 0 | 0 | 0 |
| `e107_plugins/alt_auth/languages/Slovak/admin_radius_conf.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_admin.php` | 33 | 33 | 0 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_front.php` | 17 | 17 | 0 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_global.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/banner/languages/Slovak_menu_banner.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_plugins/blogcalendar_menu/languages/Slovak.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_plugins/chatbox_menu/languages/Slovak/Slovak.php` | 22 | 22 | 0 | 0 | 0 | 0 |
| `e107_plugins/chatbox_menu/languages/Slovak/Slovak_global.php` | 14 | 14 | 0 | 0 | 0 | 0 |
| `e107_plugins/chatbox_menu/languages/Slovak/admin_chatbox_menu.php` | 19 | 19 | 0 | 0 | 0 | 0 |
| `e107_plugins/comment_menu/languages/Slovak.php` | 11 | 11 | 0 | 0 | 0 | 0 |
| `e107_plugins/download/languages/Slovak/Slovak_admin.php` | 158 | 157 | 0 | 0 | 0 | 1 |
| `e107_plugins/download/languages/Slovak/Slovak_front.php` | 36 | 36 | 0 | 0 | 0 | 0 |
| `e107_plugins/download/languages/Slovak/Slovak_global.php` | 8 | 8 | 0 | 0 | 0 | 0 |
| `e107_plugins/download/languages/Slovak/Slovak_log.php` | 11 | 0 | 0 | 0 | 0 | 11 |
| `e107_plugins/faqs/languages/Slovak/Slovak_admin.php` | 40 | 40 | 0 | 0 | 0 | 0 |
| `e107_plugins/faqs/languages/Slovak/Slovak_front.php` | 16 | 16 | 0 | 0 | 0 | 0 |
| `e107_plugins/faqs/languages/Slovak/Slovak_global.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_plugins/featurebox/languages/Slovak_admin_featurebox.php` | 19 | 19 | 0 | 0 | 0 | 0 |
| `e107_plugins/featurebox/languages/Slovak_front_featurebox.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_plugins/featurebox/languages/Slovak_global.php` | 5 | 5 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_admin.php` | 127 | 127 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_front.php` | 259 | 259 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_global.php` | 10 | 10 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_menu.php` | 14 | 14 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_notify.php` | 27 | 27 | 0 | 0 | 0 | 0 |
| `e107_plugins/forum/languages/Slovak/Slovak_search.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/gallery/languages/Slovak/Slovak_admin.php` | 69 | 67 | 0 | 0 | 0 | 2 |
| `e107_plugins/gallery/languages/Slovak/Slovak_front.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/gallery/languages/Slovak/Slovak_global.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_plugins/gsitemap/languages/Slovak_admin.php` | 32 | 32 | 0 | 0 | 0 | 0 |
| `e107_plugins/gsitemap/languages/Slovak_front.php` | 1 | 1 | 0 | 0 | 0 | 0 |
| `e107_plugins/gsitemap/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/gsitemap/languages/Slovak_log.php` | 4 | 4 | 0 | 0 | 0 | 0 |
| `e107_plugins/hero/languages/Slovak/Slovak_admin.php` | 15 | 15 | 0 | 0 | 0 | 0 |
| `e107_plugins/hero/languages/Slovak/Slovak_global.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/import/languages/Slovak_admin.php` | 72 | 72 | 0 | 0 | 0 | 0 |
| `e107_plugins/import/languages/Slovak_global.php` | 3 | 3 | 0 | 0 | 0 | 0 |
| `e107_plugins/linkwords/languages/Slovak_admin.php` | 36 | 34 | 0 | 0 | 0 | 2 |
| `e107_plugins/linkwords/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/linkwords/languages/Slovak_log.php` | 6 | 6 | 0 | 0 | 0 | 0 |
| `e107_plugins/list_new/languages/Slovak.php` | 52 | 52 | 0 | 0 | 0 | 0 |
| `e107_plugins/list_new/languages/Slovak_admin_list_new.php` | 90 | 88 | 0 | 0 | 0 | 2 |
| `e107_plugins/list_new/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/login_menu/languages/Slovak.php` | 45 | 45 | 0 | 0 | 0 | 0 |
| `e107_plugins/navigation/languages/Slovak/Slovak_global.php` | 1 | 1 | 0 | 0 | 0 | 0 |
| `e107_plugins/newforumposts_main/languages/Slovak.php` | 31 | 31 | 0 | 0 | 0 | 0 |
| `e107_plugins/news/languages/Slovak.php` | 5 | 5 | 0 | 0 | 0 | 0 |
| `e107_plugins/news/languages/Slovak_admin.php` | 12 | 12 | 0 | 0 | 0 | 0 |
| `e107_plugins/news/languages/Slovak_global.php` | 1 | 1 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsfeed/languages/Slovak_admin.php` | 13 | 12 | 0 | 0 | 0 | 1 |
| `e107_plugins/newsfeed/languages/Slovak_frontpage.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsfeed/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsfeed/languages/Slovak_newsfeed.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsletter/languages/Slovak.php` | 13 | 13 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsletter/languages/Slovak_admin.php` | 36 | 36 | 0 | 0 | 0 | 0 |
| `e107_plugins/newsletter/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/online/languages/Slovak.php` | 23 | 23 | 0 | 0 | 0 | 0 |
| `e107_plugins/page/languages/Slovak/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/pm/languages/Slovak.php` | 85 | 85 | 0 | 0 | 0 | 0 |
| `e107_plugins/pm/languages/Slovak_admin.php` | 73 | 73 | 0 | 0 | 0 | 0 |
| `e107_plugins/pm/languages/Slovak_global.php` | 16 | 16 | 0 | 0 | 0 | 0 |
| `e107_plugins/pm/languages/Slovak_log.php` | 12 | 12 | 0 | 0 | 0 | 0 |
| `e107_plugins/pm/languages/Slovak_mailer.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_plugins/poll/languages/Slovak.php` | 18 | 18 | 0 | 0 | 0 | 0 |
| `e107_plugins/poll/languages/Slovak_admin_poll.php` | 3 | 1 | 0 | 2 | 0 | 0 |
| `e107_plugins/poll/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/rss_menu/languages/Slovak_admin_rss_menu.php` | 56 | 56 | 0 | 0 | 0 | 0 |
| `e107_plugins/rss_menu/languages/Slovak_global.php` | 4 | 4 | 0 | 0 | 0 | 0 |
| `e107_plugins/signin/languages/Slovak/Slovak_front.php` | 11 | 11 | 0 | 0 | 0 | 0 |
| `e107_plugins/siteinfo/languages/Slovak.php` | 11 | 11 | 0 | 0 | 0 | 0 |
| `e107_plugins/social/languages/Slovak/Slovak_admin.php` | 53 | 51 | 0 | 0 | 0 | 2 |
| `e107_plugins/social/languages/Slovak/Slovak_front.php` | 14 | 14 | 0 | 0 | 0 | 0 |
| `e107_plugins/social/languages/Slovak/Slovak_global.php` | 7 | 7 | 0 | 0 | 0 | 0 |
| `e107_plugins/tagcloud/languages/Slovak/Slovak_admin.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_plugins/tagcloud/languages/Slovak/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_plugins/tinymce4/languages/Slovak_admin.php` | 8 | 8 | 0 | 0 | 0 | 0 |
| `e107_plugins/user/languages/Slovak.php` | 12 | 12 | 0 | 0 | 0 | 0 |
| `e107_plugins/user/languages/Slovak_global.php` | 2 | 2 | 0 | 0 | 0 | 0 |
| `e107_themes/_blank/languages/Slovak.php` | 9 | 9 | 0 | 0 | 0 | 0 |
| `e107_themes/bootstrap3/languages/Slovak_admin.php` | 11 | 11 | 0 | 0 | 0 | 0 |
| `e107_themes/bootstrap5/languages/Slovak.php` | 0 | 0 | 0 | 0 | 0 | 0 |
| `e107_themes/bootstrap5/languages/Slovak_admin.php` | 9 | 9 | 0 | 0 | 0 | 0 |

## Files added on `v2.3.14`

- `e107_plugins/banner/languages/Slovak_menu_banner.php`
- `e107_plugins/download/languages/Slovak/Slovak_admin.php`
- `e107_plugins/download/languages/Slovak/Slovak_front.php`
- `e107_plugins/download/languages/Slovak/Slovak_global.php`
- `e107_plugins/download/languages/Slovak/Slovak_log.php`
- `e107_plugins/featurebox/languages/Slovak_front_featurebox.php`
- `e107_plugins/navigation/languages/Slovak/Slovak_global.php`
- `e107_plugins/newforumposts_main/languages/Slovak.php`
- `e107_plugins/signin/languages/Slovak/Slovak_front.php`
- `e107_plugins/tagcloud/languages/Slovak/Slovak_admin.php`
- `e107_themes/bootstrap5/languages/Slovak.php`
- `e107_themes/bootstrap5/languages/Slovak_admin.php`

## Files deleted on `v2.3.14` (no English counterpart in v2.3.14)

- `e107_languages/Slovak/admin/help/admin.php`
- `e107_languages/Slovak/admin/help/cron.php`
- `e107_languages/Slovak/admin/help/meta.php`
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
- `e107_plugins/pm/languages/Slovak_admin_pm.php`
- `e107_plugins/rss/languages/Slovak_admin.php`
- `e107_plugins/rss/languages/Slovak_global.php`
- `e107_plugins/tagwords/languages/Slovak.php`
- `e107_plugins/tinymce4/languages/langs/sk_SK.js`
- `e107_plugins/trackback/languages/Slovak_admin_trackback.php`
- `e107_plugins/trackback/languages/Slovak_global.php`

Kept although not generated: `e107_languages/Slovak/Slovak.xml` (pack manifest, set to compatibility 2.3.14, date 2026-12-10) and the base `admin/help/*` files that have an English counterpart (unchanged).
`tinymce4/languages/langs/sk_SK.js` was deleted by the generation (2.3.14 has no English counterpart there) and restored from the base in the follow-up (see below).

## Files deleted on `remove-obsolete-define-files`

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

- `e107_plugins/rss/languages/Slovak_admin.php` (follow-up)
- `e107_plugins/rss/languages/Slovak_global.php` (follow-up)

Rechecked against `e107inc/e107` master: define-format files with no counterpart. In the follow-up the two `rss` files (array format) were deleted too: the old `rss` plugin does not exist upstream, `rss_menu` replaced it. Kept: `Slovak.xml` and the `tinymce4` `.js` files. The 4 flat `download` files were already deleted on `master`. The branch was merged into `master` with `git merge --no-ff` ("merge remove-obsolete-define-files") and `master` was pushed.

## Merge of 31aa32f

Remote `v2.3.14` had `31aa32f` "v2.3.14: terminology e-mail" (another session) on top of `aab4a10`. Merged (fast-forward, no rebase, no force-push). 14 conflicts: 11 modified files resolved with the generated version, 3 files deleted by the generation (`download` flat admin/front, `pm/Slovak_admin_pm.php`) kept deleted. Files changed only by `31aa32f` keep "e-mail"; mixed email/e-mail forms on v2.3.14 are accepted.

## Follow-up (2026-12-10)

- TinyMCE: the base `aab4a10` had `e107_plugins/tinymce4/languages/langs/sk_SK.js`. It was missing on `v2.3.14` and was restored from the base (commit "v2.3.14: restore TinyMCE language files"). The base had no other TinyMCE language file (`tinymce4/langs/sk.js` exists only on `master`).
- `lan_print.php` `PAGE_NAME`: "Printer Friendly" → "Verzia na tlač" (maintainer translation; `php -l` and isolated include pass). Listed in the review TSV.
- `remove-obsolete-define-files`: `rss/languages/Slovak_admin.php` and `Slovak_global.php` deleted, branch merged into `master`.
- Release note (corrected):

  > Slovak language pack for e107 2.3.14 (define format).
  > Generated from the Slovak 2.4 pack (master, state of 2026-12-10 morning) and checked against the English files of e107 2.3.14.
  > Covers every core, admin, plugin and theme language file of e107 2.3.14; files without a 2.3.14 counterpart were removed.
  > For e107 2.4 (array format), use the master branch.

## Checks

- `php -l`: 168/168 pass
- BOM: none
- Isolated include: every file loads without errors and defines exactly the constants of the matching 2.3.14 English file (no missing, no extra)
- Problems: none
- `git status`: clean on `v2.3.14`, `remove-obsolete-define-files`, `audits-not-delete-me`
- Push: all branches pushed, no force-push; `master` pushed only with the merge of `remove-obsolete-define-files`
