<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Person extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'qr_code',
    ];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public static function generateUniqueQrCode(): string
    {
        do {
            $code = 'attendance-person:' . Str::uuid()->toString();
        } while (static::query()->where('qr_code', $code)->exists());

        return $code;
    }

    public function isPresentOn(string $date): bool
    {
        return $this->attendances()->whereDate('attendance_date', $date)->exists();
    }
}
