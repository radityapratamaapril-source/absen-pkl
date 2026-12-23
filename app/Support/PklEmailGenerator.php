<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Str;

class PklEmailGenerator
{
    public static function generate(string $name, ?string $schoolName = null, ?string $nisNim = null): string
    {
        $domain = 'pkl.kemang.id';

        $baseLocal = $nisNim
            ? Str::slug(trim($nisNim), '.')
            : Str::slug($name, '.');

        if ($baseLocal === '') {
            $baseLocal = 'peserta';
        }

        $schoolSlug = $schoolName ? Str::slug($schoolName, '') : '';
        $candidate = $schoolSlug !== '' && ! $nisNim
            ? "{$baseLocal}.{$schoolSlug}@{$domain}"
            : "{$baseLocal}@{$domain}";

        if (! User::where('email', $candidate)->exists()) {
            return $candidate;
        }

        $counter = 2;
        while (true) {
            $withSuffix = preg_replace('/@/', ".{$counter}@", $candidate, 1);
            if (! User::where('email', $withSuffix)->exists()) {
                return $withSuffix;
            }
            $counter++;
        }
    }
}