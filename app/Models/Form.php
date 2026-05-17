<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Form extends Model
{
    protected $fillable = [
        'user_id', 'title', 'description', 'slug', 'style',
        'cover_image', 'bg_color', 'text_color', 'accent_color', 'button_color',
        'is_active', 'accept_responses', 'confirmation_message',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'accept_responses' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($form) {
            if (empty($form->slug)) {
                $form->slug = Str::slug($form->title) . '-' . Str::random(6);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('order');
    }

    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    public function getPublicUrlAttribute()
    {
        return route('forms.show', $this->slug);
    }
}
