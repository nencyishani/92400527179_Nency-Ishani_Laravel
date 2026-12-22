<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role', 'user')->withCount('bookings')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();
        return view('admin.customers.index', compact('customers'));
    }

    public function destroy(User $user)
    {
        abort_if($user->role === 'admin', 403);
        $user->delete();
        return back()->with('success', 'Customer deleted.');
    }
}
