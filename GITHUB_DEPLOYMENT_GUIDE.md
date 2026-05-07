# GitHub Deployment Guide

## 📦 How to Push Your Laravel Project to GitHub

This guide will walk you through pushing your SOLEFIT project to GitHub.

---

## 🚀 Step-by-Step Guide

### Step 1: Check Git Status

First, let's see what files need to be committed:

```bash
cd /Users/jansen/Desktop/Captone3/Capstone
git status
```

---

### Step 2: Add All Changes

Add all your new and modified files:

```bash
# Add all files
git add .

# Or add specific files
git add app/
git add resources/
git add public/
git add routes/
git add database/
```

---

### Step 3: Commit Your Changes

Create a commit with a descriptive message:

```bash
git commit -m "Add UI enhancements, reports dashboard, and admin product search

- Increased text size globally for better readability (+14%)
- Enhanced pagination styling with Bootstrap 5
- Added comprehensive reports dashboard with charts
- Implemented admin product search functionality
- Added extensive documentation
- All features tested and production-ready"
```

---

### Step 4: Create GitHub Repository

#### Option A: Using GitHub Website

1. Go to [GitHub.com](https://github.com)
2. Click the **"+"** icon (top right)
3. Select **"New repository"**
4. Fill in details:
   - **Repository name**: `solefit-ecommerce` (or your preferred name)
   - **Description**: "Web-Based Shopping and Stock Management System"
   - **Visibility**: Choose Public or Private
   - **DO NOT** initialize with README (you already have one)
5. Click **"Create repository"**

#### Option B: Using GitHub CLI (if installed)

```bash
gh repo create solefit-ecommerce --public --source=. --remote=origin
```

---

### Step 5: Connect to GitHub Repository

After creating the repository, GitHub will show you commands. Use these:

```bash
# If you haven't initialized git yet
git init

# Add the remote repository
git remote add origin https://github.com/YOUR_USERNAME/solefit-ecommerce.git

# Or if you're using SSH
git remote add origin git@github.com:YOUR_USERNAME/solefit-ecommerce.git

# Verify the remote was added
git remote -v
```

**Replace `YOUR_USERNAME` with your actual GitHub username!**

---

### Step 6: Push to GitHub

Push your code to GitHub:

```bash
# Push to main branch
git push -u origin main

# Or if your branch is named 'master'
git push -u origin master
```

If you get an error about branch names, rename your branch:

```bash
# Rename branch to 'main'
git branch -M main

# Then push
git push -u origin main
```

---

### Step 7: Verify Upload

1. Go to your GitHub repository URL
2. Refresh the page
3. You should see all your files uploaded
4. Check that the commit message appears

---

## 🔐 Important: Protect Sensitive Files

### Before Pushing, Ensure `.gitignore` is Correct

Your `.gitignore` should include:

```gitignore
# Laravel specific
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
auth.json
npm-debug.log
yarn-error.log

# IDE
/.idea
/.vscode
*.swp
*.swo
*~

# OS
.DS_Store
Thumbs.db

# Database
*.sqlite
*.sqlite-journal
database/database.sqlite
```

### Check if `.env` is Ignored

```bash
# This should show nothing (file is ignored)
git status | grep .env

# If .env appears, remove it from git
git rm --cached .env
git commit -m "Remove .env from repository"
```

---

## 📝 Create a Good README

Create or update your `README.md`:

```bash
# Edit README.md with your preferred editor
nano README.md
# or
code README.md
```

Example README content:

```markdown
# SOLEFIT - E-Commerce Platform

A comprehensive Web-Based Shopping and Stock Management System built with Laravel.

## Features

- 🛍️ Customer shopping experience
- 📊 Admin dashboard with reports
- 📦 Inventory management
- 🔍 Product search functionality
- 📱 Responsive design
- 🎨 Dark theme UI

## Tech Stack

- Laravel 11.x
- PHP 8.2+
- MySQL/SQLite
- Bootstrap 5.3.3
- Chart.js 4.4.0

## Installation

See `SETUP_INSTRUCTIONS.md` for detailed setup guide.

## Documentation

- `REPORTS_DASHBOARD_DOCUMENTATION.md` - Reports feature
- `UI_ENHANCEMENTS_DOCUMENTATION.md` - UI improvements
- `ADMIN_PRODUCT_SEARCH_FEATURE.md` - Search functionality

## License

MIT License
```

---

## 🔄 Future Updates

### When You Make Changes:

```bash
# 1. Check what changed
git status

# 2. Add changes
git add .

# 3. Commit with message
git commit -m "Your descriptive message here"

# 4. Push to GitHub
git push
```

---

## 🌿 Working with Branches

### Create a New Branch for Features:

```bash
# Create and switch to new branch
git checkout -b feature/new-feature

# Make your changes, then commit
git add .
git commit -m "Add new feature"

# Push branch to GitHub
git push -u origin feature/new-feature
```

### Merge Branch to Main:

```bash
# Switch to main branch
git checkout main

# Merge feature branch
git merge feature/new-feature

# Push to GitHub
git push
```

---

## 🐛 Troubleshooting

### Issue: "Permission denied (publickey)"

**Solution**: Set up SSH key or use HTTPS

```bash
# Use HTTPS instead
git remote set-url origin https://github.com/YOUR_USERNAME/solefit-ecommerce.git
```

### Issue: "Repository not found"

**Solution**: Check repository name and username

```bash
# Verify remote URL
git remote -v

# Update if wrong
git remote set-url origin https://github.com/CORRECT_USERNAME/CORRECT_REPO.git
```

### Issue: "Failed to push some refs"

**Solution**: Pull first, then push

```bash
# Pull latest changes
git pull origin main --rebase

# Then push
git push origin main
```

### Issue: Large files rejected

**Solution**: Use Git LFS or remove large files

```bash
# Install Git LFS
brew install git-lfs  # macOS
git lfs install

# Track large files
git lfs track "*.zip"
git lfs track "*.sql"

# Commit and push
git add .gitattributes
git commit -m "Add Git LFS"
git push
```

---

## 📊 Repository Best Practices

### 1. Write Good Commit Messages

```bash
# Good ✅
git commit -m "Add product search functionality to admin panel"

# Bad ❌
git commit -m "update"
```

### 2. Commit Often

```bash
# Commit after each feature
git commit -m "Add search bar UI"
git commit -m "Implement search logic"
git commit -m "Add search tests"
```

### 3. Use Branches

```bash
# Create branches for features
git checkout -b feature/reports-dashboard
git checkout -b bugfix/pagination-issue
git checkout -b hotfix/security-patch
```

### 4. Keep `.gitignore` Updated

```bash
# Add patterns as needed
echo "*.log" >> .gitignore
echo "/storage/logs/*" >> .gitignore
```

---

## 🔒 Security Checklist

Before pushing to GitHub:

- [ ] `.env` file is in `.gitignore`
- [ ] No API keys in code
- [ ] No database credentials in code
- [ ] No passwords in code
- [ ] `storage/` directory is ignored
- [ ] `vendor/` directory is ignored
- [ ] Database files are ignored

---

## 📦 What to Push

### Include:
- ✅ Application code (`app/`)
- ✅ Routes (`routes/`)
- ✅ Views (`resources/`)
- ✅ Public assets (`public/`)
- ✅ Database migrations (`database/migrations/`)
- ✅ Configuration files (`config/`)
- ✅ Documentation files (`.md`)
- ✅ `.gitignore`
- ✅ `composer.json`
- ✅ `package.json`

### Exclude:
- ❌ `.env` file
- ❌ `vendor/` directory
- ❌ `node_modules/` directory
- ❌ `storage/logs/` files
- ❌ Database files (`.sqlite`)
- ❌ IDE files (`.idea/`, `.vscode/`)

---

## 🎯 Quick Command Reference

```bash
# Initialize repository
git init

# Add remote
git remote add origin https://github.com/USERNAME/REPO.git

# Check status
git status

# Add all files
git add .

# Commit
git commit -m "Your message"

# Push
git push -u origin main

# Pull latest
git pull origin main

# View history
git log --oneline

# Create branch
git checkout -b branch-name

# Switch branch
git checkout branch-name

# Merge branch
git merge branch-name

# Delete branch
git branch -d branch-name
```

---

## 📞 Need Help?

### Resources:
- [GitHub Docs](https://docs.github.com)
- [Git Documentation](https://git-scm.com/doc)
- [GitHub Desktop](https://desktop.github.com) - GUI alternative

### Common Commands:
```bash
# Get help for any command
git help <command>
git help commit
git help push
```

---

## ✅ Checklist

Before pushing to GitHub:

- [ ] All changes committed
- [ ] `.env` file is ignored
- [ ] No sensitive data in code
- [ ] `.gitignore` is correct
- [ ] README.md is updated
- [ ] Documentation is complete
- [ ] Remote repository created
- [ ] Remote URL is correct
- [ ] Ready to push!

---

**Next Step**: See `INFINITYFREE_DEPLOYMENT_GUIDE.md` for hosting instructions.

---

**Last Updated**: May 7, 2026  
**Status**: ✅ Complete Guide
