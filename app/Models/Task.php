<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

  protected $fillable = ['title', 'description', 'date', 'status', 'is_completed'];
    protected $casts = [
        'date' => 'date',
        'is_completed' => 'boolean',
    ];

    // Fungsi tambahan untuk cek apakah task urgent
    public function isUrgent(): bool
    {
        if (!$this->date) return false;

        return Carbon::parse($this->date)->diffInDays(now(), false) <= 3;
    }
}
