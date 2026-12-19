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
    /**
     * Hiển thị form đăng nhập
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập bằng tên đăng nhập và mật khẩu
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        // Auth::attempt tìm user theo username và so khớp mật khẩu đã mã hóa
        if (Auth::attempt($credentials)) {
            // Tạo lại session id để chống tấn công chiếm phiên (session fixation)
            $request->session()->regenerate();

            // intended(): quay về trang người dùng định vào trước khi bị yêu cầu đăng nhập
            return redirect()->intended(route('home'));
        }

        return back()
            ->withErrors(['username' => 'Tên đăng nhập hoặc mật khẩu không đúng.'])
            ->onlyInput('username');
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Hủy session cũ và tạo token CSRF mới
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất.');
    }

    /**
     * Hiển thị form đăng ký
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Xử lý đăng ký: chỉ email đã có trong hồ sơ giảng viên và chưa có tài khoản mới được đăng ký
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|alpha_dash|max:50|unique:users,username',
            // exists: email phải có trong bảng giangvien; unique: email chưa được dùng cho tài khoản nào
            'email' => 'required|email|exists:giangvien,email|unique:users,email',
            // confirmed: phải có ô password_confirmation trùng khớp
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
            // Mã hóa mật khẩu một chiều trước khi lưu
            'password' => Hash::make($data['password']),
            // Tài khoản tự đăng ký luôn có vai trò Giảng viên
            'vaitro_id' => VaiTro::where('ma_vai_tro', 'giang_vien')->value('id'),
            'giangvien_id' => $giangVien->id,
        ]);

        // Đăng nhập luôn sau khi đăng ký
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Đăng ký thành công! Xin chào ' . $user->name . '.');
    }

    /**
     * Hiển thị form quên mật khẩu (bước 1: xác minh)
     */
    public function showForgot()
    {
        return view('auth.forgot');
    }

    /**
     * Xác minh email và số điện thoại khớp với hồ sơ giảng viên đã có tài khoản
     */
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

        // Ghi nhớ tài khoản đã xác minh trong session để sang bước đặt mật khẩu mới
        $request->session()->put('reset_user_id', $giangVien->user->id);

        return redirect()->route('password.reset');
    }

    /**
     * Hiển thị form đặt lại mật khẩu (bước 2)
     */
    public function showReset(Request $request)
    {
        $userId = $request->session()->get('reset_user_id');

        // Chưa qua bước xác minh thì quay lại bước 1
        if (! $userId) {
            return redirect()->route('password.request');
        }

        $user = User::findOrFail($userId);

        return view('auth.reset', compact('user'));
    }

    /**
     * Lưu mật khẩu mới
     */
    public function reset(Request $request)
    {
        $userId = $request->session()->get('reset_user_id');

        if (! $userId) {
            return redirect()->route('password.request');
        }

        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password
.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Mật khẩu nhập lại không khớp.',
        ]);

        User::findOrFail($userId)->update(['password' => Hash::make($request->password)]);

        // Xóa dấu xác minh để không dùng lại được
        $request->session()->forget('reset_user_id');

        return redirect()->route('login')->with('success', 'Đặt lại mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.');
    }
}
