# JavaScript API

Spire UI exposes a global API available as `window.SpireUI` or `window.$v`.

## Core API

### Initialization

```javascript
// Initialize all components on the page
SpireUI.init();

// Re-initialize after dynamic content load
document.addEventListener('htmx:afterSwap', () => SpireUI.init());
```

### Getting Component Instances

```javascript
// Get instance from element
const modal = SpireUI.get(document.getElementById('my-modal'));
modal.open();

// Shorthand with $v
const tabs = $v.get(document.querySelector('[data-v="tabs"]'));
tabs.show('settings');
```

### Destroying Components

```javascript
// Destroy single component
SpireUI.destroy(element);

// Destroy all components
SpireUI.destroyAll();
```

---

## Toast Notifications

```javascript
// Basic usage
SpireUI.toast.success('Operation completed!');
SpireUI.toast.error('Something went wrong');
SpireUI.toast.info('Did you know?');
SpireUI.toast.warning('Be careful!');

// With custom duration (ms)
SpireUI.toast.success('Saved!', 3000);

// Generic show method
SpireUI.toast.show('Custom message', 'success', 5000);

// Clear all toasts
SpireUI.toast.clear();
```

---

## Confirmation Dialogs

```javascript
// Basic confirmation
const confirmed = await SpireUI.confirm({
    title: 'Delete Item',
    message: 'Are you sure you want to delete this item?',
    confirmText: 'Delete',
    cancelText: 'Cancel',
    confirmClass: 'bg-red-600 hover:bg-red-700'
});

if (confirmed) {
    // User clicked confirm
}
```

---

## Keyboard Shortcuts

```javascript
// Register a shortcut
SpireUI.shortcuts.register({
    key: 'k',
    ctrl: true,
    handler: () => SpireUI.command.open(),
    description: 'Open command palette'
});

// Shorthand syntax
SpireUI.shortcuts.register('ctrl+s', () => {
    saveDocument();
});

// Unregister
SpireUI.shortcuts.unregister('ctrl+k');

// List all shortcuts
const shortcuts = SpireUI.shortcuts.list();

// Disable/enable all shortcuts
SpireUI.shortcuts.disable();
SpireUI.shortcuts.enable();
```

---

## Command Palette

```javascript
// Open/close
SpireUI.command.open();
SpireUI.command.close();
SpireUI.command.toggle();

// Register a command
SpireUI.command.registerCommand({
    id: 'new-document',
    title: 'New Document',
    description: 'Create a new document',
    icon: '📄',
    shortcut: 'Ctrl+N',
    category: 'Documents',
    handler: () => createNewDocument()
});

// Set all commands at once
SpireUI.command.setCommands([
    { id: 'search', title: 'Search', handler: () => {} },
    { id: 'settings', title: 'Settings', handler: () => {} }
]);
```

---

## HTTP Client

Built-in HTTP client with automatic CSRF token handling.

```javascript
// GET request
const response = await SpireUI.http.get('/api/users');
console.log(response.data);

// POST request
const result = await SpireUI.http.post('/api/users', {
    name: 'John Doe',
    email: 'john@example.com'
});

// PUT request
await SpireUI.http.put('/api/users/1', { name: 'Jane Doe' });

// PATCH request
await SpireUI.http.patch('/api/users/1', { name: 'Jane' });

// DELETE request
await SpireUI.http.delete('/api/users/1');

// With custom options
const data = await SpireUI.http.get('/api/data', {
    headers: { 'X-Custom': 'value' },
    timeout: 10000
});
```

---

## Event Bus

Cross-component communication via events.

```javascript
// Subscribe to an event
const unsubscribe = SpireUI.events.on('user:updated', (user) => {
    console.log('User updated:', user);
});

// Emit an event
SpireUI.events.emit('user:updated', { id: 1, name: 'John' });

// Unsubscribe
unsubscribe();
// or
SpireUI.events.off('user:updated', handler);

// Listen once
SpireUI.events.once('app:ready', () => {
    console.log('App is ready!');
});
```

---

## Currency Formatting

```javascript
// Format number as currency (default: BRL)
SpireUI.currency.format(1234.56);
// → "R$ 1.234,56"

// With options
SpireUI.currency.format(1234.56, {
    locale: 'en-US',
    currency: 'USD'
});
// → "$1,234.56"

// Parse currency string to number
SpireUI.currency.parse('R$ 1.234,56');
// → 1234.56
```

---

## Input Masks

```javascript
// Apply mask to input
const input = document.querySelector('#cpf');
SpireUI.mask.apply(input, 'cpf');

// Available masks
SpireUI.mask.apply(input, 'cpf');       // 000.000.000-00
SpireUI.mask.apply(input, 'cnpj');      // 00.000.000/0000-00
SpireUI.mask.apply(input, 'phone');     // (00) 00000-0000
SpireUI.mask.apply(input, 'cep');       // 00000-000
SpireUI.mask.apply(input, 'date');      // 00/00/0000
SpireUI.mask.apply(input, 'time');      // 00:00
SpireUI.mask.apply(input, 'currency');  // R$ 0,00

// Custom mask
SpireUI.mask.apply(input, {
    pattern: 'AAA-0000',
    placeholder: '___-____'
});

// Get unmasked value
const rawValue = SpireUI.mask.getValue(input);

// Remove mask
SpireUI.mask.remove(input);
```

---

## Accessibility Helpers

```javascript
// Announce message to screen readers
SpireUI.a11y.announce('Item added to cart');
SpireUI.a11y.announce('Error occurred', 'assertive');

// Trap focus in modal/dialog
const releaseFocus = SpireUI.a11y.trapFocus(modalElement);
// When done:
releaseFocus();

// Create skip link
SpireUI.a11y.skipLink('#main-content', 'Skip to main content');
```

---

## Performance Monitoring

```javascript
// Mark a point in time
SpireUI.perf.mark('api-start');

// ... do something ...

SpireUI.perf.mark('api-end');

// Measure between marks
const duration = SpireUI.perf.measure('api-call', 'api-start', 'api-end');
console.log(`API call took ${duration}ms`);

// Get all marks
const marks = SpireUI.perf.getMarks();

// Clear marks
SpireUI.perf.clear();
```

---

## Utility Functions

### Debounce

```javascript
// Debounce a function
const debouncedSearch = SpireUI.debounce((query) => {
    fetchResults(query);
}, 300);

input.addEventListener('input', (e) => {
    debouncedSearch(e.target.value);
});
```

### Throttle

```javascript
// Throttle a function
const throttledScroll = SpireUI.throttle(() => {
    updateScrollPosition();
}, 100);

window.addEventListener('scroll', throttledScroll);
```

---

## Error Handling

```javascript
// Set global error handler
SpireUI.onError((error, context) => {
    console.error('Spire UI Error:', error);
    console.log('Component:', context?.component);
    console.log('Element:', context?.element);
    
    // Send to error tracking service
    Sentry.captureException(error);
});
```
