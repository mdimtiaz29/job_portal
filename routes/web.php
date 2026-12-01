<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Middleware\checkUserAuth;
// Route::get('/', function () {
//     return view('welcome');
// });





Route::get('/', [UserController::class, 'home']);

Route::post('/register', [UserController::class, 'userRegister']);
Route::view('register','registration');
Route::view('user-login','login');
Route::post('/user-login', [UserController::class, 'userLogin']);
Route::get('/user-profile/{id}',[UserController::class, 'userProfile'])->middleware([CheckUserAuth::class]);
Route::get('/post-job',[UserController::class, 'jobPost'])->middleware([CheckUserAuth::class]);
Route::get('/my-job/{id}',[UserController::class, 'myJob'])->middleware([CheckUserAuth::class]);
Route::get('/find-jobs',[UserController::class, 'jobFind']);
Route::get('/job-detail/{id}',[UserController::class, 'jobDetails']);
Route::get('/jobs-applied',[UserController::class, 'appliedJobs'])->middleware([CheckUserAuth::class]);
Route::post('/user-update/{id}', [UserController::class, 'updateProfile'])->middleware([CheckUserAuth::class]);
Route::get('/userlogout',[UserController::class,'userLogout']);
Route::post('/user-profile/{id}/upload-image', [UserController::class, 'uploadImage'])
    ->name('user.uploadImage')->middleware([CheckUserAuth::class]);

Route::get('/profile-photo/delete/{id}', [UserController::class, 'deletePhoto'])->middleware([CheckUserAuth::class]);
Route::post('/change-password', [UserController::class, 'changePassword'])->middleware([CheckUserAuth::class]);
Route::post('/job-store/{id}', [UserController::class, 'jobStore'])->middleware([CheckUserAuth::class]);
Route::get('/apply-job/{id}', [UserController::class, 'applyJob'])->middleware([CheckUserAuth::class]);
Route::get('/explore-job',[UserController::class, 'exploreJob']);
Route::get('/save-job/{job_id}', [UserController::class, 'saveJob'])->middleware([CheckUserAuth::class]);

Route::get('/cancel-application/{id}',[UserController::class, 'removeJob'])->middleware([CheckUserAuth::class]);

Route::get('/saved-jobs', [UserController::class, 'savedJobs'])->middleware([CheckUserAuth::class]);
Route::get('/active-job/{id}', [UserController::class, 'activeJobs'])->middleware([CheckUserAuth::class]);
Route::get('/close-job/{id}', [UserController::class, 'closeJobs'])->middleware([CheckUserAuth::class]);
Route::get('/delete-job/{id}', [UserController::class, 'deleteJobs'])->middleware([CheckUserAuth::class]);
Route::get('/view-applicant/{id}', [UserController::class, 'viewApplicant'])->middleware([CheckUserAuth::class]);
Route::get('/applicant-detail/{id}', [UserController::class, 'applicantDetail'])->middleware([CheckUserAuth::class]);


Route::post('/applicant/accept/{id}', [UserController::class, 'accept'])
    ->name('applicant.accept')->middleware([CheckUserAuth::class]);

Route::post('/applicant/decline/{id}', [UserController::class, 'decline'])
    ->name('applicant.decline')->middleware([CheckUserAuth::class]);

Route::get('/profile-notification/{id}', [UserController::class, 'profileNotification'])->middleware([CheckUserAuth::class]);

Route::view('/confirmation-message','send-email')->middleware([CheckUserAuth::class]);

Route::get('/send-notification/{id}', [UserController::class, 'jobEmail'])->middleware([CheckUserAuth::class]);
