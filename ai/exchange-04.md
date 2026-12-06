---
id: 4
date: 2026-12-06
tool: Claude Code
model: Claude Sonnet 5.5
stage: debugging
---
> Note: the prompt is copied from my chat with Claude Code (long messages are cut with ... where the full text stays in the Claude Code session). The response is a summary written by me from that session, not a word-for-word copy.

## Prompt summary

Find and fix the failed test T07.

## Exact prompt

(Follow-up to the first test run, same session.)

## Complete response

Claude looked at `includes/header.php`, line 27: `<img src="assets/img/avatar.jpg" width="40" height="40" alt="">`. The avatar sits next to the name, so an empty alt is correct for screen readers, but the course requires alt text on every image and my test checks it. It changed the alt to the owner name (`t('name')`) and ran all tests again: 15 of 15 passed.

## Output used

One-line fix in `src/includes/header.php` (R-06).

## Problems found

Empty alt can be right for accessibility, but not for this assignment's rule; the AI did not know about my rule when it wrote the header.

## Changes made

`alt=""` became `alt="<?= t('name') ?>"`; file uploaded again to the repository and the hosting.

## Verification sources

WAI-ARIA and WCAG note about decorative images; the assignment checklist.
