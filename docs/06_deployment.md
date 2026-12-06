# Deployment and launch

## Hosting platforms (all must use HTTPS)

- **InfinityFree** (free PHP hosting) for the website, free subdomain with the system SSL certificate.
- **GitHub** (public repository) for source code and documents.
- **Claude Code** was the vibe-coding platform.

## Public URL

https://ruslan-tsis.infinityfree.me

Repository: https://github.com/Rusikkooo/tsis01-24B031910

## Release tag

`v1.0` (annotated tag on the final commit; its 40-character SHA is in the submission form).

## Launch date

6 December 2026.

## Screenshots

- [evidence/infinityfree_htdocs.png](evidence/infinityfree_htdocs.png): file list in `/htdocs` after Upload and Unzip.
- [evidence/live_contact_ru.png](evidence/live_contact_ru.png): Contact page on the hosted site over HTTPS.
- [evidence/live_403_includes.png](evidence/live_403_includes.png): `/includes/lang.php` gives 403 on the hosted site.
- [evidence/mobile_home_375.png](evidence/mobile_home_375.png): home page at 375 px.

## Checks on hosted site

| Check | Result |
| --- | --- |
| Public URL opens over HTTPS (L01) | pass |
| `/includes/` and `/lang/` return 403 (L02) | pass |
| Language buttons work on the hosted site (L03) | pass |
| No horizontal scroll at 375 px (L04) | pass |

## Hosting limitations

- Free hosting shows a short bot-check page the first time (`?i=1` cookie); after that the site opens normally.
- Only PHP; no Node and no custom server settings. Security headers were not added.
- Server logs and PHP errors are not available in detail on the free plan.
- The site can be slow on the first visit after a pause.
