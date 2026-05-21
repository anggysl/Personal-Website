<?php

namespace App\Http\Controllers;

use App\Models\EducationHistory;
use Illuminate\Http\Request;

class EducationHistoryController extends Controller
{
    // READ
    public function index()
    {
        $educations = EducationHistory::all();

        return view('index', [
            'educations' => $educations
        ]);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'start_year' => 'required|numeric|digits:4',
            'end_year' => 'nullable|numeric|digits:4',
        ]);

        EducationHistory::create($request->all());

        return redirect()->route('education.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }


    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'school_name' => 'required|string|max:255',
            'degree' => 'required|string|max:255',
            'start_year' => 'required|numeric|digits:4',
            'end_year' => 'nullable|numeric|digits:4',
        ]);

        $education = EducationHistory::findOrFail($id);

        $education->update($request->all());

        return redirect()->route('education.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    // DELETE
    public function destroy($id)
    {
        $education = EducationHistory::findOrFail($id);

        $education->delete();

        return redirect()->route('education.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}