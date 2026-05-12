<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Mesure extends Model {
    protected $fillable = [
        's1','s2','s3','s4','s5','s6',
        't1','t2','t3',
        'h1','h2','h3',
        'rssi'
    ];
}
