<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
class GiangVien extends Model
{
    use HasFactory;
    protected $table = 'giangvien';
    protected $fillable = ['ma_gv', 'ho_ten', 'email', 'so_dien_thoai', 'donvi_id', 'bangcap_id'];
    public function donVi(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'donvi_id');
    }
    public function bangCap(): BelongsTo
    {
        return $this->belongsTo(BangCap::class, 'bangcap_id');
    }
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'giangvien_id');
    }
    public static function taoMaMoi(): string
    {
        $maLonNhat = static::orderByDesc('ma_gv')->value('ma_gv');
        $soTiepTheo = $maLonNhat ? (int) substr($maLonNhat, 2) + 1 : 1;
        return sprintf('GV%03d', $soTiepTheo);
    }
        public function scopeHienThiCho(Builder $query, User $user): void
    {
        if ($user->coVaiTro('admin') || $user->coVaiTro('truong_khoa')) {
            return;
        }
        if ($user->coVaiTro('to_truong')) {
            $query->where('donvi_id', $user->giangVien->donvi_id);
            return;
        }
        $query->where('id', $user->giangvien_id);
    }
}