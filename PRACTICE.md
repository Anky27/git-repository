# Git Practice Exercises

Rule for every exercise: after each step run
`git status` and `git log --oneline --graph --all`
and look at what changed. Understanding that picture is the whole point.

## Setup (once)

1. Create an empty repo on GitHub named `git-practice` (no README).
2. In this folder:

```
git init -b main
git add .
git commit -m "Initial project"
git remote add origin <your-repo-url>
git push -u origin main
git switch -c development
git push -u origin development
```

From now on, treat `development` as your company's base branch.

---

## Exercise 1: Reproduce your branch-leak bug (most important)

Goal: see how a new branch carries another task's commits.

```
git switch development
git switch -c task-1
# edit backend/src/helpers.php: add a new function
git add backend/src/helpers.php
git commit -m "Add helper function"

# MISTAKE: creating the next branch while still on task-1
git switch -c task-2
git log development..HEAD
```

You will see task-1's commit inside task-2. That is the bug.
If you push and open a PR, it would include task-1's changes.

Now the correct way:

```
git switch development
git pull origin development
git switch -c task-2-correct
git log development..HEAD     # must print nothing
```

Repeat the correct routine 5 times until it is automatic:

```
git status                    # must be clean
git switch development
git pull origin development
git switch -c new-branch
git log development..HEAD     # must be empty
```

## Exercise 2: Check what a PR will contain

```
git switch task-1
git diff --name-only development...HEAD
git diff --stat development...HEAD
git log development..HEAD --oneline
```

Do this before every real PR. If a file appears that you did not mean to
change, find out why before pushing.

## Exercise 3: Stash

```
git switch -c stash-test development
# edit frontend/src/orders.ts (modified file)
# create a new file: frontend/src/scratch.ts (untracked file)
git status
git stash
git status                    # scratch.ts is still there!
git stash pop
git stash -u                  # now both are stashed
git status                    # clean
git stash list
git switch development
git switch stash-test
git stash pop                 # changes come back
```

Then: stash on one branch, switch to a different branch, pop there, and
see how the changes land on the wrong branch. Always check the branch name
before `git stash pop`.

## Exercise 4: Undo mistakes

Wrong commit message:
```
git commit --allow-empty -m "Fix typpo"
git commit --amend -m "Fix typo"
```

Committed the wrong file:
```
# edit two files, git add both, commit
git reset --soft HEAD~1       # undo commit, keep changes staged
git restore --staged <file>   # unstage the one you did not want
git commit -m "Only the right file"
```

Discard unwanted changes to a file:
```
git restore <file>
```

Recover a deleted branch:
```
git switch -c temp-work development
# make a commit
git switch development
git branch -D temp-work       # oops
git reflog                    # find the commit hash
git switch -c temp-work <hash>
```

## Exercise 5: Selective staging

```
# edit two different places in backend/src/OrderService.php
git add -p                    # answer y or n per chunk
git diff --staged             # check what will be committed
git status
```

Use this to keep debug code and unrelated edits out of commits.

## Exercise 6: Merge conflicts

```
git switch development
git switch -c conflict-a
# change formatPrice's return line in helpers.php one way, commit
git switch development
git switch -c conflict-b
# change the SAME line a different way, commit
git merge conflict-a          # conflict!
```

Open the file, read the `<<<<<<<`, `=======`, `>>>>>>>` markers, choose the
right result, remove the markers, then:

```
git add backend/src/helpers.php
git commit
```

Repeat 3 to 4 times. If you panic, `git merge --abort` returns you to before.

## Exercise 7: Rebase and squash

```
git switch -c cleanup development
# make 4 small commits: "wip", "fix", "fix 2", "typo"
git rebase -i development     # change pick to squash (s) for the last 3
git log --oneline
```

Also practice keeping a branch up to date:
```
git switch cleanup
git pull --rebase origin development
```

## Exercise 8: Investigate history

```
git log --oneline
git log -p backend/src/OrderService.php
git blame backend/src/OrderService.php
git show <commit-hash>
```

## Exercise 9: Full PR cycle on GitHub

1. Create a branch from a fresh `development`.
2. Make one small change (for example add a `shipped` filter helper).
3. Check `git status`, `git diff`, and `git diff --name-only development...HEAD`.
4. Push: `git push -u origin <branch>`.
5. Open a PR into `development` on GitHub.
6. Write a description: what changed, why, testing steps.
7. Read your own diff in the PR view and leave yourself a comment.
8. Merge it, then run the clean-start routine for the next task.

## Exercise 10: Simulate the review app naming mistake

Branch names must follow a rule. Invent one (for example `feature/short-name`,
max 20 characters). Create a branch with a wrong name, push it, then rename:

```
git branch -m old-name new-name
git push origin -u new-name
git push origin --delete old-name
```

Write your own checklist for branch naming and do it every time.

---

## Daily habit checklist

- `git status` before starting anything
- Update `development`, then branch from it
- `git log development..HEAD` right after branching (must be empty)
- `git diff --name-only` before every commit
- `git add <specific files>`, never `git add .` blindly
- `git diff --name-only development...HEAD` before opening a PR
