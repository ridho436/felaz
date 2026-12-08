<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Report extends Model
{
    use SoftDeletes;

    protected $table = 'reports';

    public $timestamps = false;

    protected $fillable = [
        'report_code',
        'category',
        'description',
        'status',
        'created_at',
        'access_expires_at',
        'access_revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'access_expires_at' => 'datetime',
            'access_revoked_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}