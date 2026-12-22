<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Therapist, Treatment, User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private function lookups(): array
    {
        return [
            'customers'  => User::where('role', 'user')->orderBy('name')->get(),
            'treatments' => Treatment::orderBy('treatment_name')->get(),
            'therapists' => Therapist::orderBy('therapist_name')->get(),
        ];
    }

    public function index(Request $request)
    {
        $bookings = Booking::with(['user', 'treatment', 'therapist'])
            ->when($request->treatment_id, fn ($q, $v) => $q->where('treatment_id', $v))
            ->when($request->therapist_id, fn ($q, $v) => $q->where('therapist_id', $v))
            ->when($request->status, fn ($q, $v) => $q->where('status', $v))
            ->latest('booking_date')->paginate(10)->withQueryString();
        return view('admin.bookings.index', ['bookings' => $bookings] + $this->lookups());
    }

    public function create() { return view('admin.bookings.form', ['booking' => new Booking] + $this->lookups()); }

    private function validated(Request $request, ?Booking $booking = null): array
    {
        $data = $request->validate([
            'user_id'      => 'required|exists:users,id',
            'treatment_id' => 'required|exists:treatments,id',
            'therapist_id' => 'required|exists:therapists,id',
            'booking_date' => ['required', 'date', $booking ? 'date' : 'after_or_equal:today'],
            'booking_time' => 'required|date_format:H:i',
            'price'        => 'required|numeric|min:1|max:999999',
            'status'       => ['required', Rule::in(Booking::STATUSES)],
        ]);
        $data['duration'] = Treatment::findOrFail($data['treatment_id'])->duration;

        if ($data['status'] !== 'Cancelled'
            && Booking::therapistBusy($data['therapist_id'], $data['booking_date'], $data['booking_time'], $booking?->id)) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(back()->withInput()->withErrors(['booking_time' => 'This therapist is already booked at that date and time.']));
        }
        return $data;
    }

    public function store(Request $request)
    {
        Booking::create($this->validated($request));
        return redirect()->route('admin.bookings.index')->with('success', 'Booking created.');
    }

    public function edit(Booking $booking) { return view('admin.bookings.form', compact('booking') + $this->lookups()); }

    public function update(Request $request, Booking $booking)
    {
        $booking->update($this->validated($request, $booking));
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated.');
    }

    public function status(Request $request, Booking $booking)
    {
        $request->validate(['status' => ['required', Rule::in(Booking::STATUSES)]]);
        $booking->update(['status' => $request->status]);
        return back()->with('success', "Booking #{$booking->id} marked {$request->status}.");
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking deleted.');
    }
}
