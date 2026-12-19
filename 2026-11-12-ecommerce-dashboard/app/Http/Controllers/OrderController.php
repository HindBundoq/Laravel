<?php
namespace App\Http\Controllers;
use App\Models\{Order,User,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class OrderController extends Controller
{
    public function index()
    {
        return view('orders.index',['items'=>Order::with(['user','products'])->latest()->paginate(10)]);
    }
    private function fields(): array
    {
        return ['users'=>User::orderBy('name')->get(),'products'=>Product::orderBy('name')->get()];
    }
    public function create() { return view('orders.form',array_merge(['item'=>new Order()],$this->fields())); }
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'user_id'=>['required','exists:users,id'],
            'status'=>['required',Rule::in(['pending','processing','completed','cancelled'])],
            'items'=>['required','array','min:1'],
            'items.*.product_id'=>['required','integer','distinct','exists:products,id'],
            'items.*.quantity'=>['required','integer','min:1'],
        ]);
    }
    private function pivot(array $items): array
    {
        $prices=Product::whereIn('id',array_column($items,'product_id'))->pluck('price','id');
        $pivot=[];
        foreach ($items as $item) {
            $id=(int)$item['product_id'];
            $pivot[$id]=['quantity'=>(int)$item['quantity'],'unit_price'=>$prices[$id]];
        }
        return $pivot;
    }
    public function store(Request $request)
    {
        $data=$this->validateOrder($request);
        DB::transaction(function () use ($data) {
            $order=Order::create(['user_id'=>$data['user_id'],'status'=>$data['status']]);
            $order->products()->sync($this->pivot($data['items']));
        });
        return to_route('orders.index')->with('success','Order added.');
    }
    public function edit(Order $order)
    {
        $order->load('products');
        return view('orders.form',array_merge(['item'=>$order],$this->fields()));
    }
    public function update(Request $request,Order $order)
    {
        $data=$this->validateOrder($request);
        DB::transaction(function () use ($order,$data) {
            $order->update(['user_id'=>$data['user_id'],'status'=>$data['status']]);
            $order->products()->sync($this->pivot($data['items']));
        });
        return to_route('orders.index')->with('success','Order updated.');
    }
    public function destroy(Order $order)
    {
        $order->delete();
        return to_route('orders.index')->with('success','Order deleted.');
    }
}
