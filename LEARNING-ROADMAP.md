# Complete Git & GitHub Mastery – Learning Roadmap

This roadmap takes you from **absolute beginner** to **advanced professional** using interactive, hands-on lessons and real-world scenarios.

---

## Level 1 – Git Fundamentals
- What is Git and why do we use it?
- Git vs GitHub
- Repository, working directory, staging area, and commit
- Install and configure Git (`user.name`, `user.email`, `init.defaultBranch`, editor)
- `git init`, `git clone`, `git status`
- `git add`, `git commit`, `git log`
- `git diff` and `git show`
- Understanding Git history
- Understanding `.gitignore`

## Level 2 – Branching and Merging
- What are branches and why do we need them?
- `git branch`, `git switch`, `git checkout`
- Create, rename, and delete branches
- `git merge`
- Fast-forward merge
- Three-way merge
- Feature branch workflow
- Main / development / feature branch strategies
- Merge remote branches
- Understanding `HEAD` and detached `HEAD`

## Level 3 – Remote Repository Management
- `git remote`
- `git fetch` vs `git pull`
- `git push`
- `git pull --rebase`
- Tracking branches and upstream branches
- `origin` vs `upstream`
- Working with multiple remotes
- Handling rejected pushes
- Handling non-fast-forward errors

## Level 4 – Merge Conflict Mastery
- What causes merge conflicts?
- Conflicts during `git merge`, `git pull`, and `git rebase`
- Same-line modifications vs different-line modifications
- File deletion vs file modification (modify/delete conflicts)
- File rename conflicts
- Add/add conflicts
- Conflicts involving multiple files
- Resolving conflicts using VS Code
- Understanding conflict markers (`<<<<<<<`, `=======`, `>>>>>>>`)
- `git status` during conflict resolution
- `git add` after resolving conflicts
- `git merge --continue` & `git merge --abort`
- `git rebase --continue` & `git rebase --abort`

## Level 5 – Advanced Git Operations
- `git stash`, `git stash pop`, `git stash apply`
- `git cherry-pick`
- `git rebase` and interactive rebase (`git rebase -i`)
- `git reset --soft`, `git reset --mixed`, `git reset --hard`
- `git revert`
- Differences between `reset`, `revert`, and `rebase` (and when to use each)
- `git reflog`
- `git tag`
- `git bisect`
- Amend previous commits (`git commit --amend`)
- Squash commits
- Recover deleted commits & accidentally deleted files
- Undo incorrect merges & undo pushed commits safely
- Clean up branches

## Level 6 – Professional Team Workflows
- GitHub Pull Requests & code review workflow
- Feature branch workflow
- GitFlow
- Trunk-based development
- Handling multiple developers working on the same files
- Keeping feature branches updated & resolving conflicts before creating PRs
- Squash merge vs merge commit vs rebase merge
- Branch protection, release branches, and hotfix workflow
- Commit message conventions & Conventional Commits

## Level 7 – Real-World Troubleshooting
- Branch is behind `origin` by N commits / ahead of `origin` / diverged
- Push rejected because of non-fast-forward
- Local changes would be overwritten by merge / uncommitted changes during checkout
- Accidentally committed to or pushed to the wrong branch
- Deleted an important commit / accidentally ran `git reset --hard`
- Merge conflicts after pulling / rebase conflicts
- Detached `HEAD`
- Untracked files and ignored files
- Large files accidentally committed
- Wrong commit message / undo the last commit
- Compare local and remote files

---

## Progressive Real-Time Challenges

1. **Challenge 1:** Create a repository and make your first commit.
2. **Challenge 2:** Create a feature branch and merge it into `development`.
3. **Challenge 3:** Modify the same file in two branches and resolve the resulting conflict.
4. **Challenge 4:** Simulate two developers pushing changes to the same remote branch.
5. **Challenge 5:** Your local branch is behind the remote by three commits. Update it safely.
6. **Challenge 6:** Your local branch and remote branch have diverged. Fix the situation.
7. **Challenge 7:** Accidentally commit to the wrong branch. Recover the changes.
8. **Challenge 8:** Undo a pushed commit without rewriting shared history.
9. **Challenge 9:** Resolve multiple merge conflicts across multiple files.
10. **Challenge 10:** Complete an end-to-end feature branch workflow with a Pull Request.

git Difference 