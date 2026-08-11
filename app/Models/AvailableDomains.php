<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvailableDomains extends Model
{
    use HasFactory;

    protected $table = 'available_domains';

    protected $fillable = [
        'domain', 'status', 'info', 'from', 'rate'
    ];
}
