<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessProfileImageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $userId,
        public string $tempPath
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $sourceDisk = Storage::disk('local');
        $destinationDisk = Storage::disk('supabase');
        $user = User::find($this->userId);
        if (!$user) {
            $sourceDisk->delete($this->tempPath);
            return;
        }
        if (!$sourceDisk->exists($this->tempPath)) {
            return;
        }
        $extension = pathinfo($this->tempPath, PATHINFO_EXTENSION);
        $filename = 'profile-avatar/' . $user->id . '/' .
            Str::uuid() .
            ($extension ? '.' . $extension : '');
        $destinationDisk->put(
            $filename,
            $sourceDisk->get($this->tempPath)
        );
        $oldAvatar = $user->profile_image;
        $user->update([
            'profile_image' => $filename,
        ]);
        if ($oldAvatar && $oldAvatar !== $filename) {
            $destinationDisk->delete($oldAvatar);
        }
        $sourceDisk->delete($this->tempPath);
    }
}
