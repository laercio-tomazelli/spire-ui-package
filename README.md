# Spire UI

<p align="center">
  <img src="https://img.shields.io/packagist/v/laercio-tomazelli/spire-ui.svg" alt="Latest Version">
  <img src="https://img.shields.io/packagist/dt/laercio-tomazelli/spire-ui.svg" alt="Total Downloads">
  <img src="https://img.shields.io/packagist/l/laercio-tomazelli/spire-ui.svg" alt="License">
</p>

A lightweight, zero-dependency TypeScript UI library designed specifically for Laravel applications. Spire UI serves as a modern alternative to Alpine.js, providing reactive components with a minimal footprint (~25KB gzip).

## ✨ Features

- 🪶 **Lightweight**: Bundle size under 30KB gzip
- 🔒 **Zero Dependencies**: No external runtime dependencies
- 🎯 **Laravel-First**: Designed for seamless Laravel Blade integration
- 📘 **TypeScript**: Strict type safety throughout
- 🏗️ **Modular Architecture**: Tree-shakeable, one component per file
- 🌙 **Dark Mode**: Built-in dark mode support
- ♿ **Accessible**: ARIA attributes and keyboard navigation
- 🎨 **Tailwind CSS v4**: Styled with Tailwind utilities

## 📦 Installation

```bash
composer require laercio-tomazelli/spire-ui
```

Then run the install command:

```bash
php artisan spire-ui:install
```

This will:
- Publish TypeScript assets to `resources/js/spire/`
- Publish CSS assets to `resources/css/vendor/spire-ui/`
- Update your `app.js` and `app.css` with imports
- Publish the configuration file

## 🚀 Quick Start

### 1. Add Vite Entry Point

In your `vite.config.js`:

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
});
```

### 2. Include in Layout

```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{ $slot }}
</body>
</html>
```

### 3. Use Components

```blade
{{-- Button --}}
<x-spire::button variant="primary">
    Click me
</x-spire::button>

{{-- Modal --}}
<x-spire::modal id="my-modal" title="Hello World">
    <p>Modal content here</p>
</x-spire::modal>

{{-- Toast via JavaScript --}}
<script>
    SpireUI.toast.success('Operation completed!');
</script>
```

## 🎨 Available Components

### Form Components
- `button` - Buttons with loading, success, error states
- `input` - Text input with icons, prefix/suffix, clearable
- `select` - Custom select with search
- `multiselect` - Multiple selection with tags
- `datepicker` - Date picker with calendar
- `date-range-picker` - Date range selection
- `colorpicker` - Color picker with swatches
- `range` - Range slider

### Display Components
- `modal` - Modal dialogs with sizes and animations
- `drawer` - Slide-out panels
- `tabs` - Tabbed interface with dynamic features
- `accordion` - Collapsible sections
- `carousel` - Image/content carousel
- `tooltip` - Hover tooltips
- `popover` - Click popovers
- `dropdown` - Dropdown menus

### Feedback Components
- `toast` - Toast notifications (success, error, warning, info)
- `progress` - Progress bars
- `skeleton` - Loading skeletons

### Data Components
- `table` - Data tables with sorting
- `stepper` - Step wizard

### Navigation Components
- `context-menu` - Right-click context menus
- `command-palette` - ⌘K style command palette

## 🔧 JavaScript API

```javascript
// Global API (window.SpireUI or window.$v)
SpireUI.init()                      // Initialize all components
SpireUI.get(element)                // Get component instance

// Toast notifications
SpireUI.toast.success('Message')
SpireUI.toast.error('Error!')
SpireUI.toast.info('Info')
SpireUI.toast.warning('Warning')

// Confirmation dialog
const confirmed = await SpireUI.confirm({
    title: 'Confirm',
    message: 'Are you sure?',
    confirmText: 'Yes',
    cancelText: 'No'
});

// Keyboard shortcuts
SpireUI.shortcuts.register('ctrl+k', () => {
    SpireUI.command.open();
});

// HTTP client (with CSRF)
const response = await SpireUI.http.post('/api/endpoint', { data });

// Currency formatting
SpireUI.currency.format(1234.56); // "R$ 1.234,56"

// Input masks
SpireUI.mask.apply(input, 'cpf');  // 000.000.000-00
SpireUI.mask.apply(input, 'phone'); // (00) 00000-0000
```

## ⚙️ Configuration

Publish the config file:

```bash
php artisan vendor:publish --tag=spire-ui-config
```

```php
// config/spire-ui.php
return [
    'prefix' => 'spire',
    'theme' => 'system', // 'light', 'dark', 'system'
    'locale' => 'pt-BR',
    'currency' => 'BRL',
    'date_format' => 'dd/mm/yyyy',
    
    'toast' => [
        'position' => 'top-right',
        'duration' => 5000,
        'max_visible' => 3,
    ],
];
```

## 📝 Customization

### Publishing Views

```bash
php artisan vendor:publish --tag=spire-ui-views
```

Views will be published to `resources/views/vendor/spire-ui/`.

### Publishing Assets Only

```bash
# Only JavaScript
php artisan spire-ui:install --js

# Only CSS
php artisan spire-ui:install --css

# Only views
php artisan spire-ui:install --views
```

## 📚 Documentation

Full documentation is available in the [docs](docs/) directory:

- [Getting Started](docs/getting-started.md)
- [Components](docs/components.md)
- [JavaScript API](docs/javascript-api.md)
- [Customization](docs/customization.md)
- [Contributing](docs/contributing.md)

## 🧪 Testing

```bash
composer test
```

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

## 🙏 Credits

- [Laércio Tomazelli](https://github.com/laercio-tomazelli)
- [All Contributors](../../contributors)
