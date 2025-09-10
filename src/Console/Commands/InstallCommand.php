<?php

namespace Darvis\MantaSignup\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'manta-signup:install
                            {--force : Overwrite existing files}
                            {--migrate : Run migrations after installation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the Manta Signup package';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Installing Manta Signup Package...');
        $this->newLine();

        // Step 1: Publish configuration
        $this->publishConfiguration();

        // Step 2: Publish migrations
        $this->publishMigrations();

        // Step 3: Run migrations if requested
        $this->runMigrations();

        // Step 4: Import module settings
        $this->importModuleSettings();

        // Step 5: Create default configuration
        $this->createDefaultConfiguration();

        // Step 6: Show completion message
        $this->showCompletionMessage();

        return self::SUCCESS;
    }

    /**
     * Publish configuration files
     */
    protected function publishConfiguration(): void
    {
        $this->info('📝 Publishing configuration files...');

        $params = [
            '--provider' => 'Darvis\MantaSignup\SignupServiceProvider',
            '--tag' => 'manta-signup-config'
        ];

        if ($this->option('force')) {
            $params['--force'] = true;
        }

        Artisan::call('vendor:publish', $params);

        $this->line('   ✅ Configuration published to config/manta-signup.php');
    }

    /**
     * Publish migration files
     */
    protected function publishMigrations(): void
    {
        $this->info('📦 Publishing migration files...');

        $params = [
            '--provider' => 'Darvis\MantaSignup\SignupServiceProvider',
            '--tag' => 'manta-signup-migrations'
        ];

        if ($this->option('force')) {
            $params['--force'] = true;
        }

        Artisan::call('vendor:publish', $params);

        $this->line('   ✅ Migrations published to database/migrations/');
    }

    /**
     * Run database migrations
     */
    protected function runMigrations(): void
    {
        $this->info('🗄️  Running database migrations...');

        if ($this->confirm('This will run the database migrations. Continue?', true)) {
            Artisan::call('migrate');
            $this->line('   ✅ Migrations completed successfully');
        } else {
            $this->warn('   ⚠️  Migrations skipped. Run "php artisan migrate" manually later.');
        }
    }

    /**
     * Import module settings
     */
    protected function importModuleSettings(): void
    {
        $this->info('📋 Importing module settings...');

        try {
            Artisan::call('manta:import-module-settings', [
                'package' => 'darvis/manta-signup',
                '--all' => true
            ]);
            
            $this->line('   ✅ Module settings imported successfully');
        } catch (\Exception $e) {
            $this->warn('   ⚠️  Module settings import failed: ' . $e->getMessage());
            $this->warn('   ⚠️  You can run this manually: php artisan manta:import-module-settings darvis/manta-signup --all');
        }
    }

    /**
     * Create default configuration if it doesn't exist
     */
    protected function createDefaultConfiguration(): void
    {
        $this->info('⚙️  Setting up default configuration...');

        $configPath = config_path('manta-signup.php');

        if (File::exists($configPath)) {
            $config = include $configPath;

            // Check if configuration needs updating
            if (!isset($config['route_prefix'])) {
                $this->warn('   ⚠️  Configuration file exists but may need manual updates');
            } else {
                $this->line('   ✅ Configuration file is ready');
            }
        } else {
            $this->error('   ❌ Configuration file not found. Please run the install command again.');
        }
    }

    /**
     * Show completion message with next steps
     */
    protected function showCompletionMessage(): void
    {
        $this->newLine();
        $this->info('🎉 Manta Signup Package installed successfully!');
        $this->newLine();

        $this->comment('Next steps:');
        $this->line('1. Configure your settings in config/manta-signup.php');

        if (!$this->option('migrate')) {
            $this->line('2. Run migrations: php artisan migrate');
        }

        $this->line('3. Access the signup management at: /signup (or your configured route)');
        $this->newLine();

        $this->comment('Available routes:');
        $this->line('• GET /signup - Signup list');
        $this->line('• GET /signup/toevoegen - Create new signup');
        $this->line('• GET /signup/aanpassen/{id} - Edit signup');
        $this->line('• GET /signup/lezen/{id} - View signup');
        $this->line('• GET /signup/bestanden/{id} - Manage signup files');
        $this->line('• GET /signup/instellingen - Signup settings');
        $this->newLine();

        $this->info('📚 For more information, check the README.md file.');
    }
}
