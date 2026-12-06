# Agent instructions

## Scope

Personal website of Ruslan Myrzabayev (TSIS #01). Four pages in PHP 8 without a database, texts in three languages. Do not add a database, accounts, forms, analytics or third-party scripts.

## Commands

- Run locally: `cd src && php -S 127.0.0.1:8000`
- Tests: `python3 docs/evidence/run_tests.py` (Python, Playwright, Chromium)
- Publish: upload the content of `src/` to `/htdocs` of the hosting (File Manager, Upload and Unzip)

## Conventions

- Work step by step: offer options, wait for the owner's choice, then build.
- Every text lives in `src/lang/kk.php`, `ru.php` and `en.php` with identical keys; pages only call `t('key')`.
- Output goes through `htmlspecialchars`; `?lang=` is checked against the whitelist kk, ru, en.
- Keep the required markers: `data-testid` lang-kk, lang-ru, lang-en, menu; `data-section` intro, education, subjects, activities, projects, plans, contact, privacy; `<html lang>` set on the server.
- Fonts and icons are local. No CDN.
- Do not publish phone, address, e-mail, student ID on pages, grades or photos of other people.
- Commit in small steps with clear messages.

## Acceptance criteria

- All tests in `docs/tests.csv` pass; every acceptance criterion in `docs/requirements.csv` has a test.
- No horizontal scrolling at 375 px.
- Meta charset, viewport and title on every page; every image has alt.
- Public repository: no secrets or private data.
- All hosting platforms, URLs and assets use HTTPS.
