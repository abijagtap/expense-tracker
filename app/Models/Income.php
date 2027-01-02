<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Income extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'income_date', 'source', 'category', 'amount', 'payment_method', 'notes'
    ];

    protected function casts(): array
    {
        return ['income_date' => 'date', 'amount' => 'decimal:2'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
