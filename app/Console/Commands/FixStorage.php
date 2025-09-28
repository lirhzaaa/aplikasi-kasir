<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FixStorage extends Command
{
    protected $signature = 'app:fix-storage';
    protected $description = 'Fix storage symlink and directory permissions';

    public function handle()
    {
        $publicStoragePath = public_path('storage');
        $storageAppPublicPath = storage_path('app/public');

        if (file_exists($publicStoragePath) && !is_link($publicStoragePath)) {
            $this->warn('Found a directory instead of a symlink. Removing it...');
            if (PHP_OS_FAMILY === 'Windows') {
                exec('rmdir "' . str_replace('/', '\\', $publicStoragePath) . '"');
            } else {
                File::deleteDirectory($publicStoragePath);
            }
        } elseif (is_link($publicStoragePath)) {
            $this->warn('Removing existing symlink...');
            if (PHP_OS_FAMILY === 'Windows') {
                exec('rmdir "' . str_replace('/', '\\', $publicStoragePath) . '"');
            } else {
                unlink($publicStoragePath);
            }
        }

        if (!File::isDirectory($storageAppPublicPath)) {
            $this->warn('Creating storage/app/public directory...');
            File::makeDirectory($storageAppPublicPath, 0775, true);
        }

        $productsPath = storage_path('app/public/products');
        if (!File::isDirectory($productsPath)) {
            $this->warn('Creating products directory...');
            File::makeDirectory($productsPath, 0775, true);
        }

        $this->info('Creating storage symlink...');
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                exec('mklink /D "' . str_replace('/', '\\', $publicStoragePath) . '" "' . str_replace('/', '\\', $storageAppPublicPath) . '"');
                $this->info('Symlink created using Windows mklink command');
            } else {
                symlink($storageAppPublicPath, $publicStoragePath);
                $this->info('Symlink created using PHP symlink function');
            }
        } catch (\Exception $e) {
            $this->error('Failed to create symlink: ' . $e->getMessage());
            return Command::FAILURE;
        }

        file_put_contents($storageAppPublicPath . '/test-symlink.txt', 'Symlink test file');
        $this->info('Created test file in storage/app/public/test-symlink.txt');

        if (file_exists(public_path('storage/test-symlink.txt'))) {
            $this->info('Success! Storage symlink is working correctly.');
        } else {
            $this->error('Symlink was created but is not functioning correctly.');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
