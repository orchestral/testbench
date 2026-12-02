# Dependency Bump Workflow

This GitHub Actions workflow automates the process of bumping `orchestra/testbench-core` and `laravel/framework` dependencies across all supported branches (7.x, 8.x, 9.x, 10.x, 11.x) with automatic changelog updates.

## Overview

The workflow performs the following tasks:

1. **Bump Dependencies Job**: 
   - Updates `composer.json` with the latest compatible versions of `orchestra/testbench-core` and `laravel/framework`
   - Creates a commit with proper commit message including Co-authored-by trailer
   - Pushes to a feature branch (`chore/bump-dependencies-{branch}`)
   - Optionally creates a pull request

2. **Update Changelog Job**:
   - Waits for dependencies to be bumped
   - Generates changelog entries with all testbench-core changes (Added/Changes/Fixes)
   - Includes proper formatting and version comparison links
   - Creates a commit with changelog updates
   - Pushes to a feature branch (`chore/changelog-dependencies-{branch}`)
   - Optionally creates a pull request

## How to Use

### Trigger Manually via GitHub UI

1. Go to the **Actions** tab in the GitHub repository
2. Select **"Bump Dependencies"** workflow
3. Click **"Run workflow"**
4. Choose whether to create PRs:
   - Select `true` (default) to automatically create pull requests
   - Select `false` to only push branches without creating PRs
5. Click **"Run workflow"**

### Trigger via GitHub CLI

```bash
gh workflow run bump-dependencies.yml -f create_prs=true
```

## Configuration

The workflow is pre-configured with the latest compatible versions for each branch:

| Branch | testbench-core | laravel/framework |
|--------|---|---|
| 7.x | 7.64.1 | 9.52.21 |
| 8.x | 8.45.1 | 10.50.2 |
| 9.x | 9.24.1 | 11.50.0 |
| 10.x | 10.16.2 | 12.74.0 |
| 11.x | 11.6.2 | 13.35.0 |

To update these versions, modify the `matrix.include` section in `.github/workflows/bump-dependencies.yml`.

## Output

When the workflow completes:

1. **Dependency Bump PRs** will be created:
   - Branch: `chore/bump-dependencies-{branch}`
   - Target: `{branch}`
   - Title: "Bump orchestra/testbench-core and laravel/framework for {branch}"

2. **Changelog Update PRs** will be created:
   - Branch: `chore/changelog-dependencies-{branch}`
   - Target: `{branch}`
   - Title: "Update changelog for dependency bump on {branch}"
   - Each entry includes all testbench-core changes with proper formatting

## Example

After running the workflow with `create_prs=true`, you'll get:

- PR #XXX: Bump dependencies for 7.x
- PR #XXX: Update changelog for 7.x
- PR #XXX: Bump dependencies for 8.x
- PR #XXX: Update changelog for 8.x
- ... and so on for all branches

## Notes

- The workflow runs jobs sequentially with `max-parallel: 1` to avoid race conditions
- If a PR already exists for a branch, the step will output "PR already exists"
- All commits include the Co-authored-by trailer for `github-actions[bot]`
- The workflow uses SSH for git operations (requires proper GitHub SSH setup)
- Both jobs must have `contents: write` and `pull-requests: write` permissions

## Troubleshooting

### PR creation fails
- Ensure the repository has proper GitHub token permissions
- Check that feature branches don't already have open PRs
- Review workflow logs for detailed error messages

### Changes not appearing
- Verify the versions in the workflow matrix match the actual latest versions
- Check that the branch exists and is accessible
- Ensure the repository is not read-only

### SSH issues
- Verify SSH keys are configured correctly on the runner
- Check GitHub SSH access from the runner environment
- Use HTTPS as fallback if needed

## Customization

To customize the workflow:

1. **Change version numbers**: Update the `testbench_version` and `framework_version` in the matrix
2. **Modify changelog format**: Edit the changelog entry generation steps
3. **Change branch list**: Add/remove entries from the matrix.include section
4. **Adjust parallelization**: Change `max-parallel` value (use with caution)
