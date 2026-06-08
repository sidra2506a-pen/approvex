<?php

namespace App\Http\Controllers;

use App\Models\{Product, TestingType, TestRecord, AuditLog};
use Illuminate\Http\Request;

class EngineerController extends Controller
{
    public function dashboard()
    {
        $eng = auth()->id();
        return view('engineer.dashboard', [
            'myTotal'        => TestRecord::where('engineer_id',$eng)->count(),
            'myPassed'       => TestRecord::where('engineer_id',$eng)->where('result','pass')->count(),
            'myFailed'       => TestRecord::where('engineer_id',$eng)->where('result','fail')->count(),
            'records'        => TestRecord::where('engineer_id',$eng)->with(['product','testingType'])->latest()->take(8)->get(),
            'pipelineCounts' => [
                'manufactured'    => TestRecord::where('engineer_id',$eng)->where('status','manufactured')->count(),
                'in_testing'      => TestRecord::where('engineer_id',$eng)->where('status','in_testing')->count(),
                'passed_internal' => TestRecord::where('engineer_id',$eng)->where('status','passed_internal')->count(),
                'sent_to_cpri'    => TestRecord::where('engineer_id',$eng)->where('status','sent_to_cpri')->count(),
                'cpri_approved'   => TestRecord::where('engineer_id',$eng)->where('status','cpri_approved')->count(),
            ],
        ]);
    }

    public function records(Request $request)
    {
        $q = TestRecord::where('engineer_id', auth()->id())->with(['product','testingType'])->latest();
        if ($request->search) {
            $q->where(function($sub) use ($request) {
                $sub->where('test_id','like',"%{$request->search}%")
                    ->orWhereHas('product', fn($p) => $p->where('name','like',"%{$request->search}%"));
            });
        }
        if ($request->status) $q->where('status', $request->status);
        return view('engineer.records.index', ['records' => $q->paginate(15)]);
    }

    public function createRecord()
    {
        return view('engineer.records.form', [
            'products'     => Product::orderBy('name')->get(),
            'testingTypes' => TestingType::orderBy('name')->get(),
        ]);
    }

   public function storeRecord(Request $request)
{
    $request->validate([
        'product_id'      => 'required|exists:products,id',
        'testing_type_id' => 'required|exists:testing_types,id',
        'result'          => 'required|in:pending,pass,fail',
        'status'          => 'required|in:manufactured,in_testing,passed_internal,failed,re_manufacturing',
        'test_date'       => 'required|date',
    ]);
    $record = TestRecord::create(array_merge(
        $request->only('product_id','testing_type_id','result','status','notes','test_date','tester_name','testing_criteria','expected_output'),
        ['engineer_id' => auth()->id()]
    ));
    AuditLog::create(['user_id'=>auth()->id(),'test_record_id'=>$record->id,'action'=>'record_created','details'=>"Record {$record->test_id} created",'ip_address'=>request()->ip(),'created_at'=>now()]);
    return redirect()->route('engineer.records')->with('success', 'Test record submitted.');
}

    public function editRecord(TestRecord $record)
    {
        abort_if($record->engineer_id !== auth()->id(), 403);
        return view('engineer.records.form', [
            'record'       => $record,
            'products'     => Product::orderBy('name')->get(),
            'testingTypes' => TestingType::orderBy('name')->get(),
        ]);
    }

    public function updateRecord(Request $request, TestRecord $record)
{
    abort_if($record->engineer_id !== auth()->id(), 403);
    $request->validate([
        'product_id'      => 'required|exists:products,id',
        'testing_type_id' => 'required|exists:testing_types,id',
        'result'          => 'required|in:pending,pass,fail',
        'status'          => 'required|in:manufactured,in_testing,passed_internal,failed,re_manufacturing',
        'test_date'       => 'required|date',
    ]);
    $record->update($request->only('product_id','testing_type_id','result','status','notes','test_date','tester_name','testing_criteria','expected_output'));
    return redirect()->route('engineer.records')->with('success', 'Record updated.');
}

    public function pipeline()
    {
        $eng = auth()->id();
        $stages = ['manufactured','in_testing','passed_internal','sent_to_cpri','cpri_approved'];
        $records = [];
        $stageCounts = [];
        foreach ($stages as $s) {
            $items = TestRecord::where('engineer_id',$eng)->where('status',$s)->with(['product','testingType'])->get();
            $records[$s] = $items;
            $stageCounts[$s] = $items->count();
        }
        return view('engineer.pipeline', compact('records','stageCounts'));
    }
}
