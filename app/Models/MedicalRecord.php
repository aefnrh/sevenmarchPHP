<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MedicalRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'record_number',
        'reservation_id',
        'pet_id',
        'doctor_id',
        'created_by',
        'updated_by',
        'examination_date',
        'weight',
        'body_temperature',
        'complaint',
        'examination_result',
        'diagnosis',
        'medical_action',
        'prescription',
        'doctor_notes',
        'next_control_date',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'weight' => 'decimal:2',
        'body_temperature' => 'decimal:2',
        'next_control_date' => 'date',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}