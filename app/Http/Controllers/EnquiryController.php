<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enquiry;

class EnquiryController extends Controller
{
    public function viewenquiry()
    {
        $enqury_data = Enquiry::all();
        return view('admin.enquiry',compact('enqury_data'));
    }
    public function delete($id){
        // dd($id);
        $enquiry = Enquiry::find($id);
        $enquiry->delete();
        return redirect()->route('view-enquiry')->with('success', 'Enquiries Deleted successfully.');
    }
}
