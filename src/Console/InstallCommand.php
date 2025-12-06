<?php

namespace LaercioTomazelli\SpireUI\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'spire-ui:install 
                            {--css : Only publish CSS assets}
                            {--js : Only publish JavaScript assets}
                            {--views : Only publish Blade views}
                            {--config : Only publish config file}
                            {--force : Overwrite existing files}';

    /**
     * The console command description.
     */
    protected $description = 'Install Spire UI components and assets';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Installing Spire UI...');

        $options = $this->options();
        $force = $options['force'] ?? false;

        // If no specific option, install everything
        $installAll = !$options['css'] && !$options['js'] && !$options['views'] && !$options['config'];

        if ($installAll || $options['config']) {
            $this->publishConfig($force);
        }

        if ($installAll || $options['js']) {
            $this->publishJavaScript($force);
        }

        if ($installAll || $options['css']) {
            $this->publishCSS($force);
        }

        if ($installAll || $options['views']) {
            $this->publishViews($force);
        }

        $this->updateAppJS();
        $this->updateAppCSS();

        $this->newLine();
        $this->info('✅ Spire UI installed successfully!');
        $this->newLine();
        
        $this->line('Next steps:');
        $this->line('  1. Run <comment>npm install</comment> to install dependencies');
        $this->line('  2. Run <comment>npm run build</comment> to compile assets');
        $this->line('  3. Add <comment>@@vite([\'resources/js/spire/index.ts\'])</comment> to your layout');
        $this->newLine();
        
        $this->line('Usage example:');
        $this->line('  <comment><x-spire::button variant="primary">Click me</x-spire::button></comment>');

        return self::SUCCESS;
    }

    protected function publishConfig(bool $force): void
    {
        $this->call('vendor:publish', [
            '--tag' => 'spire-ui-config',
            '--force' => $force,
        ]);
        $this->info('✓ Config published');
    }

    protected function publishJavaScript(bool $force): void
    {
        $this->call('vendor:publish', [
            '--tag' => 'spire-ui-js',
            '--force' => $force,
        ]);
        $this->info('✓ JavaScript assets published');
    }

    protected function publishCSS(bool $force): void
    {
        $this->call('vendor:publish', [
            '--tag' => 'spire-ui-css',
            '--force' => $force,
        ]);
        $this->info('✓ CSS assets published');
    }

    protected function publishViews(bool $force): void
    {
        $this->call('vendor:publish', [
            '--tag' => 'spire-ui-views',
            '--force' => $force,
        ]);
        $this->info('✓ Blade views published');
    }

    protected function updateAppJS(): void
    {
        $appJsPath = resource_path('js/app.js');
        
        if (!file_exists($appJsPath)) {
            return;
        }

        $content = file_get_contents($appJsPath);
        $import = "import './spire/index';";

        if (!str_contains($content, $import) && !str_contains($content, 'spire')) {
            file_put_contents($appJsPath, $content . "\n" . $import . "\n");
            $this->info('✓ Updated app.js with Spire UI import');
        }
    }

    protected function updateAppCSS(): void
    {
        $appCssPath = resource_path('css/app.css');
        
        if (!file_exists($appCssPath)) {
            return;
        }

        $content = file_get_contents($appCssPath);
        $import = "@import './vendor/spire-ui/spire.css';";

        if (!str_contains($content, 'spire-ui') && !str_contains($content, 'spire.css')) {
            // Add after @tailwind directives or at the end
            if (preg_match('/@tailwind\s+utilities;?/i', $content)) {
                $content = preg_replace(
                    '/(@tailwind\s+utilities;?)/i',
                    "$1\n\n" . $import,
                    $content
                );
            } else {
                $content .= "\n" . $import . "\n";
            }
            
            file_put_contents($appCssPath, $content);
            $this->info('✓ Updated app.css with Spire UI import');
        }
    }
}
