# Components

Spire UI provides 30+ components organized by category.

## Form Components

### Button

```blade
<x-spire::button variant="primary">Primary</x-spire::button>
<x-spire::button variant="secondary">Secondary</x-spire::button>
<x-spire::button variant="success">Success</x-spire::button>
<x-spire::button variant="danger">Danger</x-spire::button>
<x-spire::button variant="warning">Warning</x-spire::button>
<x-spire::button variant="ghost">Ghost</x-spire::button>

{{-- Sizes --}}
<x-spire::button size="sm">Small</x-spire::button>
<x-spire::button size="md">Medium</x-spire::button>
<x-spire::button size="lg">Large</x-spire::button>

{{-- With icons --}}
<x-spire::button icon="plus">Add Item</x-spire::button>

{{-- Loading state --}}
<x-spire::button id="save-btn">Save</x-spire::button>
<script>
    document.getElementById('save-btn').addEventListener('click', function() {
        SpireUI.get(this).loading(true);
        // After operation...
        SpireUI.get(this).success('Saved!');
    });
</script>
```

### Input

```blade
<x-spire::input 
    label="Email" 
    type="email" 
    placeholder="you@example.com"
    :required="true"
/>

{{-- With icon --}}
<x-spire::input 
    label="Search" 
    icon="search" 
    clearable
/>

{{-- Password with toggle --}}
<x-spire::input 
    label="Password" 
    type="password" 
    toggle-password
/>

{{-- With prefix/suffix --}}
<x-spire::input 
    label="Price" 
    prefix="R$" 
    suffix=",00"
/>
```

### Select

```blade
<x-spire::select 
    label="Country" 
    :options="[
        ['value' => 'br', 'label' => 'Brazil'],
        ['value' => 'us', 'label' => 'United States'],
        ['value' => 'uk', 'label' => 'United Kingdom'],
    ]"
    searchable
/>
```

### MultiSelect

```blade
<x-spire::multiselect 
    label="Tags" 
    :options="$tags"
    :selected="['php', 'laravel']"
/>
```

### DatePicker

```blade
<x-spire::datepicker 
    label="Birth Date" 
    format="dd/mm/yyyy"
    :min="now()->subYears(100)"
    :max="now()"
/>
```

### DateRangePicker

```blade
<x-spire::date-range-picker 
    label="Period"
    :presets="[
        ['label' => 'Last 7 days', 'start' => now()->subDays(7), 'end' => now()],
        ['label' => 'Last 30 days', 'start' => now()->subDays(30), 'end' => now()],
    ]"
/>
```

### ColorPicker

```blade
<x-spire::colorpicker 
    label="Theme Color"
    :swatches="['#3B82F6', '#10B981', '#F59E0B', '#EF4444']"
    value="#3B82F6"
/>
```

### Range Slider

```blade
<x-spire::range 
    label="Volume"
    min="0"
    max="100"
    value="50"
    show-value
/>
```

---

## Display Components

### Modal

```blade
{{-- Trigger --}}
<x-spire::button onclick="SpireUI.get(document.getElementById('my-modal')).open()">
    Open Modal
</x-spire::button>

{{-- Modal --}}
<x-spire::modal id="my-modal" title="Modal Title" size="md">
    <p>Modal content goes here.</p>
    
    <x-slot:footer>
        <x-spire::button variant="ghost" data-close-modal>Cancel</x-spire::button>
        <x-spire::button variant="primary">Confirm</x-spire::button>
    </x-slot:footer>
</x-spire::modal>
```

### Drawer

```blade
<x-spire::drawer id="sidebar" position="left" title="Menu">
    <nav>
        <a href="/">Home</a>
        <a href="/about">About</a>
    </nav>
</x-spire::drawer>
```

### Tabs

```blade
<x-spire::tabs>
    <x-spire::tab name="profile" label="Profile" active>
        Profile content
    </x-spire::tab>
    <x-spire::tab name="settings" label="Settings">
        Settings content
    </x-spire::tab>
    <x-spire::tab name="notifications" label="Notifications" badge="3">
        Notifications content
    </x-spire::tab>
</x-spire::tabs>
```

### Accordion

