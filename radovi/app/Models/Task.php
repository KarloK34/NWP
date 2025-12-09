<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'naziv_hr',
        'naziv_en',
        'zadatak',
        'tip_studija',
        'nastavnik_id',
    ];

    /**
     * Relacija sa nastavnikom
     */
    public function nastavnik(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nastavnik_id');
    }

    /**
     * Relacija sa prijavama
     */
    public function applications(): HasMany
    {
        return $this->hasMany(TaskApplication::class);
    }

    /**
     * Provjeri je li rad prihvaćen
     */
    public function isAccepted(): bool
    {
        return $this->applications()->where('status', 'accepted')->exists();
    }
}
