<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use App\Mail\JobApplicationMail;
use App\Models\Career;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WebController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('web.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function service()
    {
        return view('web.service');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function contact()
    {
        return view('web.contact');
    }


    /**
     * Display the specified resource.
     */
    public function about()
    {
        return view('web.about');

    }

    public function career()
    {


        $careers = Career::where('status', 1)->latest()->get();

        return view('web.career', compact('careers'));
    }

    public function apply(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:careers,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'cv' => 'required|file|mimes:pdf,doc,docx|max:2048'
        ]);

        // Store CV in storage/app/public/cvs
        $cvPath = $request->file('cv')->store('cvs', 'public');

        // Save to database
        $application = JobApplication::create([
            'career_id' => $request->job_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'cv' => $cvPath
        ]);

        // Send email to the company
        $career = Career::find($request->job_id);
        // Mail::to($career->email)->send(new JobApplicationMail($application));
        Mail::to($career->email)->send(new JobApplicationMail($application));

        return response()->json(['message' => 'Application submitted successfully!']);

    }
    /**
     * Update the specified resource in storage.
     */
    public function job(string $id)
    {
        $career = Career::findorFail($id);

        return view('web.job', compact('career'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function sendContactMail(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'project' => 'nullable|string',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        $formData = $request->all();

        Mail::to('info@nerosoft.com')->send(new ContactMail($formData));

        return redirect()->back()->with([
            'message' => 'Your message has been sent successfully!',
            'alert-type' => 'success'
        ]);
    }

}
