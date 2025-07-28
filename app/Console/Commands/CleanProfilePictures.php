<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CleanProfilePictures extends Command
{
    protected $signature = 'profile:clean-pictures';
    protected $description = 'Clean invalid profile picture paths in the users table';

    public function handle()
    {
        $users = User::whereNotNull('profile_picture')
            ->where('profile_picture', 'LIKE', '%AppData\\Local\\Temp%')
            ->get();

        $count = 0;
        foreach ($users as $user) {
            $this->info("Found invalid path for user {$user->id}: {$user->profile_picture}");
            $user->profile_picture = null;
            $user->save();
            $count++;
        }

        $this->info("Cleanup completed. Updated {$count} records.");
    }
}