# Requirements baseline

Full list with priorities and iterations: [requirements.csv](requirements.csv) (10 FR, 9 NFR, 9 user stories, 22 acceptance criteria).

## Target audience

- A KBTU teacher who checks the assignment.
- Classmates and group mates who want to see what I study and what I built.
- A possible employer or internship recruiter who opens the link from my GitHub.

All of them may read Kazakh, Russian or English, so the site has all three languages.

## User goals

- Quickly understand who Ruslan is, what he studies and what he can do.
- See the study projects and the skills.
- Find one safe way to contact him (GitHub).
- Read the site comfortably on a phone and a laptop, in light or dark theme.

## Scope

- Four pages: Home, Education, Projects, Contact.
- Three languages (kk, ru, en), same content in each.
- Sections required by the course: intro, education, subjects, activities, projects, plans, contact, privacy.
- Server-rendered PHP 8 without a database, hosted on InfinityFree over HTTPS.
- Public GitHub repository with documents, tests, AI evidence and the release tag v1.0.

## Constraints

- Deadline: Sunday 6 December 2026, 23:59 (UTC+5).
- Free hosting (InfinityFree): PHP only, no Node, limited server control.
- Public repository: no secrets, no private data.
- One student, one day for the final build, so the site is small on purpose.
- The site must not copy another site 1:1 (copyright and the rule that sites must be different).

## Risks

| Risk | What I did |
| --- | --- |
| Hosting problems at the last moment | Deployed early, checked the live URL before writing the documents |
| Private data on a public site | No phone, address or e-mail; only a GitHub link (see 02_content_privacy.md) |
| Kazakh letters not shown | Local Inter Tight font subset with Ә Ғ Қ Ң Ө Ұ Ү Һ І, test T12 |
| Copyright of photos and icons | Only my own photos, Simple Icons (CC0) and one own icon (LICENSES.md) |
| AI makes mistakes | Every change was checked by tests and by me (05_ai_review.md) |

## Exclusions

- No login, no accounts, no admin panel (`has_auth` is false).
- No database, no contact form (a form would collect personal data).
- No grades, no photos of the university, no blog.
- No analytics or tracking scripts.

## Backlog and iterations

**Iteration 1 (base):** four pages, three languages, language buttons, required sections and test markers, mobile layout, meta tags, alt texts, local Kazakh font.

**Iteration 2 (polish and launch):** light and dark theme, hover effect and skills line, projects and activities, contact and privacy texts, no third-party requests, `.htaccess` protection, deployment over HTTPS, tests, documents.

**Backlog (not done):** English proofreading by a native speaker, small project pages with screenshots, security headers (need a host that allows them), automatic accessibility audit with axe-core.
