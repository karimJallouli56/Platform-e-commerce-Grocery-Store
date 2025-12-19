<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AccountInformation extends Model
{
    use HasFactory;

    protected $table = 'account_information';

    protected $fillable = [
        'user_id',
        'phone',
        'gender',
        'dob',
        'address',
        'country',
        'state',
        'city',
        'postal_code',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
