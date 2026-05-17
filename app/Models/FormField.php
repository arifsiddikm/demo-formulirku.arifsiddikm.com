<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    protected $fillable = [
        'form_id', 'type', 'label', 'description', 'placeholder',
        'required', 'order', 'options', 'settings',
    ];

    protected $casts = [
        'required' => 'boolean',
        'options' => 'array',
        'settings' => 'array',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function answers()
    {
        return $this->hasMany(FormAnswer::class);
    }
}
