<?php
namespace App\Http\Controllers;
use App\Models\{Seller,User};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class SellerController extends Controller
{
    public function index() { return view('sellers.index',['items'=>Seller::with('user')->latest()->paginate(10)]); }
    public function create() { return view('sellers.form',['item'=>new Seller(),'users'=>User::orderBy('name')->get()]); }
    public function store(Request $request)
    {
        $data=$request->validate(['user_id'=>['required','exists:users,id','unique:sellers,user_id'],'shop_name'=>['required','string','max:255']]);
        Seller::create($data);
        return to_route('sellers.index')->with('success','Seller added.');
    }
    public function edit(Seller $seller) { return view('sellers.form',['item'=>$seller,'users'=>User::orderBy('name')->get()]); }
    public function update(Request $request,Seller $seller)
    {
        $data=$request->validate([
            'user_id'=>['required','exists:users,id',Rule::unique('sellers','user_id')->ignore($seller->id)],
            'shop_name'=>['required','string','max:255'],
        ]);
        $seller->update($data);
        return to_route('sellers.index')->with('success','Seller updated.');
    }
    public function destroy(Seller $seller)
    {
        if ($seller->products()->exists()) return back()->with('error','Remove or reassign this seller’s products first.');
        $seller->delete();
        return to_route('sellers.index')->with('success','Seller deleted.');
    }
}
