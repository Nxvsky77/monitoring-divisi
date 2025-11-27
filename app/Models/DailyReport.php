<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'division_id',
        'tanggal',
        'ringkasan_kegiatan',
        'kendala_catatan',
        'rencana_tindak_lanjut',
        'kesimpulan',
        'file_path',
        'file_original_name',
        'file_type',
        'file_size',
    ];

    protected $dates = ['tanggal'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function division()
    {
        return $this->belongsTo(Division::class);
    }
}
