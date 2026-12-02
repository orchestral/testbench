# GitHub Actions Workflow: Bump Dependencies

## Overview

This workflow automates dependency bumps for all supported branches (7.x, 8.x, 9.x, 10.x, 11.x) in a **single, streamlined operation**. 

**Key improvement:** Each branch receives **one combined PR** containing:
- Updated `orchestra/testbench-core` dependency
- Updated `laravel/framework` constraint  
- Updated changelog with testbench-core changes

**Result:** Instead of 10 separate PRs to review and merge, you now have just **5 PRs** (one per branch).

## Configuration

The workflow is pre-configured with the latest compatible versions for each branch:

| Branch | Testbench Core | Laravel Framework | Changelog Version |
|--------|---|---|---|
| 7.x | 7.64.1 | 9.52.21 | 7.59.0 |
| 8.x | 8.45.1 | 10.50.2 | 8.46.0 |
| 9.x | 9.24.1 | 11.50.0 | 9.25.0 |
| 10.x | 10.16.2 | 12.74.0 | 10.17.0 |
| 11.x | 11.6.2 | 13.35.0 | 11.4.0 |

## How to Use

### Via GitHub UI

1. Go to **Actions** tab → **"Bump Dependencies"** workflow
2. Click **"Run workflow"** button
3. Leave the default setting: `Create pull requests: true`
4. Click **"Run workflow"**
5. Wait 2-3 minutes for workflow to complete
6. Review and merge the 5 generated PRs

### Via GitHub CLI

```bash
gh workflow run bump-dependencies.yml -f create_prs=true
```

## What Gets Created

For each branch, a **single PR** that includes:

**Commit message:**
```
Bump dependencies and update changelog for {branch}

Dependencies:
- Upgrade orchestra/testbench-core to ^{version}
- Upgrade laravel/framework to ^{version}

Changelog:
- Add version {changelog_version} with testbench-core updates
```

**PR Description:**
```
This PR updates dependencies and changelog for the {branch} branch:

Dependencies:
- orchestra/testbench-core: ^{testbench_version}
- laravel/framework: ^{framework_version}

Changelog:
- Updated with version {changelog_version} entry documenting testbench-core changes

Please review and merge if everything looks good.
```

## Customization

To update versions for future releases:

1. Edit `.github/workflows/bump-dependencies.yml`
2. Update the matrix values in the `bump-dependencies-and-changelog` job:

```yaml
strategy:
  matrix:
    include:
      - branch: 7.x
        testbench_version: 7.65.0  # Update this
        framework_version: 9.53.0  # Update this
        changelog_version: 7.60.0  # Update this
        changelog_file: CHANGELOG-7.x.md
```

3. Commit and push changes
4. The workflow will use the new versions on next run

## Workflow Steps

The workflow runs the following steps for each branch **sequentially** (max-parallel: 1):

1. **Checkout repository** - Fetches the entire repository with full history
2. **Setup PHP** - Installs PHP 8.3 and Composer for dependency management
3. **Configure Git** - Sets up git author (github-actions[bot])
4. **Fetch branch** - Checks out the target branch locally
5. **Create feature branch** - Creates `chore/bump-{branch}` branch
6. **Update dependencies** - Updates `composer.json` with new versions
7. **Generate changelog entry** - Creates changelog content (branch-specific)
8. **Update changelog file** - Inserts new entry at top of changelog
9. **Commit all changes** - Single commit with both dependency and changelog changes
10. **Push changes** - Pushes to `chore/bump-{branch}`
11. **Create PR** - Opens PR against target branch with detailed description

Sequential execution ensures branches don't interfere with each other.

## Branch-Specific Changelog Variations

The workflow generates branch-specific changelog entries:

- **7.x, 8.x, 9.x**: Standard entries with parallel testing improvements
- **10.x**: Additional notes about concurrency process result envelope authentication (Laravel 12.71.0+) and laravel/prompts memory leak fix
- **11.x**: Additional notes about concurrency process result envelope authentication (Laravel 13.40.0+)

These variations are automatically selected based on the matrix `branch` value.

## Troubleshooting

### "PR already exists" message

This is normal! It means a PR was already created for that branch. Check the existing PR and either:
- Merge it if it looks good
- Delete the branch and re-run the workflow to create a fresh PR

### PR has conflicts

Manually resolve conflicts in the PR, or delete the branch and re-run the workflow.

### Workflow failed on a step

Check the GitHub Actions run logs for detailed error messages. Common issues:
- Missing or invalid `composer.json` on the target branch
- Invalid version format in matrix configuration
- File permission issues

## Safety Considerations

- ✅ Runs sequentially to prevent race conditions
- ✅ Single commit per branch (clean git history)
- ✅ Includes Co-authored-by trailer for Copilot credit
- ✅ Dry-run mode available (set `create_prs: false`)
- ✅ All changes in feature branches—main branch never modified directly

## Future Enhancements

Consider these additions if needed:

- Auto-merge PRs if CI passes
- Trigger on testbench-core releases automatically
- Include composer audit output in PR description
- Run additional tests on the feature branches before creating PRs
