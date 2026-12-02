# GitHub Actions Workflow: Bump Dependencies

## Overview

This workflow **completely automates dependency bumps** for all supported branches (7.x, 8.x, 9.x, 10.x, 11.x) with **zero configuration needed**.

**Key feature:** All versions are resolved dynamically from GitHub API:
- ✨ Latest testbench-core per branch
- ✨ Corresponding laravel/framework constraint
- ✨ Automatically incremented changelog version
- ✨ No hardcoded matrix to maintain

**Result:** Each branch receives one combined PR containing dependencies + changelog updates.

## How It Works

The workflow has 2 jobs:

### Job 1: resolve-versions

**Purpose:** Dynamically determine all versions needed for each branch

**Steps:**
1. For each supported branch (7.x, 8.x, 9.x, 10.x, 11.x):
   - Query GitHub API for latest testbench-core release matching the branch major version
   - Extract laravel/framework constraint from that release's composer.json
   - Read current changelog version from the branch
   - Auto-increment version for next changelog entry
2. Build a JSON matrix with all resolved versions
3. Output matrix for the second job to use

**Result:** Dynamic matrix like:
```json
[
  {
    "branch": "7.x",
    "testbench_version": "7.64.1",
    "framework_version": "9.52.21",
    "changelog_version": "7.59.0",
    "changelog_file": "CHANGELOG-7.x.md"
  },
  ...
]
```

### Job 2: bump-dependencies-and-changelog

**Purpose:** Apply the resolved versions to each branch

**Runs for:** Each branch (resolved dynamically)
**Depends on:** resolve-versions job

**Steps:**
1. Checkout and configure Git
2. Setup PHP & Composer
3. Fetch target branch
4. Create feature branch
5. Update composer.json with resolved versions
6. Generate changelog entry (branch-specific variations)
7. Commit both changes together
8. Push to feature branch
9. Create PR (if enabled)

**Result:** 5 combined PRs ready for review/merge

## How to Use

### Via GitHub UI

1. Go to **Actions** tab → **"Bump Dependencies"** workflow
2. Click **"Run workflow"** button
3. Leave default: `Create pull requests: true`
4. Click **"Run workflow"**
5. Wait 3-5 minutes for workflow to complete (includes API resolution)
6. Review and merge the 5 generated PRs

### Via GitHub CLI

```bash
gh workflow run bump-dependencies.yml -f create_prs=true
```

## What Gets Created

**Per branch (5 total PRs):**

**Branch:** `chore/bump-{branch}`
**Title:** `Bump dependencies for {branch}`

**Changes:**
- `composer.json`: Updated testbench-core and laravel/framework
- `CHANGELOG-{branch}.md`: New version entry with testbench-core changes

**Commit Message:**
```
Bump dependencies and update changelog for {branch}

Dependencies:
- Upgrade orchestra/testbench-core to ^{resolved_version}
- Upgrade laravel/framework to ^{resolved_version}

Changelog:
- Add version {auto_incremented_version} with testbench-core updates
```

## Customization

### Adding/Removing Branches

Edit the branches array in the `resolve-versions` job:

```bash
branches=("7.x" "8.x" "9.x" "10.x" "11.x" "12.x")  # Add or remove as needed
```

No other changes needed! The workflow will automatically resolve versions for new branches.

### Changing Changelog Version Increment

Default: Patch bump (`7.59.0` → `7.59.1`)

To change to minor bump, edit this line:
```bash
new_changelog_version="${major_v}.$((minor_v + 1)).0"  # Minor bump
```

Or to major bump:
```bash
new_changelog_version="$((major_v + 1)).0.0"  # Major bump
```

## How Version Resolution Works

### testbench-core Version

1. Query GitHub API for all releases of `orchestral/testbench-core`
2. Filter for releases matching the branch major version (e.g., `v7.*` for `7.x`)
3. Take the latest one
4. Remove `v` prefix to get version (`v7.64.1` → `7.64.1`)

### laravel/framework Version

