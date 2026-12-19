<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class UserController extends Controller
{
    public function index() { return view('users.index',['items'=>User::latest()->paginate(10)]); }
    public function create() { return view('users.form',['item'=>new User()]); }
    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','email','max:255','unique:users,email'],
            'password'=>['required','string','min:8','confirmed'],
        ]);
        User::create($data);
        return to_route('users.index')->with('success','User added.');
    }
    public function edit(User $user) { return view('users.form',['item'=>$user]); }
    public function update(Request $request, User $user)
    {
        $data=$request->validate([
            'name'=>['required','string','max:255'],
            'email'=>['required','email','max:255',Rule::unique('users','email')->ignore($user->id)],
            'password'=>['nullable','string','min:8','confirmed'],
        ]);
        if (empty($data['password'])) unset($data['password']);
        $user->update($data);
        return to_route('users.index')->with('success','User updated.');
    }
    public function destroy(User $user)
    {
        if ($user->seller()->exists() || $user->orders()->exists())
            return back()->with('error','This user has related sellers or orders.');
        $user->delete();
        return to_route('users.index')->with('success','User deleted.');
    }
}
