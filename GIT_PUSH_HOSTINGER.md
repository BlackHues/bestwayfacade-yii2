# Git Push to Hostinger - Protecting db.php

## Step 1: Remove db.php from Git Tracking (If Already Committed)

If `config/db.php` is already tracked by Git, you need to untrack it first:

```bash
# Remove from Git tracking (but keep the local file)
git rm --cached config/db.php

# Commit this change
git add .gitignore
git commit -m "Add db.php to .gitignore to protect local database config"
```

## Step 2: Push to Git Repository

```bash
# Add all changes
git add .

# Commit changes
git commit -m "Your commit message here"

# Push to remote repository
git push origin main
# OR if your branch is named 'master'
git push origin master
```

## Step 3: Pull on Hostinger (SSH/Terminal)

**IMPORTANT:** Before pulling, make sure your Hostinger `config/db.php` is backed up or protected.

### Option A: Pull with Protection (Recommended)

```bash
# Navigate to your project directory on Hostinger
cd ~/domains/yourdomain.com/public_html
# OR
cd ~/public_html

# Stash your local db.php changes (if any)
git stash push config/db.php -m "Protect db.php"

# Pull the latest changes
git pull origin main
# OR
git pull origin master

# Restore your db.php (if it was stashed)
git stash pop
```

### Option B: Pull and Restore db.php Manually

```bash
# Navigate to your project directory
cd ~/domains/yourdomain.com/public_html

# Backup your current db.php
cp config/db.php config/db.php.backup

# Pull the latest changes
git pull origin main
# OR
git pull origin master

# Restore your db.php from backup
cp config/db.php.backup config/db.php

# Remove backup file
rm config/db.php.backup
```

### Option C: Use Git Update-Index (Best for Ongoing Protection)

**Run this ONCE on Hostinger** to tell Git to ignore changes to `db.php`:

```bash
# Navigate to your project directory
cd ~/domains/yourdomain.com/public_html

# Tell Git to ignore local changes to db.php (skip-worktree)
git update-index --skip-worktree config/db.php

# Now you can safely pull anytime
git pull origin main
# OR
git pull origin master
```

**To undo skip-worktree later (if needed):**
```bash
git update-index --no-skip-worktree config/db.php
```

## Step 4: Verify db.php on Hostinger

After pulling, verify that your `config/db.php` still has the correct Hostinger database credentials:

```bash
# Check the file contents
cat config/db.php
```

Make sure it has:
- Hostinger database host (usually `localhost` or provided by Hostinger)
- Hostinger database name
- Hostinger database username
- Hostinger database password

## Quick Command Summary

**On Your Local Machine:**
```bash
git add .
git commit -m "Your changes"
git push origin main
```

**On Hostinger (First Time Setup):**
```bash
cd ~/domains/yourdomain.com/public_html
git update-index --skip-worktree config/db.php
git pull origin main
```

**On Hostinger (Regular Pulls):**
```bash
cd ~/domains/yourdomain.com/public_html
git pull origin main
```

## Notes

- `config/db.php` is now in `.gitignore`, so it won't be committed or pulled
- The template file `config/db.php.example` is in the repository for reference
- If you need to update `db.php` on Hostinger, edit it directly on the server
- Always backup your `db.php` before major Git operations on Hostinger

