<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CharityGift extends Model
{
    protected $table = 'charity_gifts';

    protected $fillable = ['gift_label', 'kind', 'given_on', 'amount', 'recipient', 'handed', 'note'];

    protected $casts = ['given_on' => 'date', 'amount' => 'decimal:2', 'handed' => 'boolean'];
}
