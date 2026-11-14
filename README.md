# Apilex

**Apilex** automatically generates OpenAPI 3.1.0 specification and interactive documentation for Laravel projects without requiring you to manually write PHPDoc annotations or attributes.

## Author & Maintainer

Developed and maintained by **Ali Aslani** ([me@aliaslani.dev](mailto:me@aliaslani.dev)).

## Introduction

The main objective of **Apilex** is to generate precise, zero-config API documentation directly from your code implementation.

This allows developers to focus on writing clean code and avoiding tedious manual annotations that frequently become outdated. By analyzing your codebase dynamically, **Apilex** keeps your API documentation always in sync with your real endpoints.

## Features

- 🚀 **Zero-Config**: Generates docs without mandatory code annotations.
- ⚡ **OpenAPI 3.1.0 Standard**: Outputs strict, standardized schema definitions.
- 🎨 **Interactive UI**: Built-in documentation UI viewer out-of-the-box.
- 📦 **Laravel Support**: Supports Laravel 10.x, 11.x, 12.x, and 13.x.

## Installation

You can install the package via Composer:

```shell
composer require aliaslani/apilex
```

## Usage

After installation, the following default routes will be available in your application:

- `/docs/api` - Interactive UI viewer for your API documentation.
- `/docs/api.json` - OpenAPI specification document in JSON format.

## Authentication

The docs are protected by a login page (`/docs/login`). Configure it in `.env`:

```dotenv
API_DOCS_USERNAME=your-username
API_DOCS_PASSWORD=your-password   # plain text or a bcrypt/argon hash
API_DOCS_TOKEN=optional-token     # sent via `X-Api-Docs-Token` or `Authorization: Bearer`
```

- In the `local` environment `admin` / `secret` are used when no credentials are set. In any other environment login is refused until both are configured.
- Login attempts are throttled (`api-docs.auth.max_attempts` per minute, default 5).
- Tokens are never accepted in the query string.
- Access can also be granted via the `viewApiDocs` gate.

## License

The MIT License (MIT). Please see [LICENSE.md](LICENSE.md) for more information.
