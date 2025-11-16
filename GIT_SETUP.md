# Git Configuration Guide

## Setting Git Username and Email

### Global Configuration (for all repositories on this computer):
```powershell
# Set your username
git config --global user.name "Your Name"

# Set your email
git config --global user.email "your.email@example.com"
```

### Local Configuration (for this repository only):
```powershell
# Set username for this repository only
git config user.name "Your Name"

# Set email for this repository only
git config user.email "your.email@example.com"
```

### View Current Configuration:
```powershell
# View all Git configuration
git config --list

# View only username and email
git config --global user.name
git config --global user.email
```

## Setting Up Password/Authentication

**Important**: Git no longer accepts passwords directly for GitHub/GitLab. You need to use **Personal Access Tokens (PATs)** or **SSH keys**.

### Option 1: Personal Access Token (Recommended for HTTPS)

1. **Create a Personal Access Token:**
   - **GitHub**: Go to Settings → Developer settings → Personal access tokens → Tokens (classic) → Generate new token
   - **GitLab**: Go to User Settings → Access Tokens → Create personal access token
   - Give it a name and select scopes (repo, workflow, etc.)
   - Copy the token (you won't see it again!)

2. **Store credentials using Windows Credential Manager:**
   ```powershell
   # Enable credential helper
   git config --global credential.helper manager-core
   ```

3. **When you push/pull, Git will prompt for credentials:**
   - Username: Your GitHub/GitLab username
   - Password: Paste your Personal Access Token (not your actual password)

### Option 2: SSH Keys (Recommended for security)

1. **Generate SSH key:**
   ```powershell
   ssh-keygen -t ed25519 -C "your.email@example.com"
   ```
   - Press Enter to accept default file location
   - Optionally set a passphrase (recommended)

2. **Copy your public key:**
   ```powershell
   cat ~/.ssh/id_ed25519.pub
   ```
   Or on Windows:
   ```powershell
   Get-Content ~/.ssh/id_ed25519.pub
   ```

3. **Add to GitHub/GitLab:**
   - **GitHub**: Settings → SSH and GPG keys → New SSH key
   - **GitLab**: User Settings → SSH Keys
   - Paste your public key

4. **Test connection:**
   ```powershell
   ssh -T git@github.com
   # or
   ssh -T git@gitlab.com
   ```

### Option 3: Store Token in URL (Not Recommended - Less Secure)

```powershell
git remote set-url origin https://YOUR_TOKEN@github.com/username/repo.git
```

## Quick Setup Commands

Run these commands in PowerShell to set up Git:

```powershell
# Add Git to PATH for this session
$env:Path += ";C:\Program Files\Git\bin"

# Set your identity (replace with your actual name and email)
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Enable credential helper
git config --global credential.helper manager-core

# Set default branch name to 'main'
git config --global init.defaultBranch main

# View your configuration
git config --list
```

## Making Git Available Permanently in PowerShell

To avoid adding Git to PATH every time, add it to your PowerShell profile:

```powershell
# Open your PowerShell profile
notepad $PROFILE

# Add this line:
$env:Path += ";C:\Program Files\Git\bin"

# Save and restart PowerShell
```

Or add it to Windows System PATH:
1. Search for "Environment Variables" in Windows
2. Edit "Path" under "System variables"
3. Add: `C:\Program Files\Git\bin`
4. Restart PowerShell

## Troubleshooting

**If Git commands still not found after adding to PATH:**
- Restart PowerShell completely
- Or use full path: `& "C:\Program Files\Git\bin\git.exe" --version`

**If authentication fails:**
- Make sure you're using a Personal Access Token, not your account password
- Clear stored credentials: `git credential-manager delete`
- Try SSH keys instead

