# DDEV Drupal 10 Boilerplate

[![CI](https://github.com/cdelhierro5/ddev-drupal-boilerplate/actions/workflows/ci.yml/badge.svg)](https://github.com/cdelhierro5/ddev-drupal-boilerplate/actions/workflows/ci.yml)


> Drupal 10 local development environment ready in 3 commands.  
> Built and maintained by [Carlos Del Hierro](https://www.carlosdelhierro.dev) — Drupal Senior Developer with 15+ years of experience.

[![Drupal](https://img.shields.io/badge/Drupal-10.x-0678BE?style=flat-square&logo=drupal)](https://www.drupal.org)
[![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?style=flat-square&logo=php)](https://www.php.net)
[![DDEV](https://img.shields.io/badge/DDEV-1.22+-02A5D5?style=flat-square)](https://ddev.readthedocs.io)
[![License](https://img.shields.io/badge/License-GPL--2.0-blue?style=flat-square)](LICENSE)

---

## What this is

A production-grade Drupal 10 boilerplate built around DDEV that eliminates the repetitive work of setting up a new Drupal project. Instead of spending 20–30 minutes configuring Docker, Composer, settings files, and modules every time, you run three commands and have a fully working local environment with sensible defaults.

This is the starting point I use for all my Drupal projects. Every decision — from PHP version to the modules included — comes from real project experience.

---

## Table of contents

- [Stack](#stack)
- [Pre-installed modules](#pre-installed-modules)
- [Requirements](#requirements)
- [Quick start](#quick-start)
- [Custom DDEV commands](#custom-ddev-commands)
- [Project structure](#project-structure)
- [Settings files explained](#settings-files-explained)
- [Development workflow](#development-workflow)
- [Working with configuration](#working-with-configuration)
- [Xdebug setup](#xdebug-setup)
- [Creating your first custom module](#creating-your-first-custom-module)
- [Adding optional services](#adding-optional-services)
- [Production checklist](#production-checklist)
- [FAQ](#faq)

---

## Stack

| Component | Version | Notes |
|-----------|---------|-------|
| Drupal | 10.x (latest stable) | Auto-updated via Composer |
| PHP | 8.3 | Configured in `.ddev/config.yaml` |
| MySQL | 8.0 | InnoDB, utf8mb4 |
| Web server | Nginx-FPM | Faster than Apache for Drupal |
| Composer | 2.x | With `--optimize-autoloader` |
| Drush | 12.x | Runs inside the container |
| DDEV | ≥ 1.22 | Required for custom commands |

---

## Pre-installed modules

### Always enabled (production-safe)

| Module | Purpose |
|--------|---------|
| `admin_toolbar` + `admin_toolbar_tools` | Dropdown admin menu — saves clicks on every admin task |
| `pathauto` + `token` | Automatic URL aliases (e.g. `/blog/my-article-title`) |
| `metatag` | SEO meta tags manageable from the UI |
| `redirect` | Automatic 301 redirects when node paths change |
| `scheduler` | Schedule content publication and unpublication |
| `content_moderation` | Editorial workflows (draft → review → published) |

### Development only

| Module | Purpose |
|--------|---------|
| `devel` | `kpr()`, `ksm()`, variable inspection |
| `stage_file_proxy` | Serves production files locally without downloading them |

---

## Requirements

Before starting, make sure you have:

**Docker Desktop** (macOS/Windows) or **Docker Engine** (Linux)
→ [Download Docker Desktop](https://www.docker.com/products/docker-desktop/)

**DDEV** ≥ 1.22
→ [Installation guide](https://ddev.readthedocs.io/en/stable/#installation)
→ Quick install on macOS: `brew install ddev/ddev/ddev`

**Composer** ≥ 2.0
→ [Download Composer](https://getcomposer.org/download/)

> Composer runs inside the DDEV container via `ddev composer`, so a local install is optional. However, having it locally speeds up the first run due to cache reuse.

---

## Quick start

```bash
# 1. Clone and rename to your project
git clone https://github.com/cdelhierro5/ddev-drupal-boilerplate.git my-project
cd my-project

# Optional: change the project name in .ddev/config.yaml before starting
# name: my-project  →  your site will be at https://my-project.ddev.site

# 2. Start DDEV containers
ddev start

# 3. Run the full install
ddev drupal-setup
```

The `drupal-setup` command handles everything: requirement checks → `composer install` → Drupal install → settings files → modules → config export → cache rebuild.

At the end you'll see:

```
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  ✔ READY — Total: 47s
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  🌐  https://my-project.ddev.site/user/reset/...
  👤  admin
  🔑  admin
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
  ⚠  Change credentials before deploying to production!
```

---

## Custom DDEV commands

Commands live in `.ddev/commands/web/` and run inside the container.

### `ddev drupal-setup`

Full installation from scratch. Run once per project setup.

Checks requirements → installs Composer dependencies → installs Drupal → copies settings files → enables modules → exports config.

### `ddev drupal-reset`

Drops the database and reinstalls from scratch. Prompts for confirmation.

```bash
ddev drupal-reset
# Prompts: "Are you sure? Type 'yes' to continue"
```

### `ddev drupal-maintain <action>`

```bash
ddev drupal-maintain cache         # Clear all caches (drush cr)
ddev drupal-maintain update        # Run DB updates + cache rebuild
ddev drupal-maintain config-import # Import config from /config/sync
ddev drupal-maintain config-export # Export config to /config/sync
```

---

## Project structure

```
ddev-drupal-boilerplate/
│
├── .ddev/                              # DDEV configuration
│   ├── config.yaml                     # PHP version, MySQL, hostname
│   ├── docker-compose.override.yaml    # Optional: Redis, Elasticsearch
│   └── commands/web/
│       ├── drupal-setup                # Full install script
│       ├── drupal-maintain             # Maintenance tasks
│       └── drupal-reset                # Drop DB and reinstall
│
├── config/
│   └── sync/                           # Drupal config YAML — commit this
│
├── web/                                # Drupal webroot
│   ├── core/                           # Drupal core (gitignored)
│   ├── modules/
│   │   ├── contrib/                    # Contrib modules (gitignored)
│   │   └── custom/                     # ← Your custom modules go here
│   ├── themes/
│   │   ├── contrib/                    # Contrib themes (gitignored)
│   │   └── custom/                     # ← Your custom themes go here
│   └── sites/default/
│       ├── settings.example.php        # Template — copy to settings.php
│       ├── settings.local.example.php  # Dev overrides — copy to settings.local.php
│       ├── settings.php                # Gitignored — generated by drupal-setup
│       └── files/                      # Gitignored — user-uploaded files
│
├── composer.json
├── .gitignore
└── README.md
```

---

## Settings files explained

### `settings.example.php`

Template for `settings.php`. Contains the DDEV database connection (reads from Docker environment variables), config sync directory, trusted host patterns, and file paths. The `drupal-setup` command copies this automatically — you rarely need to edit it manually.

### `settings.local.example.php`

Local dev overrides. When active, it:

- Disables CSS/JS aggregation so you see changes immediately
- Enables verbose error reporting
- Disables render, page, and dynamic page caches
- Enables Twig debug mode (shows template suggestions in HTML comments)

Each developer has their own copy, which is gitignored.

```bash
# Enable dev mode manually (drupal-setup does this automatically)
cp web/sites/default/settings.local.example.php web/sites/default/settings.local.php
```

---

## Development workflow

### Daily workflow

```bash
ddev start           # Start containers

# Make changes → if you touched config in the UI:
ddev drupal-maintain config-export
git add config/sync
git commit -m "feat: add new field to article content type"

ddev stop            # End of day
```

### After pulling changes from a colleague

```bash
git pull
ddev start
ddev drush composer install           # If composer.json changed
ddev drupal-maintain update           # Run any new DB updates
ddev drupal-maintain config-import    # Apply config from colleagues
```

---

## Working with configuration

Drupal's configuration management lets you version-control all site settings — content types, fields, views, roles, permissions — as YAML files in `/config/sync`.

```bash
# Export current DB config to files
ddev drupal-maintain config-export

# Import files into DB
ddev drupal-maintain config-import

# Check what's different between DB and files
ddev drush config:status
```

> **Best practice:** Always export before committing and import after pulling. Treat config YAML exactly like code.

---

## Xdebug setup

Xdebug is installed but disabled by default (it reduces performance significantly).

```bash
ddev xdebug on    # Enable
ddev xdebug off   # Disable
```

**PHPStorm:**
Settings → PHP → Servers → Add server: Host `127.0.0.1`, Port `80`, Debugger `Xdebug`. Enable path mappings: local project root → `/var/www/html`. Start listening and run `ddev xdebug on`.

**VS Code:**
Install the [PHP Debug extension](https://marketplace.visualstudio.com/items?itemName=xdebug.php-debug) and add to `.vscode/launch.json`:

```json
{
  "version": "0.2.0",
  "configurations": [
    {
      "name": "Listen for Xdebug",
      "type": "php",
      "request": "launch",
      "port": 9003,
      "pathMappings": {
        "/var/www/html": "${workspaceFolder}"
      }
    }
  ]
}
```

---

## Creating your first custom module

```bash
# Generate a module scaffold interactively
ddev drush generate module

# Generate specific components
ddev drush generate controller
ddev drush generate service
ddev drush generate event-subscriber
ddev drush generate plugin:block
```

Place your module in `web/modules/custom/your_module/`. Minimum files:

```
web/modules/custom/my_module/
├── my_module.info.yml    # Module metadata and dependencies
├── my_module.module      # Hook implementations (optional)
└── src/                  # PSR-4 classes (Services, Plugins, Forms...)
```

Enable it:

```bash
ddev drush en my_module -y
ddev drush cr
```

---

## Adding optional services

Uncomment in `.ddev/docker-compose.override.yaml` to enable:

### Redis (cache backend)

```yaml
services:
  redis:
    image: redis:7-alpine
    expose:
      - "6379"
```

Then in `settings.local.php`:

```php
$settings['cache']['default'] = 'cache.backend.redis';
$settings['redis.connection']['host'] = 'redis';
```

Install the Drupal Redis module: `ddev composer require drupal/redis`

---

## Production checklist

Before going live:

- [ ] Generate a unique hash salt: `ddev drush php-eval 'echo \Drupal\Component\Utility\Crypt::randomBytesBase64(55);'`
- [ ] Update `trusted_host_patterns` with your real domain
- [ ] Disable `devel` and `stage_file_proxy`
- [ ] Enable CSS/JS aggregation: `drush config:set system.performance css.preprocess 1`
- [ ] Enable page caching: `drush en internal_page_cache dynamic_page_cache big_pipe -y`
- [ ] Set correct file permissions on `web/sites/default/`
- [ ] Point document root to `web/` — not the project root
- [ ] Set up cron: `*/15 * * * * /path/to/vendor/bin/drush cron`

---

## FAQ

**Q: Can I change the PHP version?**
Edit `php_version` in `.ddev/config.yaml` and run `ddev restart`.

**Q: Can I use Apache instead of Nginx?**
Change `webserver_type: nginx-fpm` to `webserver_type: apache-fpm` in `.ddev/config.yaml`.

**Q: My site name shows as "drupal-boilerplate". How do I change it?**
Edit the `name` field in `.ddev/config.yaml` before `ddev start`. Your site will be at `https://your-name.ddev.site`.

**Q: Can I use this with an existing Drupal project?**
Yes. Copy the `.ddev/` folder into your project, adjust `config.yaml` if needed, and run `ddev start`. Skip `ddev drupal-setup` if you already have a database — run `ddev drupal-maintain config-import` instead.

**Q: How do I use a different Drupal profile (e.g. minimal)?**
Edit `.ddev/commands/web/drupal-setup` and change the profile in the `drush site:install` call.

---

## Author

**Carlos Del Hierro** — Drupal Senior Developer
🌐 [carlosdelhierro.dev](https://www.carlosdelhierro.dev)
💼 [LinkedIn](https://www.linkedin.com/in/carlosdelhierrodev)
🐙 [GitHub](https://github.com/cdelhierro5)

---

## License

GPL-2.0-or-later — same license as Drupal core.
