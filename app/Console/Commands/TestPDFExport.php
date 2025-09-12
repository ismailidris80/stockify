<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\ReportController;

class TestPDFExport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-pdf-export';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test PDF export functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing PDF export...');
        
        try {
            $controller = app()->make(ReportController::class);
            $response = $controller->exportStockPDF();
            
            $this->info('PDF export test completed successfully!');
            $this->info('Response type: ' . get_class($response));
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile());
            $this->error('Line: ' . $e->getLine());
        }
    }
}
