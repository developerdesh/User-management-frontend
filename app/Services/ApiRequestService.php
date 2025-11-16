<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class ApiRequestService
{
    protected $baseUrl = 'http://127.0.0.1:8001/api'; 

    /**
     * Creates a base HTTP client instance with base URL, timeout, and token from session.
     */
    protected function client()
    {
        $client = Http::baseUrl($this->baseUrl) 
                       ->timeout(10)
                       ->withHeaders(['Accept' => 'application/json']);

        // Check for token in session and apply it to the client
        if (Session::has('api_token')) {
            $client = $client->withToken(Session::get('api_token'));
        }
        
        return $client;
    }

    public function login(array $data)
    {
        return $this->client()->post("/login", $data);
    }
    
    public function register(array $data)
    {
        return $this->client()->post("/register", $data);
    }

    public function getDashboard()
    {
        return $this->client()->get("/dashboard");
    }

    public function logout()
    {
        return $this->client()->post("/logout");
    }

    // ----------------------------------------------------
    // ADMIN CRUD METHODS
    // ----------------------------------------------------

    /**
     * Fetch all users for admin management (Index).
     * @param array $params Contains 'per_page', 'search', and 'page' query parameters.
     */
    public function getUsers(array $params = []) 
    {
        // The client() method already handles the token. $params array becomes query string.
        return $this->client()->get("/admin/users", $params);
    }
    
    /**
     * Fetch all available roles for the form.
     */
    public function getRoles()
    {
        return $this->client()->get("/admin/users/roles");
    }

    /**
     * Fetch a single user by ID (Show).
     */
    public function getUser(int $id)
    {
        return $this->client()->get("/admin/users/{$id}");
    }
    
    /**
     * Create a new user (Store).
     */
    public function createUser(array $data)
    {
        return $this->client()->post("/admin/users", $data);
    }

    /**
     * Update an existing user (Update).
     */
        public function updateUser($id, $data)
    {
        return $this->client()
            ->put("/admin/users/{$id}", $data);
    }


    /**
     * Delete a user by ID (Destroy).
     */
        public function deleteUser($id)
    {
        return $this->client()
            ->delete("/admin/users/{$id}");
    }

}