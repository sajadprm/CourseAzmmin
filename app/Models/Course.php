<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];
    public function users()
    {
        return $this->belongsToMany(User::class, 'course_user');
    }

    public function stages()
    {
        return $this->hasMany(Stage::class, 'course_id');
    }
    public function test()
    {
        return $this->hasOne(Test::class);
    }
}
