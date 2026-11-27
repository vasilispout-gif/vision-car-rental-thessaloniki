<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** One exact text of the rental terms, as accepted by customers (never edited, only added). */
class TermsVersion extends Model
{
    public const UPDATED_AT = null;

    protected $guarded = [];
}
