<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'vaitro_id',
        'giangvien_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function vaiTro(): BelongsTo
    {
        return $this->belongsTo(VaiTro::class, 'vaitro_id');
    }
    public function giangVien(): BelongsTo
    {
        return $this->belongsTo(GiangVien::class, 'giangvien_id');
    }
        public function coVaiTro(string $maVaiTro): bool
    {
        return $this->vaiTro->ma_vai_tro === $maVaiTro;
    }
    public function laAdmin(): bool
    {
        return $this->coVaiTro('admin');
    }
}