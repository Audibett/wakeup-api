<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScanTarget extends Model
{
    protected $fillable = ['alarm_id', 'label', 'code'];

    public function alarm() { return $this->belongsTo(Alarm::class); }
}