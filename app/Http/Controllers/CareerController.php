<?php

namespace App\Http\Controllers;

use App\Models\Applyjob;
use App\Models\Career;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function showJobPost()
    {
        try {
            $jobs = Career::paginate(10);

            return response()->json([
                'success' => true,
                'message' => 'All Jobs Retrieve Successfully',
                'data' => $jobs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    public function applyJob(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'contact_number' => 'required',
            'email' => 'required|email',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048'
        ]);

        try {
            $applyjob = Applyjob::create([
                'name' => $request->name,
                'contact_number' => $request->contact_number,
                'email' => $request->email,
                'address' => $request->address,
                'resume' => $request->file('resume')->store('resumes', 'public')
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Job Apply Successfully',
                'data' => $applyjob
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
