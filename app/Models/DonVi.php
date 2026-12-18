<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class DonVi extends Model
{
    protected $table = 'donvi';
    protected $fillable = ['ten_don_vi', 'parent_id'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'parent_id');
    }
    public function children(): HasMany
    {
        return $this->hasMany(DonVi::class, 'parent_id');
    }
    public function giangViens(): HasMany
    {
        return $this->hasMany(GiangVien::class, 'donvi_id');
    }
    public function tenDayDu(): string
    {
        return $this->parent ? $this->ten_don_vi . ' - ' . $this->parent->ten_don_vi : $this->ten_don_vi;
    }
}