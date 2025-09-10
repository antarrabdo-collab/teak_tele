<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
   private $assurance=['✅payé','❌ non payé'];

   public function index(){
    // ✅ تعديل: نعرض غير الأداءات ديال التلاميذ اللي تابعين للآدمن الحالي
    $payments = Payment::with('student')
        ->whereHas('student', function($q){
            $q->where('admin_id', auth()->id());
        })
        ->get();

    return view('payments.index', compact('payments'));
}

   public function create(){
    // ✅ تعديل: نعرض غير التلاميذ ديال الآدمن الحالي
    $students = Student::where('admin_id', auth()->id())->get();
    return view('payments.create', compact('students'), ['assurance' => $this->assurance]);
}

   public function store(Request $request){
    $request->validate([
        'student_id'=>'required|exists:students,id',
        'month'=>'required|string',
        'assurance'=>'required|in:' . implode(',', $this->assurance),
    ]);

    $month = Carbon::now()->format('Y-m');

    // ✅ Vérifier si déjà payé ce mois
    $exists = Payment::where('student_id', $request->student_id)
        ->where('month', $month)
        ->exists();

    if($exists){
        return redirect()->back()->with('error','Ce parent a déjà payé pour ce mois.');
    }

    Payment::create([
        'student_id'   => $request->student_id,
        'amount'       => 50,
        'payment_date' => Carbon::now(),
        'month'        => $request->month,
        'assurance'    => $request->assurance,
        'admin_id'     => auth()->id(), // ✅ ربط الأداء بالآدمن الحالي
    ]);

    return redirect()->route('payments.index')->with('success','Paiement enregistré avec succès.');
}

   public function edit($id){
    // ✅ Vérifier أن الأداء خاص بالآدمن الحالي
    $payment = Payment::where('admin_id', auth()->id())->findOrFail($id);
    $assurance = $this->assurance;
    return view('payments.edit', compact('payment','assurance'));
}

   public function update(Request $request, $id)
{
    $payment = Payment::where('admin_id', auth()->id())->findOrFail($id);

    $request->validate([
        'month'      => 'required|string',
        'assurance'  => 'required|in:' . implode(',', $this->assurance),
    ]);

    $exists = Payment::where('student_id', $payment->student_id)
        ->where('month', $request->month)
        ->where('id', '!=', $payment->id)
        ->exists();

    if ($exists) {
        return redirect()->back()->with('error', 'Ce parent a déjà payé pour ce mois.');
    }

    $payment->update([
        'amount'       => 50,
        'payment_date' => Carbon::now(),
        'month'        => $request->month,
        'assurance'    => $request->assurance,
    ]);

    return redirect()->route('payments.index')->with('success', 'Paiement mis à jour avec succès.');
}

     // Voir les élèves qui n’ont pas payé ce mois


            public function unpaid(){
    $month = Carbon::now()->format('Y-m');

    // ✅ نجيب غير التلاميذ ديال هاد الآدمن اللي مخلصوش هاد الشهر
    $students = Student::where('admin_id', auth()->id())
        ->whereDoesntHave('payments', function($q) use ($month){
            $q->where('month',$month);
        })
        ->get();

    return view('payments.unpaid', compact('students'));
}

            public function destroy($id){
    $payment = Payment::where('admin_id', auth()->id())->findOrFail($id);
    $payment->delete();

    return redirect()->route('payments.index')->with('success','Paiement supprimé .');
}







              }              

    

