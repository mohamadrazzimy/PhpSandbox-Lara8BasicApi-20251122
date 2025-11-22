<?php
// App\Console\Commands\CheckUserCountCommand.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckUserCountCommand extends Command
{
    protected $signature = 'usercount:check';
    
    protected $description = 'Check row count for users table';

    public function handle()
    {
        $userCount = DB::table('users')->count();
        Log::info("User count: $userCount");
        //Log::info("User count test");
    }
}
?>
