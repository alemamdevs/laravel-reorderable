<?php

namespace Atomcoder\LaravelReorderable\Commands;

use Illuminate\Console\Command;

class InstallCommand extends Command
{
    protected $signature = 'reorderable:install';

    protected $description = 'Install the Laravel Reorderable package';

    public function handle(): int
    {
        $this->call('vendor:publish', ['--tag' => 'reorderable-config']);
        $this->call('vendor:publish', ['--tag' => 'reorderable-views']);
        $this->call('vendor:publish', ['--tag' => 'reorderable-stubs']);

        $this->info('Laravel Reorderable v2 installed successfully.');
        $this->newLine();
        $this->line('Next steps:');
        $this->line('1. Add your model class to config/reorderable.php allowed_models');
        $this->line('2. Add the HasSortOrder trait to the model');
        $this->line('3. Add a sort_order column');
        $this->line('4. Use the Blade include or the Livewire component');

        return self::SUCCESS;
    }
}
