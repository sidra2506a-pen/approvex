<?php

namespace App\Http\Controllers;

use App\Models\{User, Product, TestingType, TestRecord, AuditLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalUsers'        => User::count(),
            'newUsersThisMonth' => User::whereMonth('created_at', now()->month)->count(),
            'totalRecords'      => TestRecord::count(),
            'cpriApproved'      => TestRecord::where('status','cpri_approved')->count(),
            'failedTests'       => TestRecord::where('status','failed')->count(),
            'recentRecords'     => TestRecord::with(['product','engineer'])->latest()->take(6)->get(),
            'recentUsers'       => User::latest()->take(6)->get(),
            'pipelineCounts'    => [
                'manufactured'     => TestRecord::where('status','manufactured')->count(),
                'in_testing'       => TestRecord::where('status','in_testing')->count(),
                'passed_internal'  => TestRecord::where('status','passed_internal')->count(),
                'failed'           => TestRecord::where('status','failed')->count(),
                're_manufacturing' => TestRecord::where('status','re_manufacturing')->count(),
                'sent_to_cpri'     => TestRecord::where('status','sent_to_cpri')->count(),
                'cpri_approved'    => TestRecord::where('status','cpri_approved')->count(),
            ],
        ]);
    }

    public function users(Request $request)
    {
        $q = User::query();
        if ($request->search) $q->where('name','like',"%{$request->search}%")->orWhere('email','like',"%{$request->search}%");
        if ($request->role)   $q->where('role', $request->role);
        return view('admin.users.index', [
            'users'        => $q->latest()->paginate(15),
            'totalUsers'   => User::count(),
            'newThisMonth' => User::whereMonth('created_at', now()->month)->count(),
            'engineers'    => User::where('role','engineer')->count(),
            'managers'     => User::where('role','manager')->count(),
            'inactive'     => User::where('status','inactive')->count(),
        ]);
    }

    public function createUser()  { return view('admin.users.form'); }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,engineer,manager',
            'status'   => 'required|in:active,inactive,idle',
        ]);
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);
        $this->log('user_created', "Created user: {$request->name}");
        return redirect()->route('admin.users')->with('success', 'User created.');
    }

    public function editUser(User $user)  { return view('admin.users.form', compact('user')); }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'   => 'required|string|max:100',
            'email'  => 'required|email|unique:users,email,'.$user->id,
            'role'   => 'required|in:admin,engineer,manager',
            'status' => 'required|in:active,inactive,idle',
        ]);
        $user->update(array_merge(
            $request->only('name','email','role','status'),
            $request->password ? ['password' => Hash::make($request->password)] : []
        ));
        return redirect()->route('admin.users')->with('success', 'User updated.');
    }

    public function destroyUser(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User deleted.');
    }

    public function products()
    {
        return view('admin.products.index', [
            'products' => Product::withCount('testRecords')->latest()->paginate(15),
        ]);
    }

    public function storeProduct(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);
        Product::create($request->only('name','category','model_number','description'));
        return redirect()->route('admin.products')->with('success', 'Product added.');
    }

    public function updateProduct(Request $request, Product $product)
    {
        $request->validate(['name' => 'required|string|max:100']);
        $product->update($request->only('name','category','model_number','description'));
        return redirect()->route('admin.products')->with('success', 'Product updated.');
    }

    public function destroyProduct(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products')->with('success', 'Product deleted.');
    }

    public function testingTypes()
    {
        return view('admin.testing-types.index', ['types' => TestingType::latest()->get()]);
    }

    public function storeTestingType(Request $request)
    {
        $request->validate(['name' => 'required|string|max:100']);
        TestingType::create([
            'name'          => $request->name,
            'description'   => $request->description,
            'cpri_required' => $request->has('cpri_required'),
        ]);
        return redirect()->route('admin.testing-types')->with('success', 'Testing type added.');
    }

    public function destroyTestingType(TestingType $testingType)
    {
        $testingType->delete();
        return redirect()->route('admin.testing-types')->with('success', 'Deleted.');
    }

    public function reports(Request $request)
    {
        $q = TestRecord::with(['product','engineer','testingType'])->latest();
        if ($request->status)      $q->where('status', $request->status);
        if ($request->engineer_id) $q->where('engineer_id', $request->engineer_id);
        if ($request->from)        $q->whereDate('created_at', '>=', $request->from);
        if ($request->to)          $q->whereDate('created_at', '<=', $request->to);
        return view('admin.reports', [
            'records'   => $q->paginate(20),
            'engineers' => User::where('role','engineer')->get(),
        ]);
    }

    public function audit()
    {
        return view('admin.audit', ['logs' => AuditLog::with('user')->latest('created_at')->paginate(20)]);
    }

    private function log(string $action, string $details): void
    {
        AuditLog::create([
            'user_id'    => auth()->id(),
            'action'     => $action,
            'details'    => $details,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
