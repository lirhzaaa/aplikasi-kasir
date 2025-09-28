<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FixStorageLink extends Command
{
    protected $signature = 'storage:fix-link';
    protected $description = 'Fix storage symbolic link if broken';

    public function handle()
    {
        $targetPath = public_path('storage');
        $linkPath = storage_path('app/public');

        if (file_exists($targetPath)) {
            if (is_link($targetPath)) {
                unlink($targetPath);
                $this->info('Existing symlink removed.');
            } else {
                $this->error('Storage path exists but is not a symlink. Please remove manually.');
                return Command::FAILURE;
            }
        }

        try {
            if (symlink($linkPath, $targetPath)) {
                $this->info('Storage symbolic link has been fixed.');

                File::put(storage_path('app/public/test-symlink.txt'), 'symlink test');
                $this->info('Test file created.');

                if (!File::exists(storage_path('app/public/products'))) {
                    File::makeDirectory(storage_path('app/public/products'), 0755, true);
                    $this->info('Products directory created.');
                }

                return Command::SUCCESS;
            } else {
                $this->error('Could not create symbolic link.');
                return Command::FAILURE;
            }
        } catch (\Exception $e) {
            $this->error('An error occurred: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
