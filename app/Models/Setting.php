<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A class defines the system settings with relations
 */
class Setting extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const PAGE_RESULT_LIMIT = 10;
    protected $guarded = ['id', 'uuid'];
}
