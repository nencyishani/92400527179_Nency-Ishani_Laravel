<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Therapist;
use Illuminate\Http\Request;

class TherapistController extends Controller
{
    private function rules(): array
    {
        return [
            'therapist_name' => 'required|string|max:100',
            'contact'        => 'required|digits_between:10,15',
            'specialization' => 'required|string|max:100',
        ];
    }

    public function index() { return view('admin.therapists.index', ['therapists' => Therapist::latest()->paginate(10)]); }
    public function create() { return view('admin.therapists.form', ['therapist' => new Therapist]); }

    public function store(Request $request)
    {
        Therapist::create($request->validate($this->rules()));
        return redirect()->route('admin.therapists.index')->with('success', 'Therapist added.');
    }

    public function edit(Therapist $therapist) { return view('admin.therapists.form', compact('therapist')); }

    public function update(Request $request, Therapist $therapist)
    {
        $therapist->update($request->validate($this->rules()));
        return redirect()->route('admin.therapists.index')->with('success', 'Therapist updated.');
    }

    public function destroy(Therapist $therapist)
    {
        $therapist->delete();
        return back()->with('success', 'Therapist deleted.');
    }
}
