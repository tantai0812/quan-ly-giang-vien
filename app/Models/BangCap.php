<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class BangCap extends Model
{
    protected $table = 'bangcap';
    protected $fillable = ['ten_bang_cap'];

    public function giangViens(): HasMany
    {
        return $this->hasMany(GiangVien::class, 'bangcap_id');
    }
}