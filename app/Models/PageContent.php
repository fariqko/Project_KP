<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PageContent extends Model
{
    protected $fillable = ['page', 'key', 'value'];

    /**
     * Ambil semua konten satu halaman sebagai array key => value
     */
    public static function getPage(string $page): array
    {
        return Cache::remember("page_content_{$page}", 300, function () use ($page) {
            return static::where('page', $page)->pluck('value', 'key')->toArray();
        });
    }

    /**
     * Simpan banyak konten sekaligus, flush cache halaman tersebut
     */
    public static function savePage(string $page, array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['page' => $page, 'key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget("page_content_{$page}");
    }
}
