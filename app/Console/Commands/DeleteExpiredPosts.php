<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeleteExpiredPosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'posts:delete-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Soft delete posts older than 48 hours that are not resolved';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiryTime = now()->subHours(48);

        $deletedCount = Post::where('created_at', '<', $expiryTime)
            ->where('is_resolved', false)
            ->delete();

        Log::info("Deleted $deletedCount expired posts.");

        $this->info("Successfully deleted $deletedCount expired posts.");

        return Command::SUCCESS;
    }
}
