<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Therapist, Treatment, User};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'bookings'   => Booking::count(),
            'customers'  => User::where('role', 'user')->count(),
            'treatments' => Treatment::count(),
            'therapists' => Therapist::count(),
        ];
        $statusCounts = Booking::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $revenue = Booking::where('status', 'Completed')->sum('price');
        $recent = Booking::with(['user', 'treatment', 'therapist'])->latest()->take(6)->get();
        return view('admin.dashboard', compact('stats', 'statusCounts', 'revenue', 'recent'));
    }
}
