<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class todo extends Model
{
    protected $fillable = ["dateline","is_completed","name",'priority_level','project_id','description'];
    /** @use HasFactory<\Database\Factories\TodoFactory> */
    use HasFactory;

    public function project() {
        return $this-> belongsTo(project::class);
    }
}

 