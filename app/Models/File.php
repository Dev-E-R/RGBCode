<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class File extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'extension',
        'content',
        'user_id',
    ];

    /**
     * Relación con el usuario creador del archivo
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación con los usuarios colaboradores
     */
    public function collaborators(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'file_collaborators')
                    ->withTimestamps();
    }
}
