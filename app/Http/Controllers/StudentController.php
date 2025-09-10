<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class StudentController extends Controller
{
    private $belts = [
        'Ceinture blanche        ⚪',
        'Ceinture jaune          🟡',
        'Ceinture orange         🟠',
        'Ceinture verte          🟢',
        'Ceinture bleue          🔵',
        'Ceinture bleue à une bande 🔵➖',
        'Ceinture rouge          🔴',
        'Ceinture rouge à une bande 🔴➖',
        'Ceinture rouge à deux bandes 🔴➖➖',
        'Ceinture noire          ⚫',
    ];

    public function index(Request $request)
{
    $page = $request->get('page', 1); // default page 1

    $students = Student::where('admin_id', Auth::id());

    // If searching, ignore year ranges completely
    if ($request->filled('search')) {
        $students->where(function($query) use ($request) {
            $query->where('first_name', 'like', $request->search . '%')
                  ->orWhere('last_name', 'like', $request->search . '%');
        });
    } else {
        // Only apply ranges if there is no search
        $ranges = [
            1 => ['start' => '2014-01-01', 'end' => '2017-12-31'],
            2 => ['start' => '2011-01-01', 'end' => '2013-12-31'],
            3 => ['start' => '2008-01-01', 'end' => '2010-12-31'],
            4 => ['start' => null, 'end' => '2007-12-31'], // before 2008
        ];

        if (isset($ranges[$page])) {
            $range = $ranges[$page];
            if ($range['start'] && $range['end']) {
                $students->whereBetween('birth_date', [$range['start'], $range['end']]);
            } elseif ($range['end']) {
                $students->where('birth_date', '<=', $range['end']);
            }
        }
    }

    $students = $students->orderBy('birth_date', 'desc')->get();

    return view('students.index', compact('students', 'page'));
}


    public function create()
    {
        return view('students.create', ['belts' => $this->belts]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'birth_date'=>'required|date',
            'guardian_name'=>'nullable|string|max:255',
            'phone'=>'nullable|numeric',
            'belt'=>'required|in:' . implode(',', $this->belts),
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['first_name','last_name','birth_date','guardian_name','phone','belt']);

        if ($request->hasFile('image')) {
            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $fileName);
            $data['image'] = $fileName;
        }

        $data['admin_id'] = Auth::id();

        Student::create($data);

        return redirect()->route('students.index')->with('success','Student ajouté avec succès.');
    }

    public function edit($id)
    {
        $student = Student::where('admin_id', Auth::id())->findOrFail($id);
        $belts = $this->belts;
        return view('students.edit', compact('student','belts'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::where('admin_id', Auth::id())->findOrFail($id);

        $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'birth_date'=>'required|date',
            'guardian_name'=>'nullable|string|max:255',
            'phone'=>'nullable|string|max:20',
            'belt'=>'required|in:' . implode(',', $this->belts),
            'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only(['first_name','last_name','birth_date','guardian_name','phone','belt']);

        if ($request->hasFile('image')) {
            if ($student->image && file_exists(public_path('images/'.$student->image))) {
                unlink(public_path('images/'.$student->image));
            }
            $fileName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $fileName);
            $data['image'] = $fileName;
        }

        $student->update($data);

        return redirect()->route('students.index')->with('success','Student modifié avec succès.');
    }

    public function destroy($id)
    {
        $student = Student::where('admin_id', Auth::id())->findOrFail($id);

        if ($student->image && file_exists(public_path('images/'.$student->image))) {
            unlink(public_path('images/'.$student->image));
        }

        $student->delete();

        return redirect()->route('students.index')->with('success','Student supprimé avec succès.');
    }
}
