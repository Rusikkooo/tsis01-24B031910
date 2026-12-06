# Content, privacy and ethics

## Content inventory (kk, ru, en)

| Content | kk | ru | en | Where |
| --- | --- | --- | --- | --- |
| Name, university, major, year | yes | yes | yes | Home, Education |
| Short intro and three tags | yes | yes | yes | Home |
| Skills (C++, Python, JavaScript, HTML, CSS, SQL, Dart, Flutter, Git, GitHub) | icons + text | icons + text | icons + text | Home |
| Three plans | yes | yes | yes | Home |
| Education facts: KBTU, school of IT and Engineering, previous school in Aktobe, languages | yes | yes | yes | Education |
| Five subjects with short descriptions | yes | yes | yes | Education |
| Four study projects | yes | yes | yes | Projects |
| Activity: boxing | yes | yes | yes | Projects |
| GitHub link and privacy text | yes | yes | yes | Contact |

All texts are in `src/lang/kk.php`, `ru.php`, `en.php` with identical keys, so no language misses a text.

## Public / private / omitted

| Public | Private (kept off the site) | Omitted on purpose |
| --- | --- | --- |
| Full name, university, major, study year | Phone number | Student ID on the pages |
| Previous school name and city | Home address | Grades and GPA |
| Study projects (names and short ideas) | E-mail address | Names of group mates |
| Boxing as a hobby | Family | Exact dates and places of competitions |
| GitHub profile link | Passwords and hosting account | Photos of other people |

## Permissions

- Both photos on the site show me, and I have the right to use them. EXIF data (location, camera) was removed from both files.
- No photo of another person and no university photos are used. I wanted KBTU photos from the internet but could not confirm their license, so I left them out.
- Project names are my own course projects. Group mates' names are not published.

## Risk assessment: oversharing, copyright, false claims, bias, account security

- **Oversharing:** the privacy section says what is not published. T13 searches all pages for phone and e-mail patterns.
- **Copyright:** fonts and icons are open licenses (LICENSES.md). I did not copy the Wix template I liked; I only took the general idea of big type and running lines.
- **False claims:** the site states only facts I can confirm: studies, projects, boxing. No numbers about prizes or skills levels.
- **Bias:** all three languages have the same content; the default language is Russian but the choice is remembered.
- **Account security:** the repository contains no passwords or tokens. The hosting password is not stored anywhere in the project. The site has no login.

## Contact method

Only a link to my GitHub profile. A GitHub account can be contacted without publishing a phone number or e-mail. The link has `rel="noopener noreferrer"` (test T14).
