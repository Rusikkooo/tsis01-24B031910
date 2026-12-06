---
id: 3
date: 2026-12-06
tool: Claude Code
model: Claude Sonnet 5.5
stage: testing
---
> Note: the prompt is copied from my chat with Claude Code (long messages are cut with ... where the full text stays in the Claude Code session). The response is a summary written by me from that session, not a word-for-word copy.

## Prompt summary

Write automated tests for the requirements and run them on the site.

## Exact prompt

(Task from the agreed plan on 6 December 2026, 20:09 local time, after the site was uploaded: "Real tests (>=12) ... on local and deployed site".)

## Complete response

Claude wrote `docs/evidence/run_tests.py` (Playwright + `php -S`) with 15 tests T01 to T15 and ran them. Result of the first run: T01 to T06 and T08 to T15 passed, T07 failed. Full output is in `docs/evidence/test_output.txt` (after the fix: 15 of 15 passed).

## Output used

The whole script and the test table `docs/tests.csv` (24 rows, 20 tests, all acceptance criteria covered).

## Problems found

T07 failed: the avatar `assets/img/avatar.jpg` had `alt=""` on all four pages.

## Changes made

See exchange 4.

## Verification sources

Playwright Python documentation; the acceptance criteria in `docs/requirements.csv`.
