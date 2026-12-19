<?php
namespace App\Http\Controllers;
use App\Models\{Product,Category,Seller};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class ProductController extends Controller
{
    public function index() { return view('products.index',['items'=>Product::with(['category','seller.user'])->latest()->paginate(10)]); }
    private function fields(): array
    {
        return ['categories'=>Category::orderBy('name')->get(),'sellers'=>Seller::with('user')->orderBy('shop_name')->get()];
    }
    private function rules(): array
    {
        return [
            'name'=>['required','string','max:255'],
            'description'=>['nullable','string','max:5000'],
            'category_id'=>['required','exists:categories,id'],
            'seller_id'=>['required','exists:sellers,id'],
            'price'=>['required','numeric','min:0','max:99999999'],
            'stock'=>['required','integer','min:0'],
            'image'=>['nullable','image','max:2048'],
            'remove_image'=>['nullable','boolean'],
        ];
    }
    public function create() { return view('products.form',array_merge(['item'=>new Product()],$this->fields())); }
    public function store(Request $request)
    {
        $data=$request->validate($this->rules());
        unset($data['remove_image']);
        if ($request->hasFile('image')) $data['image']=$request->file('image')->store('products','public');
        Product::create($data);
        return to_route('products.index')->with('success','Product added.');
    }
    public function edit(Product $product) { return view('products.form',array_merge(['item'=>$product],$this->fields())); }
    public function update(Request $request,Product $product)
    {
        $data=$request->validate($this->rules());
        unset($data['remove_image']);
        $oldImage=$product->image;
        if ($request->boolean('remove_image')) $data['image']=null;
        if ($request->hasFile('image')) $data['image']=$request->file('image')->store('products','public');
        $product->update($data);
        if ($oldImage && $oldImage !== $product->image) Storage::disk('public')->delete($oldImage);
        return to_route('products.index')->with('success','Product updated.');
    }
    public function destroy(Product $product)
    {
        if ($product->orders()->exists()) return back()->with('error','This product is already used in an order.');
        $path=$product->image;
        $product->delete();
        if ($path) Storage::disk('public')->delete($path);
        return to_route('products.index')->with('success','Product deleted.');
    }
}
