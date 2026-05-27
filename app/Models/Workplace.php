<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Workplace extends Model
{
    use HasFactory,HasTranslations;

    public $table = 'workplaces';
    public $fillable = ['name'];
    public $translatable = ['name'];
}
