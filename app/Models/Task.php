<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    //
    use SoftDeletes;
    public $table = 'task_tabke';

    protected $fillable = [
        'description',
    ];

    public function isCompleted(){
        return $this-> complete_at !== null;
    }
}
