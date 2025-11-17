# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Git operations support with console commands and service layer
- `api:git:clone` command for cloning repositories
- `api:git:fetch` command for fetching updates
- `api:git:pull` command for pulling changes
- `api:git:commit` command for committing changes
- `api:git:push` command for pushing commits
- `Dingo\Api\Contract\Git\Service` interface for git operations
- `Dingo\Api\Git\GitService` implementation with full git support
- Comprehensive git commands documentation in `docs/GIT_COMMANDS.md`
- Complete test suite for git operations in `tests/Git/GitServiceTest.php`

### Features
- Clone repositories with options: branch, depth, single-branch, recursive
- Fetch from repositories with options: remote, branch, prune, all
- Pull with options: remote, branch, rebase, no-commit, ff-only
- Commit with options: all, amend, no-verify, custom author
- Push with options: remote, branch, force, set-upstream, tags, all
- Repository validation and status checking
- Configurable timeout for git operations (default: 300 seconds)
- Structured return values with success status, output, errors, and exit codes

## [2.0.0] - Previous Release

See previous releases for historical changes.
