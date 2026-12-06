# Design

## Sitemap and wireframes

Sitemap: [diagrams/sitemap.mmd](diagrams/sitemap.mmd). Wireframes for desktop and mobile: [diagrams/wireframes.md](diagrams/wireframes.md).

```mermaid
flowchart TD
    H[Header: name, menu, KK RU EN, theme] --> A[Home]
    H --> B[Education]
    H --> C[Projects]
    H --> D[Contact]
    A --> A1[intro] & A2[skills] & A3[plans]
    B --> B1[education] & B2[subjects]
    C --> C1[projects] & C2[activities]
    D --> D1[contact] & D2[privacy]
```

## UML diagrams

Sequence diagram of switching the language: [diagrams/sequence_language.mmd](diagrams/sequence_language.mmd).

```mermaid
sequenceDiagram
    actor V as Visitor
    participant B as Browser
    participant P as PHP page
    participant L as includes/lang.php
    V->>B: clicks KK
    B->>P: GET /index.php?lang=kk
    P->>L: require lang.php
    L->>L: check whitelist kk ru en
    L-->>B: Set-Cookie lang=kk
    P-->>B: HTML with html lang="kk"
```

Component diagram: [diagrams/component.mmd](diagrams/component.mmd).

```mermaid
flowchart LR
    Pages[index education projects contact .php] --> HDR[includes/header.php]
    Pages --> FTR[includes/footer.php]
    HDR --> LNG[includes/lang.php]
    LNG --> TX[lang/kk ru en .php]
    HDR --> CSS[style.css]
    FTR --> JS[main.js]
```

## Architecture and page structure

Each page is a small PHP file that sets `$page`, includes the header, prints its sections and includes the footer. All text comes from `t('key')`, so a page contains no hard-coded words. There is no database and no framework: about 20 small files.

```
src/
  index.php education.php projects.php contact.php
  includes/ header.php footer.php lang.php
  lang/ kk.php ru.php en.php
  assets/ css/style.css  js/main.js  fonts/  img/
  .htaccess
```

## Navigation

Four links in the header (`aria-current="page"` marks the current one). On a phone the menu hides behind a button with `data-testid="menu"` and `aria-expanded`. A skip link is the first Tab stop.

## Language switching

The three buttons are a GET form: `?lang=kk|ru|en`. `lang.php` checks the value against a whitelist, saves it in a cookie for one year and loads the text file. The order is: `?lang=` first, then the cookie, then Russian. The `<html lang>` attribute is set on the server, so it is correct even without JavaScript. Links keep the language with `url()`.

## Storage

- Language: cookie `lang` (SameSite=Lax, Secure on HTTPS).
- Theme: `localStorage` key set by a tiny script in the head, so the page does not flash.
- No database, no user data on the server.

## Design decisions and trade-offs

| Decision | Why | Trade-off |
| --- | --- | --- |
| PHP without a database | The hosting runs PHP; I only need texts in three languages | Texts are edited in files, not in an admin panel |
| Texts in PHP arrays | Same keys in all languages, easy to compare | A typo in a key shows the key name; test T05 and T01 catch missing pages |
| Local font and icons | No third-party requests, works offline from the server, good for privacy | A bit more files to host |
| Light theme by default | Chosen style "light and modern" | Dark theme is only a variable switch |
| No project screenshots or links | Projects are course work and not all are public | Projects page is text only |
| Hover circle effect | Button feels alive | Only for mouse; switched off for reduced motion |

## Reused components

- Inter Tight font (SIL OFL), subset by me for Kazakh letters.
- Simple Icons (CC0) for the skill icons; the SQL icon is drawn by me.
- Idea of big headline and running lines from a Wix template that I liked; no code or text was copied.
