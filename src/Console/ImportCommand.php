<?php

namespace ErnestDefoe\Backdrop\Console;

use ErnestDefoe\Backdrop\CoverStore;
use ErnestDefoe\Backdrop\LegacyImport;
use Flarum\Console\AbstractCommand;

class ImportCommand extends AbstractCommand
{
    public function __construct(
        protected LegacyImport $import,
        protected CoverStore $store,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('backdrop:import')
            ->setDescription('Import covers from Cover Studio or sycho/flarum-profile-cover, and copy their files onto Backdrop\'s own storage');
    }

    protected function fire(): int
    {
        $counts = $this->import->import();

        if ($counts['coverStudio'] + $counts['sycho'] > 0) {
            $this->info("Imported {$counts['coverStudio']} Cover Studio and {$counts['sycho']} Profile Cover covers.");
        }

        $this->info('Copied '.$this->import->localize($this->store).' cover files onto Backdrop\'s storage.');
        $this->info('The old extension\'s data and files were left untouched.');

        return 0;
    }
}
