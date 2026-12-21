<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = ['no_anggota', 'nama', 'telepon'];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}