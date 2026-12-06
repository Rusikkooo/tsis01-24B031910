# TSIS #01 personal website

Personal website of Ruslan Myrzabayev in Kazakh, Russian and English, made with AI (vibe coding) for the Software Engineering course at KBTU.

## Student

- Name: Myrzabayev Ruslan (Мырзабаев Руслан)
- Student ID: 24B031910
- Group: Tue, 13 - 16
- Vibe platform: Claude Code

## Links

- Site: https://ruslan-tsis.infinityfree.me
- Repository: https://github.com/Rusikkooo/tsis01-24B031910
- Release: tag `v1.0`

## Scope

Four pages (Home, Education, Projects, Contact), three languages (kk, ru, en), light and dark theme, mobile layout from 375 px. PHP 8 without a database, no login, no third-party requests. Contact only through GitHub; no phone, address or e-mail is published.

## How to run

You need PHP 8.

```
cd src
php -S 127.0.0.1:8000
```

Open http://127.0.0.1:8000. For the tests: `pip install playwright && playwright install chromium`, then `python3 docs/evidence/run_tests.py` from the repository root.

To publish: upload the content of `src/` (not the folder itself) into `/htdocs` of the hosting.

## Repository map

| Path | What is inside |
| --- | --- |
| `src/` | The website (PHP pages, `includes/`, `lang/`, `assets/`, `.htaccess`) |
| `docs/01_requirements.md` ... `08_checkpoints.md` | Course documents |
| `docs/requirements.csv`, `docs/tests.csv` | Requirements and tests with traceability |
| `docs/diagrams/` | Mermaid diagrams, sitemap, wireframes |
| `docs/evidence/` | Test script and output, screenshots, first prompt |
| `ai/` | Six AI exchanges (planning, implementation, testing, debugging, refactoring, review) |
| `submission/` | Files for the submission form |
| `AGENTS.md`, `LICENSES.md`, `submission.json` | Agent rules, licenses, submission data |

> This repository is public. Never commit passwords, tokens, test logins or private data.
> Every hosting platform and public URL used in this project must work over HTTPS.
