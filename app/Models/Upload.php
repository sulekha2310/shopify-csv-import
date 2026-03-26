<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Upload extends Model
{
    use HasFactory;

    protected $fillable = [
        'file_name', 'file_path', 'status', 
        'total_products', 'success_count', 'failed_count'
    ];

    public function importRecords()
    {
        return $this->hasMany(ImportRecord::class);
    }
}