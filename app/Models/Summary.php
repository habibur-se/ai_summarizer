<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Summary extends Model
{
    protected $fillable = [
        'source_type','input','input_hash','length','model',
        'tokens_in','tokens_out','summary','status'
    ];
}