```blade
<x-spire::accordion>
    <x-spire::accordion-item title="Section 1" open>
        Content for section 1
    </x-spire::accordion-item>
    <x-spire::accordion-item title="Section 2">
        Content for section 2
    </x-spire::accordion-item>
</x-spire::accordion>
```

### Tooltip

```blade
<x-spire::tooltip content="This is a tooltip">
    <x-spire::button>Hover me</x-spire::button>
</x-spire::tooltip>
```

### Popover

```blade
<x-spire::popover title="Info">
    <x-slot:trigger>
        <x-spire::button>Click me</x-spire::button>
    </x-slot:trigger>
    
    <p>Popover content here.</p>
</x-spire::popover>
```

### Dropdown

```blade
<x-spire::dropdown>
    <x-slot:trigger>
        <x-spire::button>Options</x-spire::button>
    </x-slot:trigger>
    
    <x-spire::dropdown-item href="/edit">Edit</x-spire::dropdown-item>
    <x-spire::dropdown-item href="/delete" danger>Delete</x-spire::dropdown-item>
</x-spire::dropdown>
```

### Carousel

```blade
<x-spire::carousel autoplay :interval="5000">
    <x-spire::carousel-slide>
        <img src="/slide1.jpg" alt="Slide 1">
    </x-spire::carousel-slide>
    <x-spire::carousel-slide>
        <img src="/slide2.jpg" alt="Slide 2">
    </x-spire::carousel-slide>
</x-spire::carousel>
```

---

## Feedback Components

### Progress

```blade
<x-spire::progress :value="75" />
<x-spire::progress :value="50" variant="success" />
<x-spire::progress indeterminate />
```

### Skeleton

```blade
<x-spire::skeleton type="text" />
<x-spire::skeleton type="avatar" />
<x-spire::skeleton type="card" />
```

---

## Data Components

### Table

```blade
<x-spire::table>
    <x-slot:header>
        <x-spire::th sortable column="name">Name</x-spire::th>
        <x-spire::th sortable column="email">Email</x-spire::th>
        <x-spire::th>Actions</x-spire::th>
    </x-slot:header>
    
    @foreach($users as $user)
    <x-spire::tr>
        <x-spire::td>{{ $user->name }}</x-spire::td>
        <x-spire::td>{{ $user->email }}</x-spire::td>
        <x-spire::td>
            <x-spire::button size="sm">Edit</x-spire::button>
        </x-spire::td>
    </x-spire::tr>
    @endforeach
</x-spire::table>
```

### Stepper

```blade
<x-spire::stepper>
    <x-spire::step title="Cart" completed />
    <x-spire::step title="Shipping" active />
    <x-spire::step title="Payment" />
    <x-spire::step title="Confirmation" />
</x-spire::stepper>
```

---

## Navigation Components

### Context Menu

```blade
<x-spire::context-menu target="#my-element">
    <x-spire::context-menu-item icon="copy" shortcut="Ctrl+C">Copy</x-spire::context-menu-item>
    <x-spire::context-menu-item icon="paste" shortcut="Ctrl+V">Paste</x-spire::context-menu-item>
    <x-spire::context-menu-divider />
    <x-spire::context-menu-item icon="trash" danger>Delete</x-spire::context-menu-item>
</x-spire::context-menu>
```

### Command Palette

```blade
{{-- Automatically opens with Ctrl+K or Cmd+K --}}
<x-spire::command-palette 
    :commands="[
        ['id' => 'search', 'title' => 'Search', 'shortcut' => '/'],
        ['id' => 'new', 'title' => 'New Document', 'shortcut' => 'Ctrl+N'],
    ]"
/>
```

---

## Utility Components

### Clipboard

```blade
<x-spire::clipboard text="Text to copy">
    <x-spire::button>Copy to clipboard</x-spire::button>
</x-spire::clipboard>
```

### Rating

```blade
<x-spire::rating :value="4" :max="5" />
<x-spire::rating :value="3.5" :max="5" readonly />
```

### Collapse

```blade
<x-spire::collapse id="details">
    <x-slot:trigger>
        <x-spire::button>Show Details</x-spire::button>
    </x-slot:trigger>
    
    <div class="mt-4 p-4 bg-gray-100 rounded">
        Hidden content here.
    </div>
</x-spire::collapse>
```
