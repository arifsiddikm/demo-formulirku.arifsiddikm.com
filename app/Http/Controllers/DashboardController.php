<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $forms = Form::where('user_id', $user->id)
            ->withCount('responses')
            ->latest()
            ->get();

        $totalForms = $forms->count();
        $totalResponses = $forms->sum('responses_count');
        $activeForms = $forms->where('is_active', true)->count();

        return view('dashboard.index', compact('forms', 'totalForms', 'totalResponses', 'activeForms'));
    }
}
