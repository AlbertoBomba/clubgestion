<?php

namespace App\Http\Controllers;

use App\Models\CoachProfile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class CoachFileController extends Controller
{
    public function show(int $coach, string $kind, ?int $document = null)
    {
        Gate::authorize('manage-coach-profiles');
        $profile = CoachProfile::where('sports_school_id', auth()->user()->sports_school_id)->findOrFail($coach);
        $disk = Storage::disk('coach-files');

        if ($kind === 'document' && $document !== null) {
            $file = $profile->documents()->findOrFail($document);
            abort_unless($disk->exists($file->path), 404);

            return $disk->download($file->path, $file->name, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
        }

        abort_unless(in_array($kind, ['photo', 'signature'], true) && $document === null, 404);
        $path = $profile->$kind;
        abort_unless($path && $disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
