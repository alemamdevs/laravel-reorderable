<?php

namespace Atomcoder\LaravelReorderable\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeReorderableCommand extends Command
{
    protected $signature = 'reorderable:make {name : Model name} {--table=} {--label=title} {--column=sort_order}';

    protected $description = 'Generate reorderable starter files and snippets';

    public function handle(): int
    {
        $name = Str::studly($this->argument('name'));
        $table = $this->option('table') ?: Str::snake(Str::pluralStudly($name));
        $label = $this->option('label');
        $column = $this->option('column');

        $timestamp = now()->format('Y_m_d_His');
        $migrationPath = database_path("migrations/{$timestamp}_add_{$column}_to_{$table}_table.php");

        $stub = file_get_contents(__DIR__ . '/../../database/migrations/add_sort_order_to_table.stub');
        $stub = str_replace(['{{ table }}', '{{ column }}'], [$table, $column], $stub);

        if (! file_exists(dirname($migrationPath))) {
            mkdir(dirname($migrationPath), 0777, true);
        }

        file_put_contents($migrationPath, $stub);

        $this->info("Created migration: {$migrationPath}");
        $this->newLine();

        $this->line('Add this to your model:');
        $this->line('');
        $this->line("use Atomcoder\\LaravelReorderable\\Traits\\HasSortOrder;");
        $this->line("use Atomcoder\\LaravelReorderable\\Contracts\\ReorderableContract;");
        $this->line('');
        $this->line("class {$name} extends Model implements ReorderableContract");
        $this->line('{');
        $this->line('    use HasSortOrder;');
        $this->line('');
        $this->line("    protected string \$sortColumn = '{$column}';");
        $this->line('');
        $this->line('    public function getReorderLabel(): string');
        $this->line('    {');
        $this->line("        return \$this->{$label};");
        $this->line('    }');
        $this->line('}');
        $this->newLine();

        $this->line('Blade example:');
        $this->line("@include('reorderable::components.list', ['items' => \${$table}, 'modelClass' => App\\Models\\{$name}::class])");
        $this->newLine();

        $this->line('Livewire example:');
        $this->line("<livewire:reorderable-list :items=\"\${$table}\" model-class=\"App\\Models\\{$name}\" />");

        return self::SUCCESS;
    }
}
