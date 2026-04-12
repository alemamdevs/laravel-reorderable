# Laravel Reorderable

![Laravel Reorderable](docs/images/header.png)

> Drag & drop sorting for Laravel models (Blade + Livewire)

---

## ✨ Features

- Drag & drop reordering (SortableJS)
- Eloquent trait-based ordering
- Grouped reordering (e.g. per project/list)
- JSON reorder endpoint
- Blade component
- Livewire component
- Event dispatching
- Artisan generator
- Demo page included

---

## Installation

```bash
composer require atomcoder/laravel-reorderable
```

Then run:

```bash
php artisan reorderable:install
```

This will:
- publish config
- publish views
- prepare stubs

---

## Setup

### 1. Add a sort column (required)

This package can be used with **any Eloquent model**. The only requirement is that the model's database table contains a sortable column (by default: `sort_order`).

You can add this column to **any existing table** (e.g. `tasks`, `posts`, `sections`, `images`, etc).

```php
Schema::table('tasks', function (Blueprint $table) {
    $table->unsignedInteger('sort_order')->default(0)->index();
});
```

> You may rename the column if needed (e.g. `position`, `order_index`), but you must then define `$sortColumn` on your model.

---

### 2. Use the trait in your model

This works with **any model**, not just `Task`. Replace `Task` with your own model (e.g. `Post`, `Section`, `Image`, etc).

```php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Atomcoder\LaravelReorderable\Contracts\ReorderableContract;
use Atomcoder\LaravelReorderable\Traits\HasSortOrder;

class Task extends Model implements ReorderableContract
{
    use HasSortOrder;

    protected $fillable = ['title', 'sort_order', 'project_id'];

    protected string $sortColumn = 'sort_order';

    public function getReorderLabel(): string
    {
        return $this->title;
    }
}
```

---

### 3. Load ordered data

```php
// Always use the ordered() scope when retrieving sortable models
$tasks = Task::ordered()->get();
```

---

## Usage

The examples below use a `Task` model, but you can use **any model** that implements the trait.

### Blade Component

```blade
@include('reorderable::components.list', [
    'items' => $tasks,
    'modelClass' => App\Models\Task::class, // Replace with your model class
    'groupColumn' => 'project_id',
    'groupValue' => $project->id,
    'title' => 'Reorder Tasks',
])
```

---

### Livewire Component

```blade
<livewire:reorderable-list
    :items="$tasks"
    model-class="App\Models\Task" // Replace with your model
    group-column="project_id"
    :group-value="$project->id"
    title="Reorder Tasks"
/>
```

---

## How Reordering Works

This process is identical regardless of which model you are using.

1. User drags items in UI
2. Order is captured via SortableJS / Livewire
3. Request sent to backend
4. `sort_order` is updated in database

---

## Configuration

```php
'allowed_models' => [
    App\Models\Task::class,
],
```

---

## Model Generator Command

The generator command helps you quickly scaffold reorder support for a model.

Use it when you want to prepare an existing Eloquent model for drag-and-drop sorting without setting up every part manually.

### Basic usage

```bash
php artisan reorderable:make Task --table=tasks --label=title
```

---

## Demo Page

Enable in config:

```php
'demo' => [
    'enabled' => true,
    'middleware' => ['web'],
],
```

Then visit:

```text
/reorderable/demo
```

---

## Testing

```bash
composer test
```

---

## License

MIT
