<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    private $belts=[
         'Ceinture blanche        ⚪',
    'Ceinture jaune               🟡',
    'Ceinture orange              🟠',
    'Ceinture verte               🟢',
    'Ceinture bleue               🔵',
    'Ceinture bleue à une bande   🔵➖',
    'Ceinture rouge               🔴',
    'Ceinture rouge à une bande   🔴➖',
    'Ceinture rouge à deux bandes 🔴➖➖',
    'Ceinture noire               ⚫',
    ];


     public function index(Request $request)
    {
        $students=Student::query();
        if($request->has('search')){
            $students->where('first_name','like',  $request->search. '%');
        };
        $students=$students->orderBy('created_at','desc')->paginate(5);
        return view('students.index',compact('students'));
    }
  public function create()
    {
        return view('students.create',['belts'=>$this->belts]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'birth_date'=>'required|date',
            'guardian_name'=>'nullable|string|max:255',
            'phone'=>'nullable|numeric',
             'belt' => 'required|in:' . implode(',', $this->belts),
             'image'=>'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
      

       $data = $request->only([
        'first_name',
        'last_name',
        'birth_date',
        'guardian_name',
        'phone',
        'belt'
    ]);
                  // upload image if exists
    if ($request->hasFile('image')) {
        $fileName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $fileName);
        $data['image'] = $fileName;
    }

        Student::create($data);
    
        return redirect()->route('students.index')->with('success','Student ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $student=Student::find($id);
        $belts=$this->belts;
        return view('students.edit',compact('student','belts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $student=Student::findOrFail($id);
        $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'phone'=>'nullable|string|max:20',
         'belt' => 'required|in:' . implode(',', $this->belts), // Add this line
           
        ]);

        $data = $request->only([
        'first_name',
        'last_name',
        'birth_date',
        'guardian_name',
        'phone',
        'belt'
    ]);
      // Si une nouvelle image est uploadée
    if ($request->hasFile('image')) {
        // Supprimer ancienne image si existe
        if ($student->image && file_exists(public_path('images/'.$student->image))) {
            unlink(public_path('images/'.$student->image));
        }

        // Déplacer la nouvelle image
        $fileName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $fileName);
        $data['image'] = $fileName;
    }

    // Mettre à jour l'étudiant
    $student->update($data);

        return redirect()->route('students.index')->with('success','Student modifié avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $student=Student::findOrFail($id);  
        $student->delete();
        return redirect()->route('students.index')->with('success','Student supprimé avec succès.');
    }



}
