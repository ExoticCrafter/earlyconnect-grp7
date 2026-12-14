<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\RegisterRequest;
use App\Support\Account\AccountDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function showRegister(): View
    {
        return view('account.register');
    }

    // Prototype: nothing is saved. The real build creates a ParentUser here.
    public function register(RegisterRequest $request): RedirectResponse
    {
        return redirect()->route('account.login')
            ->with('status', 'Account created (prototype only, nothing was saved). You can now log in.');
    }

    public function showLogin(): View
    {
        return view('account.login');
    }

    // Prototype: fake login. The two buttons only store the role in the session.
    public function login(Request $request): RedirectResponse
    {
        $role = $request->route('role');
        $request->session()->put('role', $role);

        if ($role === 'parent') {
            $request->session()->put('demo.parent', AccountDemo::parent());

            return redirect()->route('account.children.index')
                ->with('status', 'Welcome, '.AccountDemo::parent()['fullName'].'.');
        }

        // Admin pages belong to the Reporting module.
        return redirect('/')->with('status', 'Logged in as NGO Administrator (prototype).');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('account.login')->with('status', 'You have been logged out.');
    }
}
