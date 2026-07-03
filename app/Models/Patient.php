<?php

namespace App\Models;

use App\Models\Concerns\ReusesDeletedIds;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory, ReusesDeletedIds;

    protected $primaryKey = 'patient_id';

    protected $fillable = [
        'user_id',
        'email',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
