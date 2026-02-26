# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- Initial release of WebMcpBundle
- `#[AsWebMcpTool]` attribute to expose controller routes as Web MCP tools
- `WebMcpInput` value object for defining tool input parameters
- `webmcp_tools()` Twig function to render the JavaScript registration
- Support for GET (query params + path params) and POST (JSON body) methods
- `mapTo` option for mapping input names to route parameters
- Compile-time validation for duplicate tool names and missing route names
- PHPStan, PHP-CS-Fixer, and PHPUnit configuration
