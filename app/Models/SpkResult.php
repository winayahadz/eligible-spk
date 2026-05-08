<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpkResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'v_score',
        'rank',
        'rank_pakar',
        'proba_ml',
        'label_ml',
        'skor_hybrid',
        'is_eligible',
    ];

    protected $casts = [
        'is_eligible' => 'boolean',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
