# Project Brief

## Projekt-Identität

**deutsche-hecke.fashion** ist eine **Bagisto E-Commerce Installation** auf Basis von **Laravel 11**.

## Kern-Technologien

- **Framework**: Laravel 11
- **E-Commerce**: Bagisto
- **PHP Version**: 8.2+
- **Development Environment**: Laravel Sail (Docker)
- **Code Standards**: Laravel Pint (PSR-12)

## Entwicklungsumgebung

- **Docker**: Laravel Sail wird für die lokale Entwicklung verwendet
- **Code Formatting**: Laravel Pint mit Laravel Preset
- **Standards**: PSR-12 Code-Standards werden strikt eingehalten

## Projekt-Struktur

- **Packages**: Modulare Architektur mit Packages unter `packages/Webkul/*`
- **Custom Packages**: Eigene Packages unter `packages/Webkult/*` (z.B. ShirtIGoImporter)
- **Laravel Standard**: Standard Laravel Struktur in `app/`, `config/`, `routes/`, etc.

## Wichtige Hinweise

- Dies ist KEIN Standard-Laravel-Projekt, sondern eine Bagisto-Installation
- Bagisto verwendet eine modulare Package-Architektur
- Alle Code-Änderungen müssen Laravel Pint Standards entsprechen
- Entwicklung erfolgt über Laravel Sail (Docker-Container)
