# Contributing to Spire UI

Thank you for your interest in contributing to Spire UI! This document provides guidelines and instructions for contributing.

## 📋 Code of Conduct

Be respectful and inclusive. We welcome contributions from everyone.

## 🚀 Getting Started

### Prerequisites

- PHP 8.1+
- Composer 2.x
- Node.js 18+
- npm 9+

### Setup

1. Fork the repository
2. Clone your fork:
   ```bash
   git clone https://github.com/YOUR_USERNAME/spire-ui.git
   cd spire-ui
   ```

3. Install dependencies:
   ```bash
   composer install
   npm install
   ```

4. Create a branch for your changes:
   ```bash
   git checkout -b feature/your-feature-name
   ```

## 📁 Project Structure

```
spire-ui/
├── src/                          # PHP source files
│   ├── SpireUIServiceProvider.php
│   └── Console/
├── resources/
│   ├── js/spire/                 # TypeScript components
│   │   ├── index.ts
│   │   ├── types.ts
│   │   ├── core/
│   │   ├── components/
│   │   └── utilities/
│   ├── views/components/ui/      # Blade components
│   └── css/
├── config/
├── docs/
└── tests/
```

## 🎯 Contribution Guidelines

### Adding New Components

1. **Create TypeScript class** in `resources/js/spire/components/`:
   ```typescript
   // ComponentName.ts
   import { ComponentNameInstance } from '../types';
   import { instances, emit } from '../core/registry';

   export class ComponentName implements ComponentNameInstance {
     #el: HTMLElement;
     
     constructor(el: HTMLElement) {
       this.#el = el;
       this.#init();
       instances.set(el, this);
     }
     
     #init(): void {
       // Setup
     }
     
     public destroy(): void {
       instances.delete(this.#el);
     }
   }
   ```

2. **Add interface** to `resources/js/spire/types.ts`

3. **Export** from `resources/js/spire/components/index.ts`

4. **Create Blade component** in `resources/views/components/ui/`

5. **Add documentation** in `docs/`

### TypeScript Guidelines

- ✅ Use strict TypeScript (`strict: true`)
- ✅ Use `#privateField` syntax for private properties
- ✅ Always register instances in WeakMap
- ✅ Implement `destroy()` for cleanup
- ✅ Use `emit()` helper for custom events
- ✅ Return `this` for chainable methods
- ❌ Avoid `any` type
- ❌ Don't add external dependencies

### Blade Guidelines

- ✅ Define `@props([])` at the top
- ✅ Provide sensible defaults
- ✅ Use `$attributes->merge()` for extensibility
- ✅ Include `dark:` variants
- ✅ Add ARIA attributes
- ❌ Don't use inline styles

### CSS Guidelines

- ✅ Use Tailwind utilities only
- ✅ Mobile-first responsive design
- ✅ Support dark mode
- ✅ Use CSS transitions (not JS animations)
- ❌ No custom CSS (except in `spire.css`)

## 🧪 Testing

### Run Tests

```bash
# PHP tests
composer test

# JavaScript tests
npm test

# All tests
npm run test:all
```

### Run Linting

```bash
# PHP (Laravel Pint)
./vendor/bin/pint

# TypeScript
npm run lint
```

### Type Checking

```bash
npm run typecheck
```

### Build

```bash
npm run build
```

### Bundle Size

Keep the bundle under **30KB gzip**:

```bash
npm run build
# Check output size
```

## 📝 Commit Messages

Follow [Conventional Commits](https://www.conventionalcommits.org/):

```
feat: add new ColorPicker component
fix: resolve modal focus trap issue
docs: update installation guide
refactor: extract shared dropdown logic
test: add unit tests for Tabs component
chore: update dependencies
```

## 🔀 Pull Request Process

1. **Update documentation** for any changes
2. **Add/update tests** for new functionality
3. **Ensure CI passes** (tests, linting, build)
4. **Keep bundle size** under 30KB gzip
5. **Fill out PR template** completely

### PR Title Format

```
feat(component): add feature description
fix(modal): resolve issue description
docs: update section name
```

## 🐛 Bug Reports

When filing a bug report, include:

1. **Description** - Clear description of the bug
2. **Steps to reproduce** - Minimal steps to reproduce
3. **Expected behavior** - What should happen
4. **Actual behavior** - What actually happens
5. **Environment** - PHP/Laravel/Node versions
6. **Screenshots** - If applicable

## 💡 Feature Requests

When requesting a feature, include:

1. **Use case** - Why is this feature needed?
2. **Proposed solution** - How should it work?
3. **Alternatives** - Other solutions considered
4. **Additional context** - Examples, mockups, etc.

## 📜 License

By contributing, you agree that your contributions will be licensed under the MIT License.

## 🙏 Thank You!

Your contributions make Spire UI better for everyone. We appreciate your time and effort!
