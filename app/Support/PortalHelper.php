<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Str;

class PortalHelper
{
    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        if (empty($parts)) {
            return 'U';
        }
        if (count($parts) === 1) {
            return Str::upper(Str::substr($parts[0], 0, 2));
        }

        return Str::upper(Str::substr($parts[0], 0, 1).Str::substr($parts[1], 0, 1));
    }

    public static function thumbnailUrl(?string $thumbnail): ?string
    {
        if (! $thumbnail) {
            return null;
        }
        if (Str::startsWith($thumbnail, ['http://', 'https://', '/'])) {
            return $thumbnail;
        }

        return asset('storage/'.$thumbnail);
    }

    public static function statusBadge(string $status): array
    {
        return match ($status) {
            'draft' => ['label' => 'Draft', 'class' => 'bg-neutral-200 text-neutral-800'],
            'pending' => ['label' => 'Menunggu review', 'class' => 'bg-amber-100 text-amber-800'],
            'rejected' => ['label' => 'Perlu revisi', 'class' => 'bg-red-100 text-red-700'],
            'published' => ['label' => 'Terbit', 'class' => 'bg-[#e2ecdf] text-[#436a56]'],
            default => ['label' => $status, 'class' => 'bg-neutral-200 text-neutral-800'],
        };
    }

    public static function formatDate(mixed $date): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('j M Y');
    }

    public static function formatDateTime(mixed $date): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat('j M Y, H:i');
    }
}
