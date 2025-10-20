<?php

namespace Azmolla\AppContext\Models;

use Illuminate\Database\Eloquent\Model;

class AppContext extends Model
{
    /**
     * @var string
     */
    protected $table = 'app_context';

    /**
     * @var array
     */
    protected $fillable = [
        'key', 'value',
    ];

    /**
     * @var mixed
     */
    public $timestamps = false;
}
