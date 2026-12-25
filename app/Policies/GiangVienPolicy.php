<?php
namespace App\Policies;
use App\Models\GiangVien;
use App\Models\User;
class GiangVienPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }
    public function view(User $user, GiangVien $giangVien): bool
    {
        if ($user->laAdmin() || $user->coVaiTro('truong_khoa')) {
            return true;
        }
        if ($user->coVaiTro('to_truong')) {
            return $user->giangVien->donvi_id === $giangVien->donvi_id;
        }
        return $user->giangvien_id === $giangVien->id;
    }
    public function create(User $user): bool
    {
        return $user->laAdmin();
    }
    public function update(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }
    public function delete(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }
    public function restore(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }
    public function forceDelete(User $user, GiangVien $giangVien): bool
    {
        return $user->laAdmin();
    }
}