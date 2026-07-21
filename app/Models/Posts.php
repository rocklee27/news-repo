<?php

namespace App\Models;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;

class Posts extends Model
{
    protected $fillable = [
        'title',
        'content',
        'user_id',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function createdAt(): Attribute
    {
    return Attribute::make(
        get: fn ($value) => Carbon::parse($value)->translatedFormat('l, d F Y'),
    );
    }
}
