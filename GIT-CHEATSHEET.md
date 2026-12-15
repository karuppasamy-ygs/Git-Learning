# Complete Git & GitHub Cheatsheet

A permanent reference for everyday and advanced Git commands.

---

## 1. Basic Git Commands

### `git init`
- **Syntax:** `git init`
- **What it does:** Creates a new empty Git repository in the current folder (adds a hidden `.git/` directory).
- **When to use:** Starting a brand-new local project that isn't tracked by Git yet.
- **Example:** `git init`
- **Expected result:** `Initialized empty Git repository in /path/to/project/.git/`

### `git clone`
- **Syntax:** `git clone <repository-url> [directory]`
- **What it does:** Downloads a full copy of a remote repository, including all branches and commit history.
- **When to use:** Starting work on an existing GitHub/GitLab repository.
- **Example:** `git clone git@github.com:karuppasamy-ygs/Git-Learning.git`
- **Expected result:** Creates a `Git-Learning/` folder with the repo and sets `origin` automatically.

### `git status`
- **Syntax:** `git status` (or `git status -s` for short output)
- **What it does:** Shows the current branch, modified files, staged files, and untracked files.
- **When to use:** Before and after almost every Git command to verify state.
- **Example:** `git status`
- **Expected result:** Lists changes in working directory vs staging area, or `nothing to commit, working tree clean`.

### `git add`
- **Syntax:** `git add <file>` | `git add .` | `git add -p`
- **What it does:** Moves changes from the Working Directory to the Staging Area (index).
- **When to use:** Selecting which changes will go into the next commit.
- **Example:** `git add config.php`
- **Expected result:** File appears under `Changes to be committed` in `git status`.
- **Warning:** Avoid blindly running `git add .` without checking `git status` first—you might stage secrets, logs, or unwanted files.

### `git commit`
- **Syntax:** `git commit -m "<message>"`
- **What it does:** Saves a permanent snapshot of the Staging Area into the repository history.
- **When to use:** After staging a logical unit of work.
- **Example:** `git commit -m "feat: add tax calculation to orders"`
- **Expected result:** `[main a1b2c3d] feat: add tax calculation to orders`

### `git diff`
- **Syntax:** `git diff` | `git diff --staged` | `git diff <branch1>..<branch2>`
- **What it does:** Shows line-by-line differences between working tree and staging, or staging and last commit (`--staged`).
- **When to use:** Reviewing your exact changes before staging or committing.
- **Example:** `git diff --staged`
- **Expected result:** Unified diff (`+` for added lines, `-` for removed lines).

---

## 2. Branch Commands

### `git branch`
- **Syntax:** `git branch` | `git branch <name>` | `git branch -m <new-name>` | `git branch -d <name>`
- **What it does:** Lists, creates, renames, or deletes branches.
- **When to use:** Managing parallel lines of development.
- **Example:** `git branch feature/login`
- **Expected result:** Creates `feature/login` pointing to the current commit (does not switch to it).
- **Warning:** `-d` safely deletes only merged branches; `-D` force-deletes even unmerged branches.

### `git switch` (Modern) / `git checkout` (Legacy)
- **Syntax:** `git switch <branch>` | `git switch -c <new-branch>`
- **What it does:** Switches your working directory to another branch (`-c` creates and switches).
- **When to use:** Moving between branches or starting a new feature branch.
- **Example:** `git switch -c feature/cart`
- **Expected result:** `Switched to a new branch 'feature/cart'`

---

## 3. Merge Commands

### `git merge`
- **Syntax:** `git merge <branch>` | `git merge --no-ff <branch>`
- **What it does:** Combines history from `<branch>` into your current branch.
- **When to use:** Integrating a completed feature branch into `development` or `main`.
- **Example:** `git switch main && git merge feature/cart`
- **Expected result:** Either a `Fast-forward` update or a new merge commit (`Merge made by the 'ort' strategy`).

---

## 4. Remote Commands

### `git remote`
- **Syntax:** `git remote -v` | `git remote add <name> <url>`
- **What it does:** Views or configures connections to remote repositories.
- **When to use:** Checking where `origin` points or adding an `upstream` remote for forks.
- **Example:** `git remote -v`
- **Expected result:** Displays fetch and push URLs for each remote.

---

## 5. Fetch vs Pull vs Push

### `git fetch`
- **Syntax:** `git fetch <remote>` (e.g., `git fetch origin`)
- **What it does:** Downloads new commits and branches from remote **without** modifying your local working branches.
- **When to use:** Safely inspecting what teammates pushed before merging.
- **Example:** `git fetch origin`
- **Expected result:** Updates `origin/main` and other remote-tracking references.

### `git pull`
- **Syntax:** `git pull` | `git pull --rebase`
- **What it does:** Runs `git fetch` followed by `git merge` (or `git rebase` with `--rebase`) into your current branch.
- **When to use:** Updating your current local branch with remote changes.
- **Example:** `git pull --rebase origin main`
- **Expected result:** Local branch is updated to match remote, replaying local commits on top if `--rebase` is used.

