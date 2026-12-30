<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'nama_penyewa',
        'no_whatsapp',
        'equipment_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'jumlah',
        'total_harga',
        'status',
    ];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}