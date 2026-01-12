<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UselessFact extends Model
{
    use HasFactory;

    // Specify the table name (optional if Laravel's naming convention is followed)
    protected $table = 'useless_facts';

    // Define the primary key field, and specify that it is non-incrementing and a string.
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';

    // Allow mass assignment for the following fields.
    protected $fillable = [
        'id',
        'text',
        'source',
        'source_url',
        'language',
        'permalink',
    ];
}