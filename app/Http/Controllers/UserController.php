<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ApiRequestService;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Route; // We need to use the Route facade for route() helper
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    protected $apiService;

    public function __construct(ApiRequestService $apiService)
    {
        $this->apiService = $apiService;
    }

    // Displays the login/register form
    public function showAuth()
    {
        // 1. Generate a simple captcha
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        
        Session::forget('captcha_answer'); 
        Session::put('captcha_answer', $num1 + $num2);
        
        
        return view('auth', [
            'num1' => $num1,
            'num2' => $num2,
        ]);
    }

    // Handles user login request
    public function login(Request $request)
    {
        // Data validation for required fields
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'captcha' => 'required|integer', 
        ]);
        
        $data = $validatedData;
        $expectedAnswer = (int) Session::get('captcha_answer');
        
        
        if ($data['captcha'] != $expectedAnswer) {
            return redirect()->route('auth')->withErrors([
                'captcha' => ['Invalid Captcha. Please try again.'],
            ])->withInput($request->except(['password', 'captcha']));
        }
        
        $apiPayload = [
            'email' => $data['email'],
            'password' => $data['password'],
            'captcha_response' => $data['captcha'], 
            'captcha_expected_answer' => $expectedAnswer, 
        ];

        //Attempt API Login
        $response = $this->apiService->login($apiPayload);
      

        if ($response->successful()) {
            $responseData = $response->json();
            
            Session::forget(['api_token', 'user_data', 'user_role']);
            
            Session::put('api_token', $responseData['token']);
            Session::put('user_data', $responseData['user']); // Whole user object
            Session::put('user_role', $responseData['user']['role']['name']); // <-- REQUIRED
            
            return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
        }
        
        
        
        
        
        if ($response->status() === 422) {
             $apiErrors = $response->json('errors');
             
             if ($apiErrors && is_array($apiErrors)) {
                 throw ValidationException::withMessages($apiErrors)->redirectTo(route('auth'));
             }

             $errorMessage = $response->json('message') ?? 'Invalid data provided.';
             throw ValidationException::withMessages([
                 'email' => [$errorMessage],
             ])->redirectTo(route('auth'));
        } 

       
        $errorMessage = $response->json('message') ?? 'Login failed. Please check your credentials or try again later.';
            
        throw ValidationException::withMessages([
            'email' => [$errorMessage],
        ])->redirectTo(route('auth'));
    }

   
    public function register(Request $request)
    {
        // Data validation for required fields
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email', 
            'password' => 'required|string|min:6|confirmed',
            'captcha' => 'required|integer', 
        ]);

        // Use the original validated data
        $data = $validatedData;
        $expectedAnswer = (int) Session::get('captcha_answer');

        if ($data['captcha'] != $expectedAnswer) {
            return redirect()->route('auth')->withErrors([
                'captcha' => ['Invalid Captcha. Please try again.'],
            ])->withInput($request->except(['password', 'password_confirmation', 'captcha']));
        }
        
      
        $apiPayload = [
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'password_confirmation' => $data['password_confirmation'],
        
            'captcha_answer' => $data['captcha'], 
            'captcha_expected_answer' => $expectedAnswer,
        ];

     
        $response = $this->apiService->register($apiPayload);

        if ($response->successful()) {
            return redirect()->route('auth')->with('success', 'Registration successful! You may now log in.');
        } else {
            
            if ($response->status() == 422) {
                
                return redirect()->back()->withErrors($response->json('errors'))->withInput();
            }
            
            $errorMessage = $response->json('message') ?? 'Registration failed due to an unknown error.';
            
            throw ValidationException::withMessages([
                'email' => [$errorMessage],
            ])->redirectTo(route('auth'));
        }
    }

        // Displays the dashboard
        public function dashboard(Request $request)
    {
        $user = Session::get('user_data');

        if (!$user) {
            return redirect()->route('auth')->withErrors(['session' => 'Session expired. Please log in again.']);
        }

      
        if (isset($user['role']['name'])) {
            Session::put('user_role', $user['role']['name']);
        }

        return view('dashboard', compact('user'));
    }


    // Handles user logout request
    public function logout(Request $request)
    {
        $this->apiService->logout();
        
        // Clear all session data related to authentication
        Session::forget(['api_token', 'user_data']);

        return redirect()->route('auth')->with('success', 'You have been logged out.');
    }

    // Admin user listing (sends token to backend)
    public function adminIndex(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search = $request->get('search', '');
        $page = $request->get('page', 1);

        $response = $this->apiService->getUsers(['page' => $page, 'per_page' => $perPage, 'search' => $search]);

        if ($response->successful()) {
            $data = $response->json();
            
            
            if (isset($data['users']) && is_array($data['users']) && array_key_exists('data', $data['users'])) {
                $usersData = $data['users'];
            } else {
               
                 return redirect()->route('dashboard')->with('error', 'API response structure for users is invalid.');
            }
            
            return view('admin.user_index', [
                'users' => $usersData['data'],
                'pagination' => array_diff_key($usersData, array_flip(['data'])),
                'current_per_page' => $perPage,
                'current_search' => $search,
            ]);
        } 
        
       
        return redirect()->route('dashboard')->with('error', 'Failed to fetch user list or insufficient permissions.');
    }

        
        public function create()
    {
        return view('admin.users.create');
    }


    // Admin store new user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6',
            'role_id' => 'required|integer'
        ]);
    
        $response = $this->apiService->createUser($request->all());
    
        if ($response->failed()) {
            return back()->with('error', 'Failed to create user.');
        }
    
        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }
    

    
        // Admin edit user form
                public function edit($id)
        {
            $response = $this->apiService->getUser($id);

            if ($response->failed()) {
                return back()->with('error', 'Failed to load user details.');
            }

            return view('admin.users.edit', [
                'user' => $response->json()
            ]);
        }



        // Admin update user
        public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role_id' => 'required|integer',
        ]);

        $response = $this->apiService->updateUser($id, $request->all());

        if ($response->failed()) {
            return back()->with('error', 'Failed to update user.');
        }

        return redirect()->route('admin.users.index')
                        ->with('success', 'User updated successfully.');
    }



    // Admin delete user
    public function destroy($id)
    {
        $response = $this->apiService->deleteUser($id);
    
        if ($response->failed()) {
            return back()->with('error', 'Failed to delete user.');
        }
    
        return redirect()->route('admin.users.index')
                         ->with('success', 'User deleted successfully.');
    }
    

}