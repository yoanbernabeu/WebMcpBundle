# Contributing to WebMcpBundle

Thank you for considering contributing to WebMcpBundle! Here are a few guidelines to help you get started.

## Getting Started

1. Fork the repository
2. Clone your fork locally
3. Install dependencies:

```bash
composer install
```

## Development Workflow

### Running the full QA suite

```bash
composer test:all
```

This runs PHPStan, PHP-CS-Fixer (dry-run), and PHPUnit in sequence.

### Running tests only

```bash
composer test:fast
```

### Fixing code style

```bash
composer test:cs-fix
```

## Pull Request Process

1. Create a feature branch from `main`:
   ```bash
   git checkout -b feature/my-feature
   ```
2. Make your changes
3. Ensure all tests pass: `composer test:all`
4. Commit with a clear message describing the change
5. Push to your fork and open a Pull Request

### PR Guidelines

- Keep PRs focused on a single change
- Update the README if your change affects usage
- Add tests for new features or bug fixes
- Follow the existing code style (enforced by PHP-CS-Fixer)

## Reporting Bugs

Open a [GitHub issue](https://github.com/yoanbernabeu/WebMcpBundle/issues/new?template=bug_report.yml) with:

- Steps to reproduce
- Expected behavior
- Actual behavior
- PHP/Symfony versions

## Suggesting Features

Open a [GitHub issue](https://github.com/yoanbernabeu/WebMcpBundle/issues/new?template=feature_request.yml) describing:

- The use case
- The proposed solution
- Alternatives you considered

## Code of Conduct

This project follows the [Contributor Covenant](CODE_OF_CONDUCT.md). By participating, you are expected to uphold this code.
