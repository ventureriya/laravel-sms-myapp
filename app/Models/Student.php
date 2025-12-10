<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon; // Add this line

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'address',
        'date_of_birth'
    ];

    // Add this casting section
    protected $casts = [
        'date_of_birth' => 'date', // This tells Laravel it's a date field
    ];

    // Add this mutator method to handle the date format conversion
    public function setDateOfBirthAttribute($value)
    {
        if ($value) {
            try {
                // Try to parse the date in m/d/Y format (07/11/2025)
                $this->attributes['date_of_birth'] = Carbon::createFromFormat('m/d/Y', $value);
            } catch (\Exception $e) {
                // If that fails, try other common formats
                try {
                    $this->attributes['date_of_birth'] = Carbon::parse($value);
                } catch (\Exception $e) {
                    // If still fails, set as is and let database/validation handle it
                    $this->attributes['date_of_birth'] = $value;
                }
            }
        }
    }
}