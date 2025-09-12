<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Exports\StockExport;
use Maatwebsite\Excel\Facades\Excel;

class TestExcelExport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-excel-export';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Excel export functionality';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Excel export...');
        
        try {
            $export = new StockExport();
            $data = $export->collection();
            
            $this->info('Data count: ' . $data->count());
            $this->info('First item: ' . json_encode($data->first()));
            
            // Test export to file
            Excel::store($export, 'test-export.xlsx');
            $this->info('Excel file created successfully: storage/app/test-export.xlsx');
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}