### `git push`
- **Syntax:** `git push -u <remote> <branch>` | `git push`
- **What it does:** Uploads your local commits to the remote repository (`-u` sets upstream tracking).
- **When to use:** Sharing your commits or opening a Pull Request.
- **Example:** `git push -u origin feature/cart`
- **Expected result:** `branch 'feature/cart' set up to track 'origin/feature/cart'.`
- **Warning:** Never run `git push --force` on shared branches (`main`, `develop`); use `--force-with-lease` only on your own feature branches if needed.

---

## 6. Rebase Commands

### `git rebase`
- **Syntax:** `git rebase <base-branch>` | `git rebase -i <commit>`
- **What it does:** Replays your current branch's commits one by one on top of `<base-branch>` (creating a clean linear history). `-i` opens interactive mode to reorder, edit, or squash commits.
- **When to use:** Updating a local feature branch with `main` before opening a PR, or cleaning up local commits.
- **Example:** `git rebase main`
- **Expected result:** `Successfully rebased and updated refs/heads/feature/cart.`
- **Warning:** **Golden Rule of Rebasing:** Never rebase commits that have already been pushed to a shared branch!

---

## 7. Stash Commands

### `git stash`
- **Syntax:** `git stash push -m "<note>"` | `git stash list` | `git stash pop` | `git stash apply`
- **What it does:** Temporarily saves uncommitted changes on a stack and cleans the working directory. `pop` restores and deletes the stash; `apply` restores and keeps it.
- **When to use:** Switching branches urgently when your current work isn't ready to commit.
- **Example:** `git stash push -m "wip: discount logic"`
- **Expected result:** `Saved working directory and index state On feature/cart: wip: discount logic`

---

## 8. Conflict Resolution Commands

### `git status` (during conflict)
- **What it does:** Lists files under `Unmerged paths` (`both modified`, `deleted by them`, etc.).

### `git add <resolved-file>`
- **What it does:** Marks a conflicted file as resolved after you remove `<<<<<<<`, `=======`, `>>>>>>>` markers and save the final code.

### `git merge --continue` / `git merge --abort`
- **What it does:** `--continue` finishes the merge commit after all conflicts are resolved and staged. `--abort` cancels the merge and restores the pre-merge state.

### `git rebase --continue` / `git rebase --abort`
- **What it does:** `--continue` resumes replaying remaining commits after resolving a conflict. `--abort` cancels the entire rebase safely.

---

## 9. Undo and Recovery Commands

### `git restore`
- **Syntax:** `git restore <file>` | `git restore --staged <file>`
- **What it does:** Discards unstaged changes in working directory, or unstages a file (`--staged`).
- **Warning:** `git restore <file>` permanently discards uncommitted edits in the working directory.

### `git commit --amend`
- **Syntax:** `git commit --amend -m "<new-message>"` | `git commit --amend --no-edit`
- **What it does:** Replaces the most recent commit (message and/or staged files).
- **Warning:** Only amend commits that have **not** been pushed to a shared branch.

### `git reset`
- **Syntax:** `git reset --soft <commit>` | `git reset --mixed <commit>` | `git reset --hard <commit>`
- **What it does:** Moves the branch pointer back to `<commit>`:
  - `--soft`: keeps changes staged.
  - `--mixed` (default): keeps changes unstaged in working directory.
  - `--hard`: **deletes** all uncommitted and commit changes after `<commit>`.
- **Warning:** `--hard` destroys uncommitted work! Check `git status` first.

### `git revert`
- **Syntax:** `git revert <commit>`
- **What it does:** Creates a **new** commit that reverses the changes of `<commit>`, without rewriting history.
- **When to use:** Safely undoing a commit that was already pushed to a shared branch.

### `git reflog`
- **Syntax:** `git reflog`
- **What it does:** Shows a local log of every `HEAD` movement (commits, checkouts, resets, rebases).
- **When to use:** Recovering "lost" commits after a bad `git reset --hard` or deleted branch.

### `git cherry-pick`
- **Syntax:** `git cherry-pick <commit-hash>`
- **What it does:** Copies a specific commit from another branch onto your current branch.
- **When to use:** Applying a single bugfix commit to a release branch without merging everything.

---

## 10. Log and History Commands

### `git log`
- **Syntax:** `git log --oneline --graph --all --decorate`
- **What it does:** Displays commit history with a visual branch graph.

### `git show`
- **Syntax:** `git show <commit-hash>`
- **What it does:** Displays the metadata and full diff of a single commit.

### `git bisect`
- **Syntax:** `git bisect start` → `git bisect bad` → `git bisect good <hash>` → `git bisect reset`
- **What it does:** Uses binary search to find the exact commit that introduced a bug.

---

## 11. Tag Commands

### `git tag`
- **Syntax:** `git tag -a v1.0.0 -m "Release 1.0.0"` | `git push origin v1.0.0`
- **What it does:** Marks a specific commit as a release version.

---

## 12. Professional Workflow Commands

- `git fetch --prune` — Cleans up stale remote-tracking branches deleted on GitHub.
- `git branch --merged` — Lists local branches already merged into the current branch (safe to delete).
- `git push origin --delete <branch>` — Deletes a merged feature branch on the remote.
