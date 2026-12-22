<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Treatment;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    private function rules(): array
    {
        return [
            'treatment_name' => 'required|string|max:100',
            'description'    => 'nullable|string|max:1000',
            'duration'       => 'required|integer|min:5|max:480',
            'price'          => 'required|numeric|min:1|max:999999',
        ];
    }

    public function index() { return view('admin.treatments.index', ['treatments' => Treatment::latest()->paginate(10)]); }
    public function create() { return view('admin.treatments.form', ['treatment' => new Treatment]); }

    public function store(Request $request)
    {
        Treatment::create($request->validate($this->rules()));
        return redirect()->route('admin.treatments.index')->with('success', 'Treatment added.');
    }

    public function edit(Treatment $treatment) { return view('admin.treatments.form', compact('treatment')); }

    public function update(Request $request, Treatment $treatment)
    {
        $treatment->update($request->validate($this->rules()));
        return redirect()->route('admin.treatments.index')->with('success', 'Treatment updated.');
    }

    public function destroy(Treatment $treatment)
    {
        $treatment->delete();
        return back()->with('success', 'Treatment deleted.');
    }
}
