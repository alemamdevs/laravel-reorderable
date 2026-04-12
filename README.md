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

## 📦 Installation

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

## ⚙️ Setup

### 1. Add a sort column

```php
Schema::table('tasks', function (Blueprint $table) {
    $table->unsignedInteger('sort_order')->default(0)->index();
});
```

---

### 2. Use the trait in your model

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
$tasks = Task::ordered()->get();
```

---

## 🧠 Usage

### Blade Component

```blade
@include('reorderable::components.list', [
    'items' => $tasks,
    'modelClass' => App\Models\Task::class,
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
    model-class="App\Models\Task"
    group-column="project_id"
    :group-value="$project->id"
    title="Reorder Tasks"
/>
```

---

## 🔁 How Reordering Works

1. User drags items in UI
2. Order is captured via SortableJS / Livewire
3. Request sent to backend
4. `sort_order` is updated in database

---

## ⚙️ Configuration

```php
'allowed_models' => [
    App\Models\Task::class,
],
```

---

## 🛠️ Generator Command

Quickly scaffold reorder support:

```bash
php artisan reorderable:make Task --table=tasks --label=title
```

---

## 🎯 Demo Page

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

## 🧪 Testing

```bash
composer test
```

---

## 📄 License

MIT
