---
name: git-commit-push
description: Commit and push project changes using the [ADD]/[UPDATE]/[REMOVE] commit message convention with logical commit grouping. Use whenever the user asks to commit, push, or save changes to GitHub/Git — even if they just say "push this" or "commit all files" without mentioning conventions.
---

# Git Commit & Push

Commit and push the user's changes following their required message convention.

## Commit message convention

Every commit message MUST start with one of these prefixes:

- **[ADD]** — newly created files
- **[UPDATE]** — modified existing files: new features, improvements, refactoring, bug fixes, UI updates, any other changes
- **[REMOVE]** — deleted files

Good examples:

- `[ADD] Create reusable sort dropdown component`
- `[UPDATE] Refactor product grid layout for improved responsiveness`
- `[UPDATE] Fix dropdown animation state synchronization`
- `[REMOVE] Delete deprecated category grid component`

Forbidden: generic messages like "update files", "fix code", "changes", or messages without a prefix.

## Write in plain, simple words

The reader may not be a native English speaker or a senior developer. Use everyday programming words, not formal or academic ones. Short sentences. Say what changed in the code, not the theory behind it.

Prefer simple words:

| Instead of | Write |
|---|---|
| Consolidate | Merge / put together / use only one |
| Prioritize | Load first / make it load faster |
| Intrinsic dimensions | Image width and height |
| Atomic cache writes | Cache in one step |
| Bounded / unbounded queries | Limit the number of rows / load all rows |
| Sanitize | Clean / escape |
| Hardening | Make safer / protect |
| Remediate | Fix |
| Mitigate | Reduce / protect against |
| Optimize | Speed up |
| Leverage | Use |
| Implement | Add |
| Defer / deferral | Do later / delay |

Real examples:

- `[UPDATE] Load hero image first and add width and height to product images`
- `[UPDATE] Upload profile image in small chunks instead of loading it all in memory`
- `[UPDATE] Limit rows loaded for category search and stop search on every keystroke`
- `[UPDATE] Load admin dropdown options only when the user searches`
- `[ADD] Add small product list response for the API`
- `[UPDATE] Stop carousel when it is off screen and use one font source`

The message should still be accurate and specific — simple words, not vague words. "Fix stuff" is still bad.

## Workflow

1. **Review before staging.** Run `git status` and `git diff` (and `git diff --stat`) to understand every pending change. Read anything unfamiliar enough that you can't write an accurate message for it.

2. **Group into logical commits.** Unrelated changes go in separate commits, one per logical group — e.g. security fixes, a feature, dependency bumps, and config changes are each their own commit. A single user request can still legitimately produce several commits if it touched unrelated areas. Keep the grouping defensible: each commit should be reviewable on its own and its message should accurately describe exactly what's inside it.

3. **Stage and commit per group.** For each group:
   ```bash
   git add <files-in-group>
   git commit -m "[PREFIX] Concise description of the change"
   ```
   Messages: imperative or noun form, concise, no trailing period, describe the *what and why* briefly.

4. **Push when authorized.** The user's standing instruction is to push to the current branch after all commits are created successfully. If the user only asked to commit (no push wording), commit and confirm, then ask about pushing. Push with:
   ```bash
   git push origin <current-branch>
   ```

5. **Report back.** Summarize each commit created (hash + message), and confirm the push result.

## Cautions

- Never commit secrets: `.env`, credentials, API keys, tokens. If such files appear modified or untracked, stop and warn the user instead of staging them.
- Check the current branch before pushing. Do not push to a protected/production branch without the user explicitly asking.
- If pre-commit hooks or tests fail, report the failure honestly rather than bypassing with `--no-verify` unless the user asks.