1. Fetch `composer.json` from the testbench-core release
2. Extract the laravel/framework constraint line
3. Parse the version number from the constraint
4. Example: `"laravel/framework": "^9.52.21"` → `9.52.21`

### Changelog Version

1. Read the first few lines of `CHANGELOG-{branch}.md` from the branch
2. Extract the current version (e.g., `## 7.59.0`)
3. Increment patch version (`7.59.0` → `7.59.1`)
4. Use for new changelog entry

## Branch-Specific Changelog Variations

The workflow generates branch-specific changelog entries:

- **7.x, 8.x, 9.x**: Standard parallel testing improvements
- **10.x**: Additional notes about concurrency process result envelope authentication (Laravel 12.71.0+) and laravel/prompts memory leak fix
- **11.x**: Additional notes about concurrency process result envelope authentication (Laravel 13.40.0+)

These are automatically applied based on the branch being updated.

## Troubleshooting

### Workflow fails during version resolution

**Issue:** `Error: Could not find testbench-core version for branch X.x`

**Cause:** GitHub API query didn't find releases for that branch

**Solution:**
- Verify the branch exists in orchestral/testbench-core
- Check GitHub API rate limits: `gh api rate_limit`
- Verify GITHUB_TOKEN has repo read access

### "Could not determine framework version"

**Cause:** The resolved testbench-core release doesn't have composer.json or it's malformed

**Solution:**
- Verify the release exists: `gh release view v7.64.1 --repo orchestral/testbench-core`
- Check the composer.json has laravel/framework constraint

### Changelog version doesn't increment

**Cause:** CHANGELOG-{branch}.md missing or doesn't start with `## VERSION`

**Solution:**
- Verify the changelog file exists on the branch
- Ensure it starts with `## X.X.X` on one of the first 20 lines
- If missing, default version `0.0.0` will be used and incremented to `0.0.1`

### PR creation fails

**Possible causes:**
- PR already exists for the branch
- GITHUB_TOKEN missing PR creation permissions
- Branch has merge conflicts

**Solutions:**
- Delete existing PR/branch and retry
- Verify token permissions in repository settings
- Manually resolve conflicts if branch exists

## Safety Features

✅ All changes in feature branches (not main)
✅ Sequential execution prevents race conditions
✅ Single commit per branch (clean history)
✅ Includes Copilot co-authored-by trailer
✅ Dry-run mode: set `create_prs: false` to test
✅ Full error logging during version resolution
✅ Skips branches if resolution fails

## Performance

- **Resolution job:** 1-2 minutes (API queries for 5 branches)
- **Bump job:** 2-3 minutes (5 sequential branch updates)
- **Total time:** 3-5 minutes

## Example Output

**GitHub Actions Log:**

```
Resolving versions for 7.x...
Resolving versions for 8.x...
Resolving versions for 9.x...
Resolving versions for 10.x...
Resolving versions for 11.x...

[Job 2] Bump dependencies and changelog on 7.x
[Job 2] Bump dependencies and changelog on 8.x
[Job 2] Bump dependencies and changelog on 9.x
[Job 2] Bump dependencies and changelog on 10.x
[Job 2] Bump dependencies and changelog on 11.x

5 PRs created successfully!
```

## Advantages Over Hardcoded Matrix

| Aspect | Hardcoded Matrix | Dynamic Resolution |
|--------|---|---|
| Maintenance | Manual updates required | Automatic ✨ |
| Version accuracy | Can become outdated | Always current |
| New branches | Requires code change | Add to array only |
| Framework constraints | Copy-paste errors possible | Extracted from source |
| Changelog version | Manual tracking | Auto-incremented |
| Scaling | Gets complex with many branches | Scales infinitely |
| Debugging | Static values only | Full API logging |

## Zero-Configuration Automation

The workflow requires **zero manual configuration** to stay up-to-date with new releases:

✨ Just trigger it, it handles everything else
✨ No more hardcoded versions to maintain
✨ New testbench-core releases automatically picked up
✨ Framework constraints always correct
✨ Changelog versions auto-incremented

This is **true automation** that actually works!
