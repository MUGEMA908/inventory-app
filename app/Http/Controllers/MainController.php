<?php
namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\EquipmentRequest;
use App\Models\Staff;
use Illuminate\Http\Request;

class MainController extends Controller
{
    function login(Request $r) {
        $u = Staff::where('username', $r->username)->first();
        if ($u && password_verify($r->password, $u->password)) {
            $r->session()->regenerate();
            session(['id' => $u->id, 'role' => $u->role]);
            return redirect('/home');
        }
        return back()->with('msg', 'Wrong username or password');
    }

    function logout() {
        session()->flush();
        return redirect('/')->with('ok', 'You have been logged out');
    }

    function password(Request $r) {
        $u = Staff::find(session('id'));
        if (!password_verify($r->old, $u->password)) return back()->with('msg', 'Old password is wrong');
        if (strlen($r->new) < 8) return back()->with('msg', 'Password must have at least 8 characters');
        if ($r->new != $r->confirm) return back()->with('msg', 'Passwords do not match');
        $u->password = password_hash($r->new, PASSWORD_DEFAULT);
        $u->save();
        return back()->with('ok', 'Password changed');
    }

    function register(Request $r) {
        $r->validate(['name' => 'required|max:120', 'qty' => 'required|integer|min:1']);
        Equipment::create(['name' => $r->name, 'qty' => $r->qty]);
        return redirect('/equipment')->with('ok', 'Equipment registered');
    }

    function request(Request $r) {
        $r->validate(['name' => 'required|max:120', 'qty' => 'required|integer|min:1']);
        EquipmentRequest::create(['name' => $r->name, 'qty' => $r->qty]);
        return redirect('/requests')->with('ok', 'Request sent');
    }

    function decide($id, $status) {
        if (in_array($status, ['approved', 'rejected']))
            EquipmentRequest::where('id', $id)->where('status', 'pending')
                ->update(['status' => $status]);
        return back();
    }

    function home() {
        if (session('role') == 'logistic')
            return view('home', ['units' => Equipment::sum('qty')]);
        $n = fn($s) => EquipmentRequest::where('status', $s)->count();
        return view('home', ['pending' => $n('pending'), 'approved' => $n('approved'), 'rejected' => $n('rejected')]);
    }

    function list($table) {
        $eq = $table == 'equipment';
        $q = $eq ? Equipment::orderByDesc('id') : EquipmentRequest::orderByRaw("status = 'pending' desc")->orderByDesc('id');
        $rows = $q->paginate(5);
        return view('list', ['rows' => $rows, 'table' => $eq ? 'equipment' : 'requests',
                             'page' => $rows->currentPage(), 'pages' => $rows->lastPage()]);
    }
}
