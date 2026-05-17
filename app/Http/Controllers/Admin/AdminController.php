<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\User;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalForms = Form::count();
        $totalResponses = FormResponse::count();
        $recentUsers = User::where('role', 'user')->latest()->take(5)->get();
        $recentForms = Form::with('user')->latest()->take(5)->get();

        // Chart: forms per month — DB-agnostic (MySQL + SQLite)
        $db = config('database.default');
        if ($db === 'sqlite') {
            $formsChart = Form::selectRaw("CAST(strftime('%m', created_at) AS INTEGER) as month, COUNT(*) as count")
                ->whereRaw("strftime('%Y', created_at) = ?", [now()->year])
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        } else {
            $formsChart = Form::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->orderBy('month')
                ->get();
        }

        return view('admin.dashboard', compact(
            'totalUsers', 'totalForms', 'totalResponses',
            'recentUsers', 'recentForms', 'formsChart'
        ));
    }

    public function users(Request $request)
    {
        $query = User::where('role', 'user')->withCount('forms');
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }
        $users = $query->latest()->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function forms(Request $request)
    {
        $query = Form::with('user')->withCount('responses');
        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        $forms = $query->latest()->paginate(15);
        return view('admin.forms', compact('forms'));
    }

    public function deleteUser(User $user)
    {
        if ($user->isAdmin()) {
            return back()->with('error', 'Tidak bisa menghapus admin!');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }

    public function deleteForm(Form $form)
    {
        $form->delete();
        return back()->with('success', 'Form berhasil dihapus!');
    }

    public function profile()
    {
        return view('admin.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $data = $request->only('name', 'email');
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
