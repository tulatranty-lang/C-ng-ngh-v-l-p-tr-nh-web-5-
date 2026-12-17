<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    public function AuthLogin(): ?RedirectResponse
    {
        $adminId = Session::get('admin_id');

        if ($adminId) {
            return null;
        }

        return redirect()->route('admin.login');
    }

    public function index(): View
    {
        return view('admin_login');
    }

    public function show_dashboard(): View|RedirectResponse
    {
        if ($redirect = $this->AuthLogin()) {
            return $redirect;
        }

        return view('admin.dashboard');
    }

    public function dashboard(Request $request): RedirectResponse
    {
        $adminEmail = $request->input('admin_email');
        $adminPassword = md5((string) $request->input('admin_password'));

        $result = DB::table('tbl_admin')
            ->where('admin_email', $adminEmail)
            ->where('admin_password', $adminPassword)
            ->first();

        if ($result) {
            $request->session()->regenerate();
            Session::put('admin_name', $result->admin_name);
            Session::put('admin_id', $result->admin_id);

            return redirect()->route('admin.dashboard');
        }

        Session::put('message', 'Mật khẩu hoặc email không đúng, nhập lại nhé!');

        return redirect()->route('admin.login');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}