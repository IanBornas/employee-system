<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Employee extends Authenticatable
{
    use HasFactory, HasUuids, Notifiable, SoftDeletes, LogsActivity;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'employee_id',       // Unique employee identifier
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'marital_status',
        'nationality_id',
        'other_id',
        'drivers_license_number',
        'license_expiry_date',
        'personal_email',
        'work_email',
        'mobile_phone',
        'home_phone',
        'work_phone',
        'password',
        'mocked_time',
        'user_id',           // Added for user relationship
        'position',          // Added for employee position
        'department',        // Added for employee department
        'status',            // Added for employee status (active/inactive)
        'hire_date',         // Added for employee hire date
        'termination_date',  // Added for employee termination
        'termination_reason', // Added for termination reason
    ];


    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
        'is_2fa_enabled' => 'boolean',
        'date_of_birth' => 'date:Y-m-d',
        'license_expiry_date' => 'date:Y-m-d',
        'hire_date' => 'date:Y-m-d',           // hire date
        'termination_date' => 'date:Y-m-d',    // termination
        'mocked_time' => 'datetime',
    ];

    public function address()
    {
        return $this->hasOne(Address::class, 'employee_id', 'id');
    }

    public function emergencyContacts(): HasMany
    {
        return $this->hasMany(EmergencyContact::class);
    }

    /** gets user record based on employee_id */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'employee_id', 'employee_id');
    }

    //Activity Logs
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['employee_id', 'first_name', 'last_name', 'status', 'position', 'department'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('employee');
    }

}
