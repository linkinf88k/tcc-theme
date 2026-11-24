---
name: tcc-mobile-qa
description: Check The Chinese Coach theme pages on mobile and desktop against the project rules - horizontal overflow, text under 14px, tap targets under 44px, hidden sideways-scroll content, JS errors and home page height. Use after any UI change to the TCC WordPress theme and before committing.
---

# TCC mobile QA

Runs `scripts/qa.js` (Playwright + Chromium) against a local WordPress site or the static demo.

## Run
```bash
# once: npm i -D playwright && npx playwright install chromium
node .claude/skills/tcc-mobile-qa/scripts/qa.js http://tcc.local/            # home only
node .claude/skills/tcc-mobile-qa/scripts/qa.js http://tcc.local/ /gioi-thieu/ /giao-vien/ /khoa-hoc/ /lo-trinh/ /lich-khai-giang/ /hoc-vien/ /tai-lieu/ /lien-he/
# static reference:
node .claude/skills/tcc-mobile-qa/scripts/qa.js file://$PWD/design/demo-e/ index.html giao-vien.html
```
Widths checked: 320, 360, 390, 412, 768, 1024, 1440.

## What it reports (each must be empty / OK)
- `OVERFLOW` – page wider than the viewport, with the element that sticks out.
- `SCROLLER` – an element that hides content behind sideways scrolling (allowed only for the teacher carousel `.e-rail`, which must have arrows + counter).
- `SMALL-TEXT` – visible text under 14px at ≤ 640px (decorative `aria-hidden` Chinese characters are ignored).
- `TAP` – links/buttons under 44px high at ≤ 640px (inline links inside paragraphs are ignored).
- `JS` – console errors.
- `HEIGHT` – home page height; targets: desktop ≤ 7,500px, mobile ≤ 11,500px.

## When something fails
Fix it following `AGENTS.md` §5–6 (lists or 2-column grids instead of sideways scrolling, segmented tabs, stacked tables, 14/16/18/22/28/32px sizes, 44px targets), then run the script again. Report the final summary to the user.
