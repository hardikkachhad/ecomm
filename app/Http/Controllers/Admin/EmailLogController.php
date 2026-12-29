<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class EmailLogController extends Controller
{
    public function index(): View
    {
        $directory = storage_path('app/mail_inbox');
        $emails = [];

        if (File::isDirectory($directory)) {
            $files = collect(File::files($directory))
                ->sortByDesc(fn ($file) => $file->getMTime());

            foreach ($files as $file) {
                $decoded = json_decode(File::get($file->getPathname()), true);
                if (is_array($decoded)) {
                    $decoded['file'] = $file->getFilename();
                    $emails[] = $decoded;
                }
            }
        }

        return view('admin.emails.index', compact('emails'));
    }

    public function clear(): RedirectResponse
    {
        $directory = storage_path('app/mail_inbox');
        if (File::isDirectory($directory)) {
            File::cleanDirectory($directory);
        }

        return redirect()->route('admin.emails.index')
            ->with('success', 'Email inbox cleared.');
    }
}
