<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * Fields that can be mass-assigned.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customer_name',
        'phone',
        'booking_date',
        'service_type',
        'notes',
        'status',
        'created_by',
    ];

    /**
     * Casts for attributes.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'booking_date' => 'datetime',
    ];

    /**
     * The user who created the booking (if any).
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
