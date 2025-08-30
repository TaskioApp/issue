<?php

namespace Taskio\Issue\Console\Commands;

use Illuminate\Console\Command;

class IssueCommand extends Command
{
    protected $signature = 'taskio:issue';
    protected $description = 'Command for Issue module';
    public function handle()
    {
        $this->info('Issue executed successfully.');
    }
}
