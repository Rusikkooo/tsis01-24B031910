---
id: 6
date: 2026-12-06
tool: Claude Code
model: Claude Sonnet 5.5
stage: review
---
> Note: the prompt is copied from my chat with Claude Code. The response is a summary written from that session, not a word-for-word copy.

## Prompt summary

Review the site code before the release: security, accessibility, errors.

## Exact prompt

Сделай ревью кода сайта перед релизом: безопасность, доступность, ошибки

## Complete response

Claude read `includes/lang.php`, `includes/header.php`, `assets/js/main.js` and `style.css`, ran `php -l` on all PHP files and compared the text keys of the three languages.

Findings:

1. **No syntax errors** in any PHP file (`php -l`).
2. **Languages are consistent:** kk, ru and en have 78 keys each and the same key names; every `t('key')` used in the pages exists.
3. **Input:** the only input is `?lang=`; it is checked with `in_array(..., true)`, so arrays and other values fall back to `ru`. Texts go through `htmlspecialchars`. `$page` is set by the page files, not by the visitor. No problem found.
4. **Cookie:** `SameSite=Lax`, `Secure` only on HTTPS, set only for a valid value. No problem found.
5. **Mobile menu:** the closed menu uses `display: none`, so its links cannot be reached with Tab. No problem found.
6. **Contrast (calculated):** text 11.15:1 and muted text 5.07:1 in the light theme, 15.03:1 and 8.54:1 in the dark theme. All above 4.5:1. **Problem:** the focus ring colour `#8FB0D3` on the light background has only 2.05:1, below the 3:1 that WCAG asks for.
7. **Missing, not fixed:** security headers (CSP, `X-Content-Type-Options`) because wrong `Header` lines can break the free host; Firefox and Safari were not tested.

## Output used

The finding about the focus ring and the list of limits.

## Problems found

Focus ring contrast 2.05:1 on the light theme (finding 6).

## Changes made

Line 39 of `src/assets/css/style.css` changed from a light blue outline to `outline: 3px solid var(--ink)` (dark brown in light theme, light in dark theme). All 15 tests were run again after the change: 15 of 15 passed. The limits from finding 7 were added to `known_limitations` in `submission.json` and to 04_testing.md.

## Verification sources

`php -l`; contrast calculated with the WCAG formula (relative luminance); WCAG 2.2 success criterion 1.4.11 Non-text Contrast; test output in `docs/evidence/test_output.txt`.
