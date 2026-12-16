<?php

namespace App\Console\Commands;

use App\Http\Controllers\TempController;
use Illuminate\Console\Command;

class DaoRecycleIds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:dao-recycle-ids';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate 62 $20 Slave IDs (4 per minute) for DAO members who reached 4x capping.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        app(TempController::class)->daoRecycleIds();

        return Command::SUCCESS;
    }
}

