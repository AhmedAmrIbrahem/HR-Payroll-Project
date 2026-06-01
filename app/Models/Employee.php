<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;


class Employee extends Model
{
    use HasFactory, HasTranslations;


    public $translatable = ['name'];
    protected $table = 'employees';
    protected $guarded = [];

    protected static function booted()
    {
        static::saved(fn ($employee) => Employee::clearEmployeeCache());
        static::deleted(fn ($employee) => Employee::clearEmployeeCache());
    }

    protected static function clearEmployeeCache()
    {
        Cache::flush();
    }

    public function attachments(){
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public function sections(){
        return $this->belongsTo(Section::class,'section_id');
    }

    public function specializations()
    {
        return $this->belongsTo(Specialization::class,'specialization_id');
    }

    public function workplaces()
    {
        return $this->belongsTo(Workplace::class,'workplace_id');
    }
}
