<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportRecord extends Model
{
    protected $fillable = [
        'upload_id', 'handle', 'title', 'status', 
        'shopify_product_id', 'error_message'
    ];

    public function upload()
    {
        return $this->belongsTo(Upload::class);
    }
}