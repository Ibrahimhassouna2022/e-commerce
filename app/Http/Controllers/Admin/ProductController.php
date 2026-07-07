<?php

namespace App\Http\Controllers\Admin;

use App\Action\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use App\Action;
use function PHPUnit\Framework\isEmpty;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderByDesc('id')->paginate(10);//paginate(10) or simplePaginate(15)

        return view('admin.products.index')->with('products', $products);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::select('id', 'name')->get();
        $users = User::select('id', 'name')->get();
        return view('admin.products.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, FileUpload $fileUpload)
    {
        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'image' => 'required',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required',
            'price' => 'required',
            'sale_price' => 'required',
            'user_id' => 'required|exists:users,id'
        ]);

       
         $image = $request->file('image');
         $imageName = $image? $fileUpload->handleFileUpload(key:'image',path:'uploads/products'):null;

        // dd($request);
        Product::create([
            'name' => json_encode(['en' => $request->name_en, 'ar' => $request->name_ar], JSON_UNESCAPED_UNICODE),
            'content' => json_encode(['en' => $request->content_en, 'ar' => $request->content_ar], JSON_UNESCAPED_UNICODE),
            'image' => $imageName,
            'category_id' => $request->category_id,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'user_id' => $request->user_id,

        ]);
        return redirect()->route('admin.products.index')->with('msg', 'Product created Successfuly')
            ->with('type', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);
        $products = Product::where('id', '!=', $id)->get();
        $categories = Category::all();
        $users = User::all();
        return view('admin.products.edit', compact('categories', 'users'))->with('product', $product)
            ->with('products', $products);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id, FileUpload $fileUpload)
    {

        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'image' => 'nullable',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'required',
            'price' => 'required',
            'sale_price' => 'required',
            'user_id' => 'required|exists:users,id'
        ]);

       
        $product = Product::findOrfail($id);
 
         $image = $request->file('image');
         $imageName = $image? $fileUpload->handleFileUpload(key:'image', path:'uploads/products'):$product->image;


        $product->update(
            [
                'name' => json_encode([
                    'en' => $request->name_en,
                    'ar' => $request->name_ar
                ], JSON_UNESCAPED_UNICODE),
                'content' => json_encode([
                    'en' => $request->content_en,
                    'ar' => $request->content_ar
                ], JSON_UNESCAPED_UNICODE),
                'image' => $imageName,
                'category_id' => $request->category_id,
                'quantity' => $request->quantity,
                'price' => $request->price,
                'sale_price' => $request->sale_price,
                'user_id' => $request->user_id,
            ]
        );
        return redirect()->route('admin.products.index')->with('msg', 'Updated Successfully');

    }

    public function trash()
    {

        $products = Product::onlyTrashed()->orderByDesc('id')->paginate(10);//paginate(10) or simplePaginate(15)

        return view('admin.products.trash', compact('products'));
    }

    public function delete(string $id)
    {
        $product = Product::withTrashed()->findOrFail($id);
        if ($product->parent_id) {
        Product::where('parent_id', $id)->update(['parent_id' => null]);
        }
        $product->image?Storage::disk('public')->delete('uploads/products/'.$product->image):null;
        
        $product->forceDelete();

        return redirect()->back()->with('msg', 'Product Deleted Permanently');

        //  return redirect()->route('posts.trash')->with('msg', 
        //   'Post deleted  successfully')->with('type','warning');

    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        $posts = Product::orderBYDesc('id')->paginate(10);
        return redirect()->route('admin.products.index')->with('msg', 'Categories Deleted Successfuly')
            ->with('type', 'danger');
    }

    public function restore(string $id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        $product->restore();

        return redirect()->route('admin.products.trash')
            ->with('msg', 'Product Restored Successfully')
            ->with('type', 'success');
    }
}
