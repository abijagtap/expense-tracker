<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'expense_date', 'item', 'category', 'price', 'payment_method', 'notes'
    ];

    protected function casts(): array
    {
        return ['expense_date' => 'date', 'price' => 'decimal:2'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
