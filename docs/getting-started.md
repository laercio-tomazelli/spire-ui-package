# Getting Started with Spire UI

## Requirements

- PHP 8.1+
- Laravel 10 or 11
- Node.js 18+
- Tailwind CSS v4

## Installation

### 1. Install via Composer

```bash
composer require laercio-tomazelli/spire-ui
```

### 2. Run the Install Command

```bash
php artisan spire-ui:install
```

This command will:
- Publish TypeScript files to `resources/js/spire/`
- Publish CSS files to `resources/css/vendor/spire-ui/`
- Update `resources/js/app.js` with Spire UI import
- Update `resources/css/app.css` with Spire UI styles
- Publish the configuration file

### 3. Install NPM Dependencies

If not already installed, add Tailwind CSS v4:

```bash
npm install tailwindcss @tailwindcss/vite
```

### 4. Configure Vite

Make sure your `vite.config.js` includes the Tailwind plugin:

```javascript
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
```

### 5. Build Assets

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

## Verify Installation

Create a test route to verify the installation:

```php
// routes/web.php
Route::get('/spire-test', function () {
    return view('spire-test');
});
```

```blade
{{-- resources/views/spire-test.blade.php --}}
<x-layouts.app>
    <div class="p-8 space-y-4">
        <h1 class="text-2xl font-bold">Spire UI Test</h1>
        
        <x-spire::button variant="primary">
            Primary Button
        </x-spire::button>
        
        <x-spire::button variant="success" onclick="SpireUI.toast.success('It works!')">
            Show Toast
        </x-spire::button>
    </div>
</x-layouts.app>
```

Visit `/spire-test` to see the components in action.

## Next Steps

- [Explore Components](components.md)
- [Learn the JavaScript API](javascript-api.md)
- [Customize Components](customization.md)
