<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\userNotification;
use App\Models\User;
use App\Models\Category;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\SavedJob;
use App\Notifications\ApplicationStatusNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
class UserController extends Controller
{
    //
      public function userRegister(Request $request)
    {
        // Validation
        $validation = $request->validate([
            'name' => 'required|string|min:3|max:255',
 'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|min:5|confirmed',
        ]);

 $user = User::create([
        'name' => $validation['name'],
        'email' => $validation['email'],
        'password' => Hash::make($validation['password']),
    ]);

    if ($user) {

        // Store user information in session
        Session::put('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
             
            

        // Flash success message
        Session::flash(
            'addmsg',
            'Registration successful! Welcome to CareerVibe.'
        );

        return redirect('/');
    }
    }


function home(){
        $jobs = Job::latest()->limit(6)->get();

        $jobs2 = Job::where('created_at', '>=', now()->subDays(5))
    ->where('experience', 'Entry Level')
    ->latest()
    ->take(6)
    ->get();
    return view("home",["features"=>$jobs,"latest"=>$jobs2]);
}

public function userLogin(Request $request)
{
    // Validation
    $validation = $request->validate([
        'email' => 'required|email',
        'password' => 'required|min:4',
    ]);

    // Find user by email
    $user = User::where('email', $validation['email'])->first();

    // Check user and password
    if ($user && Hash::check($validation['password'], $user->password)) {

        // Regenerate session ID for security
        $request->session()->regenerate();

        // Store user information in session
        Session::put('user', [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
        
        // Success message
        Session::flash('loginmsg', 'Login successful! Welcome back.');

        return redirect('/');
    }
else{
      $validation= $request->validate([
'user' => 'required',

      ],[
        'user.required'=>'User does not exist. Please check email and password!',
      ]);
    }
}

function userProfile($id){
         $data=User::find($id);

    return view("profile",["emp"=>$data]);
}

public function updateProfile(Request $request, $id)
{
$request->validate([
    'name'        => 'required|string|max:255',
    'email'       => 'required|email|unique:users,email,' . $id,
    'designation' => 'required|string|max:100',
    'mobile'      => 'required|string|max:12',
    'location'    => 'required|string|max:255',
]);

$emp = User::findOrFail($id);

$emp->name = $request->name;
$emp->email = $request->email;
$emp->designation = $request->designation;
$emp->mobile = $request->mobile;
$emp->location = $request->location;
$emp->bio = $request->bio;
$emp->skills = $request->skills;

if ($emp->save()) {
    return redirect('/user-profile/' . $id)
        ->with('success', 'Profile updated successfully!');
}

return 'Failed to update profile!';
}

function userLogout(){
          Session::forget('user');
       return redirect('/'); 
}

public function uploadImage(Request $request, $id)
{
    // Validate image
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    // Find user
    $user = User::findOrFail($id);

    // Upload new image
    $imagePath = $request->file('image')->store('profile_images', 'public');

    // Delete previous image if it exists
    if ($user->image && Storage::disk('public')->exists($user->image)) {
        Storage::disk('public')->delete($user->image);
    }

    // Update only the image column
    $user->image = $imagePath;
    if ($user->save()) {
 Session::put('user-photo.image', $user->image);

// Retrieve the stored value
$check = Session::get('user-photo.image');


    return redirect('/user-profile/' . $id)
        ->with('success', 'Photo updated successfully!');
}else{
    return "failed to upload!";
}
}


public function deletePhoto($id)
{
    // Find user by ID
    $user = User::findOrFail($id);

    // Delete image from storage
    if ($user->image && Storage::disk('public')->exists($user->image)) {
        Storage::disk('public')->delete($user->image);
    }
             Session::forget('user-photo');
    
    // Update image column to NULL
    $user->image = null;
      if ($user->save()) {
    return redirect('/user-profile/' . $id)
        ->with('success', 'Photo deleted successfully!');
}else{
    return "failed to delete!";
}
}

public function changePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|string|min:8|confirmed',
    ]);

    // Get logged-in user's ID from session
    $userId = Session::get('user.id');

    // Find user from users table
    $user = User::find($userId);

    if (!$user) {
        return back()->withErrors([
            'current_password' => 'User not found. Please login again.'
        ]);
    }

    // Verify current password
    if (!Hash::check($request->current_password, $user->password)) {
        return "Enter correct passward";
    }

    // Update password
    $user->password = Hash::make($request->new_password);

    if($user->save()){
                Session::flash('changepass', 'Passward has been changed.');

        return redirect('/user-profile/' . $userId);
    }


}

function jobPost(){
    $userId = Session::get('user.id');
             $data=User::find($userId);
            $categories = Category::all();
    return view("post-job",["emp"=>$data, "categories"=>$categories]);
}



public function jobStore(Request $request, $id)
{
    $validated = $request->validate([
        'title'            => 'required|string|max:255',
        'category'         => 'required',
        'job_type'         => 'required',
        'experience'       => 'required',
        'salary'           => 'nullable|string|max:100',
        'location'         => 'required|string|max:255',
        'vacancy'          => 'required|integer|min:1',
        'benefits'         => 'nullable|string|max:500',
        'qualification'    => 'required|string',
        'description'      => 'nullable|string|max:2000',
        'keywords'         => 'nullable|string',
        'company_name'     => 'required|string|max:255',
        'company_location' => 'required|string|max:255',
        'website'          => 'nullable|url|max:255',
    ]);

    $validated['user_id'] = $id;

    Job::create($validated);
Session::flash('posted', 'Success! New job vacancy has been added.');
    return redirect('/post-job');
}
 
function jobDetails($id){
    $job = Job::findOrFail($id);
    $savedJobs = SavedJob::where('user_id', Session::get('user.id'))
    ->where('job_id', $id)
    ->value('status');
   
    $jobCount = Job::withCount('applications')
    ->findOrFail($id);
     
    return view('job-detail',["job"=>$job,"jobid"=>$id,"savedJobs"=>$savedJobs, 'jobCount'=>$jobCount]);
}

function jobFind(){
     $jobs = Job::latest()->get();
     return view("find-jobs",["jobs"=>$jobs]);
}

function applyJob($id){

    $job=Job::where('id',$id)->first();
    if(!$job){
        return "JOB Id not found";
    }
    $employer_id=$job->user_id;
    
    if($employer_id==Session::get('user.id')){
    Session::flash('applyFail', 'You can not apply for own job');
     return redirect('/job-detail/' . $id);
    }


    $applicationCount=JobApplication::where([
        'user_id'=>Session::get('user.id'),
        'job_id'=>$id
    ])->count();
if($applicationCount>0){
    Session::flash('applicantCount', 'Failed! You have already applied for this job');
     return redirect('/job-detail/' . $id);
}
    $application=new JobApplication();
    $application->job_id=$id;
    $application->user_id=Session::get('user.id');
    $application->employer_id=$employer_id;
    $application->applied_date=now();
    if($application->save()){

     $employer=User::where('id',$employer_id)->first();
     $mailData=[
        'employer'=>$employer,
        'user'=>Session::get('user'),
        'job'=>$job,
     ];
$to=$employer->email;
return $to;
   Mail::to($to)->send(new userNotification($mailData));

         Session::put('job_notify', [
            'title' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ]);
            Session::flash('applicant', 'You have already applied for this job');
        return redirect('/job-detail/' . $id);
    }
    
}

function exploreJob(){
        Session::flash('exploremsg', 'Discover new opportunities and take the next step in your career!');
    return redirect('find-jobs');
}


public function saveJob($job_id)
{
    $savedJob = SavedJob::firstOrNew([
        'job_id' => $job_id,
        'user_id' => Session::get('user.id')
    ]);

    // Toggle status
    $savedJob->status = ($savedJob->status == 2) ? 1 : 2;

    $savedJob->save();

 return redirect('/job-detail/' . $job_id);
}


public function savedJobs()
{
    $savedJobs = SavedJob::with([
        'job' => function ($query) {
            $query->withCount('applications');
        }
    ])
    ->where('user_id', Session::get('user.id'))
    ->where('status', 2)
    ->latest()
    ->get();
    
    return view('saved-job', ['savedJobs'=>$savedJobs]);
}

public function appliedJobs()
{
    $userId = Session::get('user.id');

    $appliedJobs = JobApplication::with('job')
        ->where('user_id', $userId)
        ->latest()
        ->get();
// return $appliedJobs;
    return view('jobs-applied', ['appliedJobs'=>$appliedJobs]);
}

function removeJob($id){
 $userId = Session::get('user.id');

    $application = JobApplication::where('user_id', $userId)
        ->findOrFail($id);

    $application->delete();

    return redirect()->back();
}

public function myJob($id)
{
    $jobs = Job::where('user_id', $id)
        ->withCount('applications')
        ->latest()
        ->get();

$totalJobs = Job::where('user_id', $id)->count();

 $activeJobs = Job::where('user_id', $id)
        ->where('status', 1)
        ->count();

   $closeJobs = Job::where('user_id', $id)
        ->where('status', 0)
        ->count();     

    return view('my-job', ['job' => $jobs, 'totalJobs'=>$totalJobs, 'activeJobs'=>$activeJobs, 'closeJobs'=>$closeJobs]);
}

function activeJobs($id){
        $jobs = Job::where(['user_id'=> $id, 'status'=>1])
        ->withCount('applications')
        ->latest()
        ->get();

$totalJobs = Job::where('user_id', $id)->count();

 $activeJobs = Job::where('user_id', $id)
        ->where('status', 1)
        ->count();

   $closeJobs = Job::where('user_id', $id)
        ->where('status', 0)
        ->count();  
        
            return view('my-job', ['job' => $jobs, 'totalJobs'=>$totalJobs, 'activeJobs'=>$activeJobs, 'closeJobs'=>$closeJobs]);
}

function closeJobs($id){
        $jobs = Job::where(['user_id'=> $id, 'status'=>0])
        ->withCount('applications')
        ->latest()
        ->get();

$totalJobs = Job::where('user_id', $id)->count();

 $activeJobs = Job::where('user_id', $id)
        ->where('status', 1)
        ->count();

   $closeJobs = Job::where('user_id', $id)
        ->where('status', 0)
        ->count();  
        
            return view('my-job', ['job' => $jobs, 'totalJobs'=>$totalJobs, 'activeJobs'=>$activeJobs, 'closeJobs'=>$closeJobs]);

}

function deleteJobs($id){
    $userId = Session::get('user.id');

    $jobDelete = Job::where('user_id', $userId)
        ->findOrFail($id);

    $jobDelete->delete();

    return redirect()->back();
}

public function viewApplicant($id)
{
    $employerId = Session::get('user.id');

    $job = Job::where('id', $id)
        ->where('user_id', $employerId)
        ->with(['applications.user'])
        ->firstOrFail();
// return $job;
    return view('view-applicant', compact('job'));
}

public function applicantDetail($applicationId)
{
    $application = JobApplication::with(['user', 'job'])
        ->findOrFail($applicationId);

    $applicant = $application->user;

    return view('applicant-detail', compact(
        'applicant',
        'application'
    ));
}

public function accept($id)
{
    $application = JobApplication::findOrFail($id);

    $application->update([
        'status' => 1
    ]);

            $employerName = Session::get('user.name');
        // $employerEmail = Session::get('user.email');
        
        $userName = User::where('id', $application->user_id)->value('name');
        $userEmail = User::where('id', $application->user_id)->value('email');
        $userMobile = User::where('id', $application->user_id)->value('mobile');
        $jobTitle=Job::where('id',$application->job_id)->value('title');
        
  

    return view('/confirmation-message',['userName'=>$userName,'userEmail'=>$userEmail,'jobTitle'=>$jobTitle,'userMobile'=>$userMobile]);
   
}

public function decline($id)
{
    $application = JobApplication::findOrFail($id);

    $application->status = 2;
    $application->save();

 return redirect()->back();
}

public function profileNotification($id)
{
    $notifications = User::findOrFail($id)
        ->jobApplications()
        ->with('job')
        ->whereIn('status', [1, 2])
        ->latest('applied_date')
        ->get();
// return $notifications;
    return view('notification', compact('notifications'));
}


function jobEmail($id){
//         $employerName = Session::get('user.name');
//         $employerEmail = Session::get('user.email');
//         $application = JobApplication::findOrFail($id);
//         $username = User::where('id', $application->user_id)->value('name');
//         $userEmail = User::where('id', $application->user_id)->value('email');
//         $jobTitle=Job::where('id',$application->job_id)->value('title');
        
//    echo "$employerName,$employerEmail,$username,$jobTitle,$application->status,$userEmail";
}


}
