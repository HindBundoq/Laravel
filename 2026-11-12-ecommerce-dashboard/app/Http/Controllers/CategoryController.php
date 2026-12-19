<?php
namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class CategoryController extends Controller
{
    public function index() { return view('categories.index',['items'=>Category::withCount('products')->latest()->paginate(10)]); }
    public function create() { return view('categories.form',['item'=>new Category()]); }
    public function store(Request $request)
    {
        $data=$request->validate([
            'name'=>['required','string','max:255','unique:categories,name'],
            'image'=>['nullable','image','max:2048'],
        ]);
        if ($request->hasFile('image')) $data['image']=$request->file('image')->store('categories','public');
        Category::create($data);
        return to_route('categories.index')->with('success','Category added.');
    }
    public function edit(Category $category) { return view('categories.form',['item'=>$category]); }
    public function update(Request $request, Category $category)
    {
        $data=$request->validate([
            'name'=>['required','string','max:255',Rule::unique('categories','name')->ignore($category->id)],
            'image'=>['nullable','image','max:2048'],
            'remove_image'=>['nullable','boolean'],
        ]);
        unset($data['remove_image']);
        $oldImage=$category->image;
        if ($request->boolean('remove_image')) $data['image']=null;
        if ($request->hasFile('image')) $data['image']=$request->file('image')->store('categories','public');
        $category->update($data);
        if ($oldImage && $oldImage !== $category->image) Storage::disk('public')->delete($oldImage);
        return to_route('categories.index')->with('success','Category updated.');
    }
    public function destroy(Category $category)
    {
        if ($category->products()->exists()) return back()->with('error','This category still contains products.');
        $path=$category->image;
        $category->delete();
        if ($path) Storage::disk('public')->delete($path);
        return to_route('categories.index')->with('success','Category deleted.');
    }
}
