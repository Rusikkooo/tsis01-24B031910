# Testing, security and quality

Test list with steps, expected and actual results: [tests.csv](tests.csv) (24 rows, 20 different tests, every acceptance criterion from requirements.csv is covered).

## Automated checks

- Script: [evidence/run_tests.py](evidence/run_tests.py) (Python + Playwright, Chromium). It starts `php -S` on the `src` folder and runs 15 tests T01 to T15.
- Output of the last run: [evidence/test_output.txt](evidence/test_output.txt). Result: 15 of 15 passed.
- What they cover: pages and h1, language switching and cookie, unknown language and script injection, test ids, section markers, meta tags, alt texts, 375 px layout (12 page/language combinations), mobile menu, theme, third-party requests, Kazakh font, private data patterns, link safety, keyboard focus.
- Not done: Firefox and Safari (only Chromium was available), automatic accessibility audit (axe-core) on the final version, load tests.

## Manual user testing

Tests on the hosted site (L01 to L04) were done by me in Chrome; DevTools device mode iPhone SE was used for 375 px.

Test with another person (M01): Bakhyt (a classmate) opened the site without any explanation from me, on his own device. I asked one question: who is this site about and what does the owner study? His answer, sent to me in a chat message (translated from Russian): "The site is about Ruslan. Ruslan studies at KBTU now, and he knows Python, C++, SQL and other languages."

Result: pass. He named the owner, the university and the main skills correctly. I did not measure the time he needed, and I did not ask him about problems with the layout, so this test says only that the first impression is clear. The answer was copied from the chat, I did not change it.

## Defects and corrections

| # | Found by | Problem | Fix |
| --- | --- | --- | --- |
| D-01 | T07 (first run) | The avatar in the header had an empty alt | `alt` is now the owner name in `includes/header.php`; second run passed |
| D-02 | My own review of the first version | Hero subtitle letters were cramped and unreadable | Replaced by name, meta line and three tags |
| D-03 | My own check on the screen | Language and tag buttons stuck together | More spacing, round buttons in the same style |
| D-04 | My own check | New avatar did not appear on the live site | Browser cache; hard reload (Cmd+Shift+R) |
| D-05 | Review (ai/exchange-06.md) | Focus ring colour had only 2.05:1 contrast on the light theme | Outline now uses the text colour (`var(--ink)`); tests rerun, 15 of 15 passed |

## HTTPS, input validation, secrets, authentication, failure handling, backup

- **HTTPS:** InfinityFree gives a certificate for the free subdomain; the site opens only as https (L01). Cookie `Secure` flag is set when HTTPS is on.
- **Input validation:** the only input is `?lang=`. It is checked against the list kk, ru, en; anything else (including arrays) becomes ru and is never printed (T03). All texts go through `htmlspecialchars`.
- **Secrets:** none in the repository. `.gitignore` excludes editor and log files. No API keys, no database.
- **Authentication:** none, the site has no accounts (`has_auth: false`).
- **Failure handling:** unknown key shows the key name instead of crashing; unknown language falls back to Russian; `.htaccess` returns 403 for `includes/` and `lang/` so code is not downloadable (L02).
- **Backup:** the whole site is in GitHub; a copy of the deployed files is the zip I uploaded; hosting can be rebuilt in a few minutes.
- **Known gap:** no security headers (CSP, X-Content-Type-Options) because wrong `Header` lines can break a free host with a 500 error and I could not test them safely.
