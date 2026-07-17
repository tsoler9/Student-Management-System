<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'dob',
        'address',
        'contact_number',
        'scholarship_accredited',
        'avatar',
        'status',
        'created_by',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function firstName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ucwords(strtolower($value)),
            set: fn($value) => ucwords(strtolower($value)),
        );
    }

    protected function middleName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ucwords(strtolower($value)),
            set: fn($value) => ucwords(strtolower($value)),
        );
    }

    protected function lastName(): Attribute
    {
        return Attribute::make(
            get: fn($value) => ucwords(strtolower($value)),
            set: fn($value) => ucwords(strtolower($value)),
        );
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) =>
            !empty($attributes['avatar']) &&
            Storage::disk('public')->exists($attributes['avatar'])
            ? Storage::disk('public')->url($attributes['avatar'])
            : null
        );
    }

    protected function canModify(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) => $attributes['created_by'] == auth()->id()
        ); 
    }

    #[Scope]
    protected function filter(Builder $query, $filter=[]): void
    {
         $query->when(
             $filter['status'] ?? '',
             fn($query, $value) => $query->where('status', $value)
        )->when(
            $filter['created_by'] ?? '',
            fn($query, $value) => $query->where('created_by', $value)
        ); 
    }
}