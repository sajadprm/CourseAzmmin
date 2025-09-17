<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogViewUser extends Model
{
    protected $guarded = [];


    public function course()
    {
        return $this->belongsTo(Course::class);
    }
    public function file()
    {
        return $this->belongsTo(File::class);
    }
    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }
}
