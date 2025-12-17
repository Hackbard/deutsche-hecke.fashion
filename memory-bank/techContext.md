# Technical Context

## Technologie-Stack

### Core Framework
- **Laravel**: Version 11.0
- **PHP**: Version 8.2 oder höher
- **Bagisto**: E-Commerce Framework auf Laravel-Basis

### Development Tools
- **Laravel Sail**: Docker-basierte Entwicklungsumgebung
  - Container: PHP 8.3, MySQL 8.0, Redis, Elasticsearch, Kibana, Mailpit
  - Zugriff über `./vendor/bin/sail` oder `sail` Alias
- **Laravel Pint**: Code-Formatting Tool
  - Preset: `laravel`
  - Zusätzliche Regel: `binary_operator_spaces` mit `=>` Alignment
  - Konfiguration: `pint.json`

### Datenbank & Services
- **MySQL**: Version 8.0
- **Redis**: Für Caching und Sessions
- **Elasticsearch**: Version 7.17.0 für Suche
- **Kibana**: Für Elasticsearch-Visualisierung

### Package-Management
- **Composer**: PHP Dependency Manager
- **NPM**: JavaScript Dependency Manager (für Frontend)

## Code-Standards

### Laravel Pint
- **Preset**: Laravel (entspricht PSR-12)
- **Ausführung**: `./vendor/bin/sail pint` oder `sail pint`
- **Konfiguration**: `pint.json` im Projekt-Root

### PHP Standards
- **PSR-12**: Extended Coding Style Guide
- **Type Declarations**: Verwendung moderner PHP 8.2+ Features
- **Keine Legacy-Syntax**: Kein `var`, `require_once` in Klassen, etc.

## Docker Setup

### Sail Services
- `laravel.test`: Haupt-Application Container (PHP 8.3)
- `mysql`: Datenbank
- `redis`: Cache/Sessions
- `elasticsearch`: Such-Engine
- `kibana`: Elasticsearch Dashboard
- `mailpit`: Mail Testing

### Ports
- Application: `80` (konfigurierbar über `APP_PORT`)
- Vite: `5173` (konfigurierbar über `VITE_PORT`)
- MySQL: `3306` (konfigurierbar über `FORWARD_DB_PORT`)
- Redis: `6379` (konfigurierbar über `FORWARD_REDIS_PORT`)
- Mailpit: `1025` (SMTP), `8025` (Dashboard)

## Package-Architektur

### Bagisto Core Packages
Alle unter `packages/Webkul/*`:
- Admin, Attribute, BookingProduct, CartRule, CatalogRule
- Category, Checkout, CMS, Core, Customer
- DataGrid, DataTransfer, DebugBar, FPC, GDPR
- Inventory, MagicAI, Marketing, Notification
- Paypal, Payment, Product, Rule, Sales
- Shipping, Shop, Sitemap, SocialLogin, SocialShare
- Tax, Theme, User

### Custom Packages
Unter `packages/Webkult/*`:
- `ShirtIGoImporter`: Custom Import-Funktionalität

## Autoloading

- App-Code: `App\` → `app/`
- Webkul Packages: `Webkul\*` → `packages/Webkul/*/src`
- Custom Packages: `Webkult\*` → `packages/Webkult/*/src`
- Tests: `Tests\` → `tests/`
