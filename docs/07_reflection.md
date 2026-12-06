# Reflection (400-600 words)

## From first prompt to launch

I started the assignment with Claude Code and, honestly, with the wrong habit. I gave a short prompt and the AI immediately built a whole static site. It looked fine, but I had not chosen anything, and later I noticed it even took the style of my other university project, which I did not want. I threw it away and changed the way of working: first the AI asks questions or gives options, I pick, and only then it builds. After that every step was small. We chose PHP without a database because the hosting only runs PHP and I only need texts in three languages. Then the four pages, the language buttons, the light theme, and the skills line with icons. The last big step was uploading the files to InfinityFree and opening the site over HTTPS.

## What I verified

I did not want to trust the AI just because the page looked good. I wrote a Playwright script with 15 tests and ran it against the site. They check that all pages open in all three languages, that the html lang changes and stays on the next page, that a strange value like a script in the address is not printed back, that every section marker exists, that every image has alt text, that there is no horizontal scroll at 375 px, that the mobile menu opens, that the theme stays after reload, and that the site does not load anything from other servers. The first run found one real mistake: the avatar in the header had an empty alt. I fixed it and the second run passed. I also opened the hosted site in Chrome, looked at it in phone mode, and my classmate Bakhyt opened it without my explanation and correctly said who I am and what I study. I also asked the AI to review the PHP code, especially the language file, because that is the only place where user input comes in.

## Remaining limitations

The site is small. Projects have no screenshots or links because they are course work. I could only test in Chromium, not Firefox or Safari. I did not add security headers, because on a free host a wrong line in the settings can break the whole site with an error, and I had no safe way to test it. The English texts were not checked by a native speaker, and my own English is not perfect. The hosting shows a short bot check the first time somebody opens the site, which I cannot turn off on the free plan. I also did not have formal checkpoints with the teacher, so my checkpoint file is only my own notes.

## Next improvement

First I would add a short page for every project with a screenshot and a link to the code, if the teammates agree. Second, I would run the accessibility checker axe-core and the same tests in Firefox. Third, I would move to a host where I can set security headers and see the logs. The biggest lesson for me is simple: AI is fast, but it builds what it guesses. When I decided the direction and checked each result with a test, the work became much calmer and the result was mine.
