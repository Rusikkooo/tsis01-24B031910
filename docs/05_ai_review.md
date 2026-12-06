# AI workflow and agentic review

## Context given to the agent

- The assignment text and the list of required markers (data-testid, data-section, html lang, meta, alt, 375 px, HTTPS).
- My working rules: discuss first and build only after I choose; I do each step after approval; the agent must tell me when it has no access.
- Style choice "light and modern", contact only via GitHub, real data for plans, projects and subjects.
- `AGENTS.md` in this repository holds the project rules for the agent.
- Tools: Claude Code in VS Code, a few skills and plugins (design and coding helpers), Playwright for tests.

## Review findings

| ID | Suggestion | Decision | Reason | Evidence (commit, file, test) |
| --- | --- | --- | --- | --- |
| R-01 | Build the site in PHP without a database | accepted | I only need texts in three languages; a database would add risk and work | `src/` has no DB code; 03_design.md |
| R-02 | Switch language with a GET form, a whitelist and a cookie | accepted | Works without JavaScript and html lang is set on the server | `src/includes/lang.php`; tests T02, T03 |
| R-03 | Serve the font and icons locally (no CDN) | accepted | No third-party requests, better privacy | `src/assets/`; test T11 |
| R-04 | Block `includes/` and `lang/` with `.htaccess` | accepted | Code and texts should not be downloadable | `src/.htaccess`; test L02 |
| R-05 | Button hover fills from left to right | corrected | I did not like it; I asked for a circle growing from the place where the mouse enters | `src/assets/js/main.js`, `.fx` in `style.css` |
| R-06 | Avatar in the header with `alt=""` | corrected | My test T07 failed: the course wants alt on every image; alt is now the owner name | `src/includes/header.php`; test T07 |
| R-07 | Use the style of my BIS gym project as the visual reference | rejected | The AI took it by mistake; I do not want my other project copied | first prototype removed and rebuilt |
| R-08 | Build the whole first version before discussing it with me | rejected | I want to choose the options first; the first version was thrown away and the work restarted step by step | commit history, ai/exchange-01.md |
| R-09 | Copy the Wix template 1:1 | rejected | Copyright and the rule that sites must be different; only the idea was kept (big title, running lines) | LICENSES.md, 03_design.md |
| R-10 | Do not use the KBTU photos from the internet | accepted | I could not confirm their license | 02_content_privacy.md |
| R-11 | Review before release: focus ring is too light (2.05:1 contrast) | accepted | WCAG asks 3:1 for the focus indicator; I checked the numbers myself with the formula | `src/assets/css/style.css` line 39; ai/exchange-06.md; 15 tests rerun |
