# System Patterns

## Architektur-Prinzipien

### Package-basierte Modularität
Bagisto verwendet eine modulare Package-Architektur:
- Jedes Feature ist ein separates Package unter `packages/Webkul/*`
- Packages sind über Composer als Path-Repositories eingebunden
- Symlinks werden für lokale Entwicklung verwendet

### Laravel-Konventionen
- Service Provider für Package-Registrierung
- Facades für vereinfachten Zugriff
- Eloquent Models für Datenbank-Interaktion
- Repository Pattern (Prettus L5-Repository)

## Code-Organisation

### SOLID Principles
- Single Responsibility: Jede Klasse hat eine klare Aufgabe
- Open/Closed: Erweiterbar ohne Modifikation
- Liskov Substitution: Abstraktionen sind austauschbar
- Interface Segregation: Fokussierte Interfaces
- Dependency Inversion: Abhängigkeiten über Interfaces

### PSR-12 Standards
- 4 Spaces für Einrückung
- Type Declarations für alle Methoden
- Return Types explizit deklariert
- Keine Legacy-Syntax

## Bagisto-spezifische Patterns

### Concord Integration
- Package-Management über Konekt Concord
- Service Provider werden automatisch registriert
- Konfiguration über `config/concord.php`

### Data Transfer Objects
- Verwendung von Data Transfer Objects für API-Kommunikation
- Package: `Webkul\DataTransfer`

### DataGrid
- Tabellarische Datenanzeige über DataGrid Package
- Konfigurierbare Spalten und Filter

## Development Workflow

### Code-Formatting
1. Code schreiben
2. `sail pint` ausführen
3. Automatische Formatierung nach Laravel/PSR-12 Standards

### Testing
- Pest PHP als Testing-Framework
- Laravel Testing Utilities
- Test-Datenbank wird automatisch erstellt

### Package-Entwicklung
- Eigene Packages unter `packages/Webkult/*`
- Composer Path-Repositories für lokale Entwicklung
- Service Provider für Package-Registrierung
