<?php

namespace App\Http\Controllers;

use App\Mail\ChangeRequestApproval;
use DB;
use Mail;
use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use App\Mail\ChangeRequestConfirmation;
use App\Models\ChangeRequest;

class AdminController extends Controller
{


    public function testAdmin () {

    }

    public function index () {
        return view('Admin.index');
    }

    public function login (Request $request) {
        $data = $request->all();

        if ((!isset($data['mail'])) || (!isset($data['password']))){
            $errors = '1';
            return view('Admin.index', compact('errors'));
        }

        $credentials = [
            'mail' => $data['mail'],
            'password' => $data['password']
        ];

        try {
            if (Auth::attempt($credentials)) {
                $user = DB::table('users')->where('email', '=', $credentials['mail'])
                ->get(['name']);

                $credentials['name'] = $user[0]->name;
                Session::push('credentials', $credentials);

                if (in_array(strtolower($credentials['mail']), array_map('strtolower', config('admins.administrators')))) {
                    return redirect()->route('employees');
                } else {
                    return redirect()->route('update');
                }

                // return redirect()->route('employees');
            }
            else{
                $errors = '2';
                return view('Admin.index', compact('errors'));
            }
        } catch (\Exception $ex) {
            Log::channel('error')->info('Error:'.$ex);
        }
    }


    public function logout (Request $request) {

        $request->session()->flush();
        $request->session()->regenerate();
        Auth::logout();
        return redirect()->route('login');
    }


    public function search (Request $request) {
        $data = $request->all();
        $criteria = $data['search'];

        $users = User::where('name', 'LIKE', '%'.$criteria.'%')
                        ->orWhere('department', 'LIKE', '%'.$criteria.'%')
                        ->get();

        $curr_user = $request->session()->get('credentials');
        $data = [
            'users' => $users,
            'curr_user' => $curr_user[0]['name']
        ];

        return view('Admin.employees', compact('data'));
    }


    public function show (Request $request) {
        $users = DB::table('users')->orderBy('name')->get();
        $curr_user = $request->session()->get('credentials');

        $data = [
            'users' => $users,
            'curr_user' => $curr_user[0]['name']
        ];

        return view('Admin.employees')->with(compact('data'));
    }


    public function import () {

        try {
            Artisan::call('ldap:import user -n');
            DB::table('users')->where('description', '=', 'Test Account')->delete();
            return redirect()->route('employees');
        } catch (\Exception $ex) {
            Log::channel('error')->info('Error:'.$ex);
        }
    }



    public function export (Request $request) {
        $data = array('data' => json_decode($request->data));
        return response()->json($data);
    }

    public function sort (Request $request, $sortBy) {

        $data = array('data' => json_decode($request->data));

        if ($sortBy != 'name'){
            $sorted = collect($data['data'])->sortByDesc($sortBy);
        }
        else {
            $sorted = collect($data['data'])->sortBy($sortBy);
        }

        $data = $sorted->values()->all();
        $curr_user = $request->session()->get('credentials');

        $data = [
            'users' => $data,
            'curr_user' => $curr_user[0]['name']
        ];

        return view('Admin.employees', compact('data'));
    }

    public function update(Request $request) {
        $data = array('data' => json_decode($request->data));
        $curr_user = $request->session()->get('credentials');

        $data = [
            'users' => $data,
            'curr_user' => $curr_user[0]['name']
        ];
        return view('Admin.update', compact('data'));
    }

    public function sendEmail(Request $request) {
        try {

            $data = array('data' => json_decode($request->data));
            $curr_user = $request->session()->get('credentials');
    
            $user_data = [
                'users' => $data,
                'curr_user' => $curr_user[0]['name']
            ];
            
            $changeRequest = new ChangeRequest();
            $token =  (string) Str::uuid();
            
            $changeRequest->name = $request->name;
            $changeRequest->email = $request->mail;
            $changeRequest->position = $request->position;
            $changeRequest->department = $request->department;
            $changeRequest->ext = $request->ext;
            $changeRequest->comment = $request->comment ?? null;
            $changeRequest->status = "Pending";
            $changeRequest->token = $token;
            $changeRequest->reviewer_name = 'Andre Friday';
            $changeRequest->reviewer_email = 'andrefriday@mailinator.com';
            $changeRequest->save();

            $baseUrl = env('APP_URL');
            $url = $baseUrl.'admin/review/'.$token;

            $prev_data = User::where('email', $changeRequest->email)->first();

            $mailData = [
                'request' => $changeRequest,
                'url' => $url,
                'prev' => $prev_data
            ];

            
            Mail::to('testmailer@mailinator.com')->send(new ChangeRequestConfirmation($mailData));
            Mail::to('testadmin@mailinator.com')->send(new ChangeRequestApproval($mailData));
            // return $mailData;
            
            // return redirect()->back()->with('success', 'Request submitted successfully! An email has been sent to you for confirmation.');

        } catch (\Exception $ex) {
            Log::channel('error')->info('Error:'.$ex);
        }
    }

    public function review (Request $request, $token) {
        // return $token;
        $record = ChangeRequest::where('token', $token)->first();
        $prev_data = User::where('email', $record->email)->first();

        
        $records = [
            'request' => $record,
            'curr' => $prev_data
        ];

        // return $records;

        return view('Admin.review')->with(compact('records'));
    }

    public function reviewResponse (Request $request) {
        $action = $request->input('action'); // "approve" or "deny"
        
        if ($action === 'approve') {

        }
        elseif ($action === 'deny'){
            
        }

        return $request;
    }
}
