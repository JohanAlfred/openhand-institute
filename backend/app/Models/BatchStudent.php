<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchStudent extends Model
{
    use HasFactory;

    protected $table = 'batch_student';

    protected $fillable = [
        'batch_id',
        'student_id',
        'admission_fee',
        'monthly_fee',
        'enrolled_at',
        'status',
    ];

    protected $casts = [
        'admission_fee' => 'decimal:2',
        'monthly_fee' => 'decimal:2',
        'enrolled_at' => 'date',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function getTotalPaidAttribute()
    {
        return $this->payments()->sum('amount');
    }

    public function payments()
    {
        return $this->hasMany(Payment::class, 'batch_student_id');
    }
}