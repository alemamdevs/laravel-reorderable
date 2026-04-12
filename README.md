# Laravel Reorderable v2

![Laravel Reorderable](docs/images/header.png)

> Drag & drop sorting for Laravel models (Blade + Livewire)


A Laravel 13 package for drag-and-drop / reorder functionality with:

- Eloquent trait-based ordering
- grouped reordering support
- JSON reorder endpoint
- Blade starter component
- Livewire component
- event dispatching
- generator command
- demo route / page
- install command

## Install

```bash
composer require atomcoder/laravel-reorderable
php artisan reorderable:install
```

## Publish config / views

```bash
php artisan vendor:publish --tag=reorderable-config
php artisan vendor:publish --tag=reorderable-views
```

## Add a sort column

```php
Schema::table('tasks', function (Blueprint $table) {
    $table->unsignedInteger('sort_order')->default(0)->index();
});
```

## Model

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

## Config

```php
'allowed_models' => [
    App\Models\Task::class,
],
```

## Blade usage

```blade
@include('reorderable::components.list', [
    'items' => $tasks,
    'modelClass' => App\Models\Task::class,
    'groupColumn' => 'project_id',
    'groupValue' => $project->id,
    'title' => 'Reorder Tasks',
])
```

## Livewire usage

```blade
<livewire:reorderable-list
    :items="$tasks"
    model-class="App\Models\Task"
    group-column="project_id"
    :group-value="$project->id"
    title="Reorder Tasks"
/>
```

## Generator command

```bash
php artisan reorderable:make Task --table=tasks --label=title
```

## Demo route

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
