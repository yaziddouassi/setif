<?php

namespace Setif\Setif\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SetifCreator extends Command
{
    protected $signature = 'setif:install';

    protected $description = 'Install the Setif package';

    public function handle()
    {
        // Vérifier si déjà installé
        $checkFile = base_path('routes/setif.php');
        if (File::exists($checkFile)) {
            $this->error('❌ Package already installed.');
            return Command::FAILURE;
        }

        $this->info('Installing Setif package...');

        // 1. JS Pages : vendor/setif/setif/fichiers/jsfiles/SetifPages → resources/js/Pages/SetifPages
        $this->copyAndRename(
            base_path('vendor/setif/setif/fichiers/jsfiles/SetifPages'),
            base_path('resources/js/Pages/SetifPages'),
            'txt',
            'vue',
            'JS Pages'
        );

        // 2. JS Vendor : vendor/setif/setif/fichiers/jsvendor/SetifLibs → resources/js/vendor/SetifLibs
        $this->copyAndRename(
            base_path('vendor/setif/setif/fichiers/jsvendor/SetifLibs'),
            base_path('resources/js/vendor/SetifLibs'),
            'txt',
            'vue',
            'JS Vendor'
        );

        // 3. PHP Controllers : vendor/setif/setif/fichiers/phpfiles/Setif → app/Http/Controllers/Setif (.txt → .php)
        $this->copyAndRename(
            base_path('vendor/setif/setif/fichiers/phpfiles/Setif'),
            base_path('app/Http/Controllers/Setif'),
            'txt',
            'php',
            'PHP Controllers'
        );

        $this->info('✅ Setif package installed successfully!');
        return Command::SUCCESS;
    }

    /**
     * Copie un dossier source vers destination et renomme les fichiers d'extension.
     */
    protected function copyAndRename(
        string $source,
        string $destination,
        string $fromExt,
        string $toExt,
        string $label
    ): void {
        if (!File::exists($source)) {
            $this->warn("⚠️  Source introuvable pour {$label} : {$source}");
            return;
        }

        File::copyDirectory($source, $destination);

        $files = File::allFiles($destination);
        $count = 0;

        foreach ($files as $file) {
            if ($file->getExtension() === $fromExt) {
                $newPath = $file->getPath()
                    . DIRECTORY_SEPARATOR
                    . $file->getFilenameWithoutExtension()
                    . '.'
                    . $toExt;

                File::move($file->getPathname(), $newPath);
                $count++;
            }
        }

        $this->info("  ✔ {$label} : {$count} fichier(s) copié(s) et renommé(s) en .{$toExt}");
    }
}