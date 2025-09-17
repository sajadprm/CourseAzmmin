<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    protected $guarded = [];
    public function files()
    {
        return $this->hasMany(File::class);
    }
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function logs()
    {
        return $this->hasMany(LogViewUser::class);
    }
}
