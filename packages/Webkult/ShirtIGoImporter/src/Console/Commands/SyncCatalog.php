<?php

namespace Webkult\ShirtIGoImporter\Console\Commands;

use Illuminate\Console\Command;
use Webkult\ShirtIGoImporter\Services\ShirtigoImporter;

class SyncCatalog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'webkult:shirtigo:sync-catalog';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Categories and Products from Shirtigo';

    /**
     * The importer instance.
     *
     * @var \Webkult\ShirtIGoImporter\Services\ShirtigoImporter
     */
    protected $importer;

    /**
     * Create a new command instance.
     *
     * @param  \Webkult\ShirtIGoImporter\Services\ShirtigoImporter  $importer
     * @return void
     */
    public function __construct(ShirtigoImporter $importer)
    {
        parent::__construct();
        $this->importer = $importer;
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $this->info('Starting Shirtigo Sync...');
        
        $this->info('Syncing Categories...');
        $this->importer->syncCategories($this->output);
        
        $this->info('Syncing Products...');
        $this->importer->syncProducts($this->output);
        
        $this->info('Sync Complete!');
    }
}
