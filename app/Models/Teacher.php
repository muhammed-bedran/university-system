<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
class Teacher extends Authenticatable
{
    use TwoFactorAuthenticatable;
    //
    protected $fillable = [
        'name',
        'email',
        'employee_number',
        'password',
        'department_id'
    ];
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
