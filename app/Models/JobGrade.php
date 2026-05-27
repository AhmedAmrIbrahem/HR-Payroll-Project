<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class JobGrade extends Model
{
    use HasFactory,HasTranslations;

    public $translatable = ['name'];
    protected $table = 'job_grades';
    protected $fillable = ['name'];
}
