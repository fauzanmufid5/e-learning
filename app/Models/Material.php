<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'module_id',
        'title',
        'description',
        'type',
        'file_path',
        'file_type',
        'file_size',
        'url',
        'order',
    ];

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
