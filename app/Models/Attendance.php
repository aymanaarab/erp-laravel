<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'in_time',
        'out_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'in_time' => 'datetime:H:i',
            'out_time' => 'datetime:H:i',
        ];
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
