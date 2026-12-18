<?php

namespace App\Support;

use App\Models\Setting;

/** The store of this site, shown first in the subject of office emails: all stores send to one inbox. */
class Store
{
    public const DEFAULT_LABEL = 'ΘΕΣΣΑΛΟΝΙΚΗ';

    public static function tag(): string
    {
        return '['.(Setting::get('store_label') ?: self::DEFAULT_LABEL).'] ';
    }
}
