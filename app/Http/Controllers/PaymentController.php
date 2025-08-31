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
        $payments=Payment::with('student')->get();
        return view('payments.index',compact('payments'));
    }

    public function create(){
        $students=Student::whereDoesntHave('payments')->get();
        return view('payments.create',compact('students'),['assurance'=>$this->assurance]);
    }

    public function store(Request $request){

        $request->validate([
                'student_id'=>'required|exists:students,id',
                'month'=>'required|string',
                'assurance'=>'required|in:'. implode(',', $this->assurance),
               
              
        ]);

        $month=Carbon::now()->format('Y-m');

             // Vérifier si déjà payé ce mois

             $exists=Payment::where('student_id',$request->student_id)
                            ->where('month',$month)
                            ->exists();

              if($exists){
                return redirect()->back()->with('error','Ce parent a déjà payé pour ce mois.');
              }
              
              Payment::create([
                    'student_id'=>$request->student_id,
                    'amount'=>50,
                    'payment_date'=>Carbon::now(),
                    'month'=>$request->month,
                    'assurance'=>$request->assurance,
                  
                    
                    
              ]);

              return redirect()->route('payments.index')->with('success','Paiement enregistré avec succès.');
    }


     // Voir les élèves qui n’ont pas payé ce mois


            public function unpaid(){

                $month=Carbon::now()->format('Y-m');

               $students=Student::whereDoesntHave('payments',function($q) use ($month){
                    $q->where('month',$month);
               })->get() ;

               return view('payments.unpaid',compact('students'));
            }

            public function destroy($id){
                Payment::findOrFail($id)->delete();
                return redirect()->route('payments.index')->with('success','Paiement supprimé .');
            }







              }              

    

