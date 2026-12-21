<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessProfileImageJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ImageController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $user = Auth::user();
        $tempPath = $request->file('image')->store('temp/profiles', 'local');

        // NOTE: processed synchronously because the current deployment (Vercel
        // container) has no queue worker. The job itself streams the file so
        // memory use stays low. Switch to ProcessProfileImageJob::dispatch()
        // once a worker is available in production.
        try {
            ProcessProfileImageJob::dispatchSync($user->id, $tempPath);
        } catch (Throwable $e) {
            // Never leave temp files behind on failure.
            Storage::disk('local')->delete($tempPath);
            throw $e;
        }

        return redirect()->back()->with('success', 'Profile image uploaded and is being processed!');
    }

    public function destroy()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->profile_image) {
            Storage::disk('supabase')->delete($user->profile_image);
            $user->update(['profile_image' => null]);

            return redirect()->back()->with('success', 'Profile image deleted successfully!');
        }

        return redirect()->back()->with('error', 'No profile image to delete.');
    }
}
