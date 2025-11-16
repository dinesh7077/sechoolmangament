<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categoryData=Category::all();
        return view('admin.Category.category_index',compact('categoryData'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd('hii');
        $request->validate([
            'category_name'=>'required|unique:categories',
            'status'=>'required'
        ]);

        $category=$request->all();
        Category::create($category);
        return redirect()->route('category.index')->with('success', 'Category Created successfully.');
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
    public function edit($id)
    {
        $category=Category::find($id);
        return view('admin.Category.category_edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        // dd($category);
        $request->validate([
            'category_name'=>'required',
            'status'=>'required'
        ]);

        $category->update($request->all());
        return redirect()->route('category.index')->with('success', 'Category Updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id);

        if (!$category) {
            return redirect()->route('category.index')->with('error', 'Category not found.');
        }
    
        $courses = $category->courses;
    
        if ($courses === null) {
            return redirect()->route('category.index')->with('error', 'Error fetching subcategories.');
        }
    
        if ($courses->isNotEmpty()) {
            return redirect()->route('category.index')->with('error', 'Cannot delete category as it has associated more corsess.');
        }
    
        $category->delete();
        return redirect()->route('category.index')->with('success', 'Category deleted successfully.');
    } 
    }
