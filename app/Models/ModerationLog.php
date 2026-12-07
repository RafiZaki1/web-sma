<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class ModerationLog extends Model
{
    use HasUuids;

    public const UPDATED_AT = null;

    protected $fillable = ['context', 'field', 'verdict', 'reason_code', 'matched_term', 'ip_hash'];

    protected $hidden = ['ip_hash'];
}
