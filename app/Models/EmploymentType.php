<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class EmploymentType extends Model
{
    use HasFactory,HasTranslations;
    public $table = 'employment_types';
    public $fillable =['name'];
    public $translatable = ['name'];
}
