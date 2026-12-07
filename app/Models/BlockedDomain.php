<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlockedDomain extends Model
{
    public const TYPES = ['GAMBLING', 'PHISHING', 'OTHER'];

    protected $fillable = ['domain', 'type', 'source', 'note'];
}
