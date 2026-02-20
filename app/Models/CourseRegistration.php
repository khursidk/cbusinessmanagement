<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
class CourseRegistration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_name',
        'mobile',
        'email',
        'course',
        'branch',
        'age_class',
        'additional_info',
        'status',
        'reference_number'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->reference_number = 'REG-' . date('Ymd') . '-' . strtoupper(Str::random(6));
        });
    }

    // Define course options
    public static function getCourseOptions()
    {
        return [
        'pgdca' => 'PGDCA',
        'tally' => 'Tally',
        'steno' => 'Steno',
        'spoken_english' => 'Spoken English',
        'web_dev' => 'Web Development / Web Designing',
    ];
    }

    // Define branch options
    public static function getBranchOptions()
    {
        return [
        'acharya_vihar' => 'Acharya Vihar',
        'vani_vihar' => 'Vani Vihar',
        'Rasulgarh' => 'Rasulgarh',
        'Jaydev_Vihar' => 'Jaydev Vihar',
        'NALCO' => 'NALCO',
        'Apollo_Hospital_Area' => 'Apollo Hospital Area',
        'Nayapalli' => 'Nayapalli',
      
    ];
    }

    // Define status options
    public static function getStatusOptions()
    {
        return [
            'pending' => 'Pending',
            'contacted' => 'Contacted',
            'joined' => 'Joined',
            'cancelled' => 'Cancelled',
            'waiting_list' => 'Waiting List'
        ];
    }

    // Get status color
    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'contacted' => 'info',
            'joined' => 'success',
            'cancelled' => 'danger',
            'waiting_list' => 'secondary'
        ];

        return $colors[$this->status] ?? 'secondary';
    }
}