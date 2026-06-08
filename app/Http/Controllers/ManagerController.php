<?php

namespace App\Http\Controllers;

use App\Models\{TestRecord, AuditLog};
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard', [
            'pendingDecisions' => TestRecord::where('status','passed_internal')->count(),
            'sentToCpri'       => TestRecord::where('status','sent_to_cpri')->count(),
            'cpriApproved'     => TestRecord::where('status','cpri_approved')->count(),
            'pendingRecords'   => TestRecord::where('status','passed_internal')->with(['product','engineer','testingType'])->latest()->take(8)->get(),
        ]);
    }

    public function decisions()
    {
        $records = TestRecord::where('status','passed_internal')->with(['product','engineer','testingType'])->latest()->paginate(15);
        return view('manager.decisions.index', compact('records'));
    }

    public function showDecision(TestRecord $record)
    {
        $record->load(['product','engineer','testingType','auditLogs.user']);
        return view('manager.decisions.show', compact('record'));
    }

    public function sendToCpri(TestRecord $record)
    {
        $record->update(['status' => 'sent_to_cpri']);
        AuditLog::create(['user_id'=>auth()->id(),'test_record_id'=>$record->id,'action'=>'sent_to_cpri','details'=>"Sent {$record->test_id} to CPRI",'ip_address'=>request()->ip(),'created_at'=>now()]);
        return redirect()->route('manager.decisions')->with('success', "{$record->test_id} sent to CPRI.");
    }

    public function reject(Request $request, TestRecord $record)
    {
        $request->validate(['rejection_reason' => 'required|string|max:255']);
        $record->update(['status'=>'re_manufacturing','rejection_reason'=>$request->rejection_reason]);
        AuditLog::create(['user_id'=>auth()->id(),'test_record_id'=>$record->id,'action'=>'rejected','details'=>"Rejected {$record->test_id}: {$request->rejection_reason}",'ip_address'=>request()->ip(),'created_at'=>now()]);
        return redirect()->route('manager.decisions')->with('success', "Sent back for re-manufacturing.");
    }

    public function reports()
    {
        $total  = TestRecord::count();
        $passed = TestRecord::where('result','pass')->count();
        return view('manager.reports', [
            'totalRecords' => $total,
            'passRate'     => $total ? round($passed/$total*100) : 0,
            'cpriApproved' => TestRecord::where('status','cpri_approved')->count(),
            'totalFailed'  => TestRecord::where('result','fail')->count(),
            'records'      => TestRecord::with(['product','engineer'])->latest()->paginate(20),
        ]);
    }
}
