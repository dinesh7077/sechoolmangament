<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimonialn;
class TestimonialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $testimonials=Testimonialn::all();
        return view('admin.testimonials.testimonials',compact('testimonials'));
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
        $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'testimonials_content' => 'required',
            'status' => 'required',
            'file' => 'required'
        ]);
    
        $imageName = time() . '.' . $request->file->extension();
        $request->file->move(public_path('testimonials_image'), $imageName);
    
        try {
            Testimonialn::create([
                'name' => $request->input('name'),
                'designation' => $request->input('designation'),
                'testimonials_content' => $request->input('testimonials_content'),
                'status' => $request->input('status'),
                'file' => $imageName,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('errors', 'Failed to add Testimonial.');
        }
    
        return redirect()->route('testimonials.index')->with('success', 'Testimonial added successfully.');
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
        
        $testimonialn=Testimonialn::find($id);
        // dd($testimonialn);
        return view('admin.testimonials.testimonials_edit',compact('testimonialn'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'testimonials_content' => 'required',
            'status' => 'required',
        ]);
    
        $testimonialn = Testimonialn::find($id);
    
        if ($request->hasFile('file')) {
            $img = $request->file('file');
            $filename = time() . '_' . $img->getClientOriginalName();
            
            // Move the uploaded file to the desired directory
            $img->move(public_path('testimonials_image'), $filename);
            
            // Update the file field in the model with the new filename
            $testimonialn->file = $filename;
        }
    
        // Update other fields irrespective of whether the image was updated or not
        $testimonialn->name = $request->input('name');
        $testimonialn->designation = $request->input('designation');
        $testimonialn->testimonials_content = $request->input('testimonials_content');
        $testimonialn->status = $request->input('status');
    
        $testimonialn->save(); // Save the changes to the model
    
        return redirect()->route('testimonials.index')->with('success', 'Testimonial updated successfully.');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $testimonials = Testimonialn::find($id);
        $testimonials->delete();
        return redirect()->route('testimonials.index')->with('success', 'Testimonial Deleted successfully.');
    }
}
