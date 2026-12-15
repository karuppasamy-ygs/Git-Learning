# Git Real-World Troubleshooting Guide

Quick reference for diagnosing and fixing common Git problems safely.

---

## 1. Your branch is behind `origin` by N commits
- **Why it happened:** Teammates pushed new commits to the remote branch while your local branch stayed on an older commit.
- **How to identify:** `git status` shows `Your branch is behind 'origin/main' by 3 commits, and can be fast-forwarded.`
- **Command to use:** `git pull` (or `git pull --ff-only`)
- **What it does:** Fetches the remote commits and fast-forwards your local branch.
- **Verify:** `git status` shows `Your branch is up to date with 'origin/main'`.
- **Mistakes to avoid:** Don't start new work without pulling first if you want to avoid unnecessary merge conflicts.

## 2. Your branch is ahead of `origin`
- **Why it happened:** You made local commits that haven't been pushed yet.
- **How to identify:** `git status` shows `Your branch is ahead of 'origin/main' by 2 commits.`
- **Command to use:** `git push`
- **Verify:** `git status` shows `up to date`.

## 3. Your branch and `origin` have diverged
- **Why it happened:** You have local commits AND the remote has different new commits.
- **How to identify:** `git status` shows `Your branch and 'origin/main' have diverged, and have 1 and 2 different commits each, respectively.`
- **Command to use:** `git pull --rebase` (preferred for linear history) or `git pull` (creates a merge commit).
- **Verify:** Resolve any conflicts if prompted, then `git status` will show `ahead of 'origin/main' by 1 commit`, ready to `git push`.
- **Mistakes to avoid:** Never run `git push --force` to overwrite teammates' commits!

## 4. Push rejected because of non-fast-forward
- **Why it happened:** Remote has commits your local branch doesn't have yet.
- **How to identify:** Error: `! [rejected] main -> main (non-fast-forward)` / `Updates were rejected because the tip of your current branch is behind its remote counterpart.`
- **Command to use:** `git pull --rebase` then `git push`
- **Verify:** `git push` succeeds cleanly.

## 5. Local changes would be overwritten by merge / checkout
- **Why it happened:** You have uncommitted edits in a file that would be changed by `git pull`, `git merge`, or `git switch`.
- **How to identify:** Error: `error: Your local changes to the following files would be overwritten by merge:`
- **Command to use:**
  1. `git stash` (temporarily save changes)
  2. Run `git pull` or `git switch <branch>`
  3. `git stash pop` (re-apply your changes)
- **Mistakes to avoid:** Don't run `git reset --hard` unless you actually want to throw away your edits.

## 6. Accidentally committed to the wrong branch (e.g., `main` instead of `feature/x`)
- **Why it happened:** You forgot to create/switch to the feature branch before committing.
- **How to identify:** `git log -1` shows your commit on `main` (and it hasn't been pushed yet).
- **Commands to use:**
  ```bash
  git branch feature/x        # Save the commit on the new branch
  git reset --hard HEAD~1     # Move main back 1 commit
  git switch feature/x        # Continue working on feature/x
  ```
- **Verify:** `git log --oneline` on both branches.
- **Mistakes to avoid:** Only use `git reset --hard` if the commit is **not pushed** and your working tree is clean.

## 7. Accidentally pushed to the wrong branch
- **Why it happened:** Ran `git push origin main` instead of `git push origin feature/x`.
- **Command to use:**
  - If shared branch (`main`): `git revert <commit-hash>` and `git push` (preserves history safely), then `git cherry-pick <commit-hash>` onto `feature/x`.
- **Verify:** `git log --oneline` shows the revert on `main` and the feature commit on `feature/x`.

## 8. Deleted an important commit / accidentally ran `git reset --hard`
- **Why it happened:** Resetting too far back or deleting an unmerged branch.
- **How to identify:** `git log` no longer shows the commit.
- **Commands to use:**
  ```bash
  git reflog                  # Find the hash of the lost commit
  git switch -c recovery <hash>
  ```
- **Verify:** Check `git log` on `recovery` branch.
- **Note:** `git reflog` only recovers **committed** work (usually retained for 30–90 days locally), not uncommitted edits.

## 9. Detached `HEAD` state
- **Why it happened:** You checked out a specific commit hash or tag instead of a branch (`git checkout a1b2c3d`).
- **How to identify:** `git status` says `HEAD detached at a1b2c3d`.
- **Commands to use:**
  - If you just want to go back: `git switch main`
  - If you made commits while detached and want to keep them: `git switch -c my-saved-work`
- **Mistakes to avoid:** Leaving detached `HEAD` without creating a branch if you made new commits—they could become unreachable.

## 10. Wrong commit message (last commit, not pushed)
- **Command to use:** `git commit --amend -m "corrected message"`
- **Mistakes to avoid:** Don't amend commits already pushed to a shared branch.

## 11. Need to undo a pushed commit safely
- **Command to use:** `git revert <commit-hash>` followed by `git push`
- **What it does:** Adds a new inverse commit instead of rewriting shared history.

## 12. Untracked files and ignored files
- **Why it happens:** Files created locally that aren't in `.gitignore` or staged yet.
- **Command to use:** Add patterns to `.gitignore` (e.g., `.env`, `vendor/`, `*.log`), or `git clean -fd` (preview first with `git clean -fdn`!).
- **Warning:** `git clean -fd` permanently deletes untracked files! Always dry-run with `-n` first.

## 13. Large files accidentally committed
- **Why it happened:** Committed a huge binary/zip/video before adding it to `.gitignore`.
- **Command to use (if not pushed yet):** `git reset --soft HEAD~1`, remove the large file from staging (`git restore --staged <file>`), add it to `.gitignore`, and recommit.

## 14. Compare local and remote files
- **Commands to use:**
  ```bash
  git fetch origin
  git diff HEAD origin/main
  ```
- **What it does:** Shows exact line differences between your local branch and the remote branch without modifying anything.
