<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Staff, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffController extends Controller {
    public function index() { return view('admin.staff.index', ['staff' => Staff::with('user')->latest()->get()]); }
    public function create() { return view('admin.staff.form', ['member' => new Staff()]); }

    public function store(Request $request) {
        $data = $request->validate($this->rules() + [
            'login_email' => 'nullable|email|unique:users,email|required_with:login_password',
            'login_password' => 'nullable|string|min:8|required_with:login_email',
        ]);
        DB::transaction(function () use ($data, $request) {
            $userId = null;
            if (!empty($data['login_email'])) {
                $userId = User::create(['name' => $data['name'], 'email' => $data['login_email'], 'password' => $data['login_password'], 'phone' => $data['phone'] ?? null, 'role' => 'staff'])->id;
            }
            Staff::create(collect($data)->only(['name', 'position', 'phone', 'salary', 'joined_at'])->all() + ['user_id' => $userId, 'is_active' => $request->boolean('is_active')]);
        });
        return redirect()->route('admin.staff.index')->with('success', 'Staff member added.');
    }

    public function edit(Staff $staff) { return view('admin.staff.form', ['member' => $staff]); }

    public function update(Request $request, Staff $staff) {
        $data = $request->validate($this->rules());
        $staff->update($data + ['is_active' => $request->boolean('is_active')]);
        if ($staff->user) $staff->user->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null]);
        return redirect()->route('admin.staff.index')->with('success', 'Staff member updated.');
    }

    public function destroy(Staff $staff) {
        DB::transaction(function () use ($staff) {
            $user = $staff->user;
            $staff->delete();
            if ($user && $user->role === 'staff') $user->delete();
        });
        return back()->with('success', 'Staff member deleted.');
    }

    private function rules(): array {
        return [
            'name' => 'required|string|max:100', 'position' => 'required|string|max:100',
            'phone' => ['nullable', 'regex:/^[0-9+\-\s]{7,20}$/'], 'salary' => 'nullable|numeric|min:0',
            'joined_at' => 'nullable|date',
        ];
    }
}
