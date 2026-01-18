<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PurgeExpiredPasswords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:purge-expired-passwords';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automated command that will delete passwords that have exceeded their lifespan.';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $purge = DB::table('shared_passwords')
            ->whereRaw('created_at < DATE_SUB(NOW(), INTERVAL time_valid HOUR)')
            ->delete();

        $this->info("Deleted {$purge} expired shared passwords.");

        return Command::SUCCESS;
    }
}
