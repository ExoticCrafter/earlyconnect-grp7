<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\RegisterRequest;
use App\Support\DemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AccountController extends Controller
{
    // Parent dashboard (Account module). Admin dashboard belongs to Reporting.
    public function dashboard(Request $request): View
    {
        return view('account.dashboard', [
            'parent' => $request->session()->get('demo.parent', DemoData::parent()),
            'childCount' => count($request->session()->get('demo.children', DemoData::children())),
        ]);
    }

    // Placeholder for pages that belong to another module and are not built yet.
    public function soon(string $page): View
    {
        return view('account.soon', ['page' => ucwords(str_replace('-', ' ', $page))]);
    }

    public function showRegister(): View
    {
        return view('account.register');
    }

    // Prototype: nothing is saved. The real build creates a ParentUser here.
    public function register(RegisterRequest $request): RedirectResponse
    {
        return redirect()->route('account.login')
            ->with('status', 'Account created! Please log in.');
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
            $request->session()->put('demo.parent', DemoData::parent());

            return redirect()->route('account.dashboard')
                ->with('status', 'Welcome, '.DemoData::parent()['fullName'].'.');
        }

        // The admin dashboard belongs to the Reporting module. Until its route exists, go to the home page.
        $target = Route::has('reporting.dashboard') ? route('reporting.dashboard') : url('/');

        return redirect($target)->with('status', 'Logged in as NGO Administrator (prototype).');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('account.login')->with('status', 'You have been logged out.');
    }
}
