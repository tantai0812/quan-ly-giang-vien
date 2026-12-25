<?php
namespace App\Http\Controllers;
use App\Models\GiangVien;
use App\Models\User;
use App\Models\VaiTro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }
        return back()
            ->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu không đúng.'])
            ->onlyInput('username');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất.');
    }
    public function showRegister()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            'email' => 'required|email|exists:giangvien,email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'username.alpha_dash' => 'Tên đăng nhập chỉ gồm chữ không dấu, số, dấu gạch ngang và gạch dưới.',
            'username.unique' => 'Tên đăng nhập đã được sử dụng.',
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'email.exists' => 'Email không có trong danh sách giảng viên của Khoa.',
            'email.unique' => 'Email này đã được đăng ký tài khoản.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);
        $giangVien = GiangVien::where('email', $data['email'])->first();
        $user = User::create([
            'username' => $data['username'],
            'name' => $giangVien->ho_ten,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'vaitro_id' => VaiTro::where('ma_vai_tro', 'giang_vien')->value('id'),
            'giangvien_id' => $giangVien->id,
        ]);
        Auth::login($user);
        return redirect()->route('home')->with('success', 'Đăng ký thành công! Xin chào ' . $user->name . '.');
    }
    public function showForgot()
    {
        return view('auth.forgot');
    }
    public function verifyForgot(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'so_dien_thoai' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không đúng định dạng.',
            'so_dien_thoai.required' => 'Vui lòng nhập số điện thoại.',
        ]);
        $giangVien = GiangVien::where('email', $data['email'])
            ->where('so_dien_thoai', $data['so_dien_thoai'])
            ->first();
        if (! $giangVien || ! $giangVien->user) {
            return back()
                ->withErrors(['email' => 'Thông tin không khớp với tài khoản nào trong hệ thống.'])
                ->onlyInput('email', 'so_dien_thoai');
        }
        $request->session()->put('reset_user_id', $giangVien->user->id);
        return redirect()->route('password.reset');
    }
    public function showReset(Request $request)
    {
        $userId = $request->session()->get('reset_user_id');
        if (! $userId) {
            return redirect()->route('password.request');
        }
        $user = User::findOrFail($userId);
        return view('auth.reset', compact('user'));
    }
    public function reset(Request $request)
    {
        $userId = $request->session()->get('reset_user_id');
        if (! $userId) {
            return redirect()->route('password.request');
        }
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);
        User::findOrFail($userId)->update(['password' => Hash::make($request->password)]);
        $request->session()->forget('reset_user_id');
        return redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.');
    }
}