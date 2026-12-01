<?php

namespace App\Http\Controllers;

use Illuminate\Http\UploadedFile;

abstract class Controller
{
    /** Validation rule for uploaded pictures: real images only, no SVG. */
    public const IMAGE_RULE = 'image|mimes:jpg,jpeg,png,gif,webp|max:4096';

    /** Accounts shown on the login page; they must stay usable for every visitor. */
    public const DEMO_EMAILS = ['admin@gmail.com', 'member@gmail.com'];

    /**
     * Store an uploaded picture on the public disk under a random name with an
     * extension derived from the detected MIME type (never the client name),
     * and return the public path relative to the web root (e.g. "storage/games/x.jpg").
     */
    protected function storePicture(UploadedFile $file, string $dir): string
    {
        return 'storage/'.$file->store($dir, 'public');
    }
}
