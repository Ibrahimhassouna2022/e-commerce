<?php

namespace App\Http\Controllers\Admin;

use App\Action\FileUpload;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use function PHPUnit\Framework\isEmpty;

class CategoryController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $categories = Category::orderByDesc('id')->paginate(10);//paginate(10) or simplePaginate(15)

    return view('admin.categories.index')->with('categories', $categories);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    $categories = Category::select('id', 'name')->get();
    return view('admin.categories.create', compact('categories'));
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request, FileUpload $fileUpload)
  {
    $request->validate([
      'name_ar' => 'required',
      'name_en' => 'required',
      'parent_id' => 'nullable|exists:categories,id'
    ]);
   

    $imageName = $request->hasFile('image')?$fileUpload->handleFileUpload(key: 'image', path: 'uploads/categories'):null;

    Category::create([
      'name' => ['en' => $request->name_en, 'ar' => $request->name_ar],
      'parent_id' => $request->parent_id,
      'image' => $imageName
    ]);
    return redirect()->route('admin.categories.index')->with('msg', 'Categories created Successfuly')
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
    $category = Category::findOrFail($id);
    $parents = Category::where('id', '!=', $id)->get();

    return view('admin.categories.edit')->with('category', $category)
      ->with('parents', $parents);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id, FileUpload $fileUpload)
  {
    //    dd($request->all());
    $request->validate([
      'name_ar' => 'required',
      'name_en' => 'required',
      'parent_id' => 'nullable',//
    ]);

    $category = Category::findOrfail($id);


    $imageName = $request->hasFile('image') ? $fileUpload->handleFileUpload(key: 'image', path: 'uploads/categories') : $category->image;

    $category->update(
      [
        'name' => ['en' => $request->name_en, 'ar' => $request->name_ar],
        'image' => $imageName,
        'parent_id' => $request->parent_id,
      ]
    );
    return redirect()->route('admin.categories.index')->with('msg', 'Updated Successfully');

  }

  public function trash()
  {

    $categories = Category::onlyTrashed()->orderByDesc('id')->paginate(10);//paginate(10) or simplePaginate(15)

    return view('admin.categories.trash', compact('categories'));
  }

  public function delete(string $id)
  {
    $category = Category::withTrashed()->findOrFail($id);
    Category::where('parent_id', $id)->update(['parent_id' => null]);

    $category->image ? Storage::disk('public')->delete('uploads/categories/' . $category->image) : null;

    $category->forceDelete();

    return redirect()->back()->with('msg', 'Category Deleted Permanently');

    //  return redirect()->route('posts.trash')->with('msg', 
    //   'Post deleted  successfully')->with('type','warning');

  }
  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    $category = Category::findOrFail($id);
    $category->delete();
    $categories = Category::orderBYDesc('id')->paginate(10);
    return redirect()->route('admin.categories.index', compact('categories'))->with('msg', 'Categories Deleted Successfuly')
      ->with('type', 'danger');
  }

  public function restore(string $id)
  {
    $category = Category::onlyTrashed()->findOrFail($id);

    $category->restore();

    return redirect()->route('admin.categories.trash')
      ->with('msg', 'Category Restored Successfully')
      ->with('type', 'success');
  }
}
