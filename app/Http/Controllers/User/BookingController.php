<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Therapist, Treatment};
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function lookups(): array
    {
        return ['treatments' => Treatment::orderBy('treatment_name')->get(),
                'therapists' => Therapist::orderBy('therapist_name')->get()];
    }

    private function own(Booking $booking): void
    {
        abort_unless($booking->user_id === auth()->id(), 403);
    }

    public function index()
    {
        $bookings = auth()->user()->bookings()->with(['treatment', 'therapist'])->latest('booking_date')->paginate(10);
        return view('user.bookings.index', compact('bookings'));
    }

    public function create(Request $request)
    {
        $booking = new Booking(['treatment_id' => $request->treatment_id]);
        return view('user.bookings.form', ['booking' => $booking] + $this->lookups());
    }

    private function validated(Request $request, ?Booking $booking = null): array
    {
        $data = $request->validate([
            'treatment_id' => 'required|exists:treatments,id',
            'therapist_id' => 'required|exists:therapists,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|date_format:H:i',
        ]);
        $treatment = Treatment::findOrFail($data['treatment_id']);
        $data['duration'] = $treatment->duration;
        $data['price'] = $treatment->price;

        if (Booking::therapistBusy($data['therapist_id'], $data['booking_date'], $data['booking_time'], $booking?->id)) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(back()->withInput()->withErrors(['booking_time' => 'This therapist is already booked then. Please choose another slot.']));
        }
        return $data;
    }

    public function store(Request $request)
    {
        auth()->user()->bookings()->create($this->validated($request) + ['status' => 'Pending']);
        return redirect()->route('user.bookings.index')->with('success', 'Booking placed! Awaiting confirmation.');
    }

    public function edit(Booking $booking)
    {
        $this->own($booking);
        if (!$booking->isEditable()) {
            return redirect()->route('user.bookings.index')->with('error', 'This booking can no longer be edited.');
        }
        return view('user.bookings.form', compact('booking') + $this->lookups());
    }

    public function update(Request $request, Booking $booking)
    {
        $this->own($booking);
        abort_unless($booking->isEditable(), 403);
        $booking->update($this->validated($request, $booking) + ['status' => 'Pending']);
        return redirect()->route('user.bookings.index')->with('success', 'Booking updated.');
    }

    /** "Cancel" - keeps the record, sets status to Cancelled. */
    public function destroy(Booking $booking)
    {
        $this->own($booking);
        abort_unless($booking->isEditable(), 403);
        $booking->update(['status' => 'Cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }
}
