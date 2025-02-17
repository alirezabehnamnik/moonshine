<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CasVipBuyers extends Model
{
    protected $connection = 'server';
    protected $table = 'cas_vip_buyers';
    // protected $primaryKey = 'tbx_id';
    protected $fillable = [ 'tbx_id', 'amount', 'used'];
    public $timestamps = false;
}
