<?php
namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends Controller
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        helper(['form', 'url']);
    }

    /**
     * Check if the logged-in user still exists and is valid
     * If not, logout and redirect to login page
     */
    private function checkUserSession()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            $currentUser = $this->userModel->find($userId);
            if (!$currentUser) {
                // User was deleted, logout and redirect to login
                session()->destroy();
                session()->setFlashdata('error', 'Your account has been deleted. Please contact administrator.');
                return redirect()->to('/login');
            }
        } else {
            // No user session, redirect to login
            return redirect()->to('/login');
        }
        return null; // User is valid, continue
    }

    public function register()
    {
        if ($this->request->getMethod() === 'POST') {
            // Debug: Log the POST data
            log_message('info', 'Registration attempt with data: ' . json_encode($this->request->getPost()));
            
            // Validate input data with enhanced rules
            $validation = \Config\Services::validation();
            $validation->setRules([
                'username' => 'required|min_length[3]|max_length[20]|alpha_numeric_punct',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{6,}$/]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                // Validation failed, return to form with errors
                log_message('error', 'Validation failed: ' . json_encode($validation->getErrors()));
                return view('register', ['errors' => $validation->getErrors()]);
            }

            // Prepare data for saving
            $data = [
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
            ];

            try {
                // Debug: Log the data being saved
                log_message('info', 'Attempting to save user data: ' . json_encode($data));
                
                // Attempt to save user
                $result = $this->userModel->save($data);
                
                if ($result) {
                    // Registration successful
                    log_message('info', 'User registration successful. ID: ' . $this->userModel->getInsertID());
                    session()->setFlashdata('success', 'Registration successful! Please login.');
                    return redirect()->to('/login');
                } else {
                    // Save failed
                    log_message('error', 'User save failed. Model errors: ' . json_encode($this->userModel->errors()));
                    return view('register', ['error' => 'Registration failed. Please try again.']);
                }
            } catch (\Exception $e) {
                // Database error
                log_message('error', 'Registration error: ' . $e->getMessage());
                return view('register', ['error' => 'An error occurred during registration. Please try again.']);
            }
        }
        
        return view('register');
    }

    public function login()
    {
        if ($this->request->getMethod() === 'POST') {
            $email = $this->request->getPost('email');
            $password = $this->request->getPost('password');

            $user = $this->userModel->where('email', $email)->first();

            if ($user && password_verify($password, $user['password'])) {
                session()->set('user_id', $user['id']);
                session()->set('username', $user['username']);
                return redirect()->to('/users');
            } else {
                return redirect()->back()->with('error', 'Invalid login');
            }
        }
        return view('login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function index()
    {
        // Check if logged-in user still exists
        $checkResult = $this->checkUserSession();
        if ($checkResult) return $checkResult;
        
        $data['users'] = $this->userModel->findAll();
        return view('users_list', $data);
    }

    public function create()
    {
        // Check if logged-in user still exists
        $checkResult = $this->checkUserSession();
        if ($checkResult) return $checkResult;
        
        if ($this->request->getMethod() === 'POST') {
            // Debug: Log the POST data
            log_message('info', 'Admin user creation attempt with data: ' . json_encode($this->request->getPost()));
            
            // Validate input data with enhanced rules
            $validation = \Config\Services::validation();
            $validation->setRules([
                'username' => 'required|min_length[3]|max_length[20]|alpha_numeric_punct',
                'email'    => 'required|valid_email|is_unique[users.email]',
                'password' => 'required|min_length[6]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{6,}$/]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                // Validation failed, return to form with errors
                log_message('error', 'Admin user creation validation failed: ' . json_encode($validation->getErrors()));
                return view('create_user', ['errors' => $validation->getErrors()]);
            }

            // Prepare data for saving
            $data = [
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email'),
                'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
            ];

            try {
                // Debug: Log the data being saved
                log_message('info', 'Admin attempting to save user data: ' . json_encode($data));
                
                // Attempt to save user
                $result = $this->userModel->save($data);
                
                if ($result) {
                    // Registration successful
                    log_message('info', 'Admin user creation successful. ID: ' . $this->userModel->getInsertID());
                    session()->setFlashdata('success', 'User created successfully!');
                    return redirect()->to('/users');
                } else {
                    // Save failed
                    log_message('error', 'Admin user save failed. Model errors: ' . json_encode($this->userModel->errors()));
                    return view('create_user', ['error' => 'User creation failed. Please try again.']);
                }
            } catch (\Exception $e) {
                // Database error
                log_message('error', 'Admin user creation error: ' . $e->getMessage());
                return view('create_user', ['error' => 'An error occurred during user creation. Please try again.']);
            }
        }
        
        return view('create_user');
    }

    public function edit($id)
    {
        // Check if logged-in user still exists
        $checkResult = $this->checkUserSession();
        if ($checkResult) return $checkResult;
        
        $user = $this->userModel->find($id);

        if ($this->request->getMethod() === 'POST') {
            // Validate input data with enhanced rules
            $validation = \Config\Services::validation();
            $validation->setRules([
                'username' => 'required|min_length[3]|max_length[20]|alpha_numeric_punct',
                'email'    => 'required|valid_email|is_unique[users.email,id,' . $id . ']',
                'password' => 'permit_empty|min_length[6]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{6,}$/]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                // Validation failed, return to form with errors
                log_message('error', 'Edit user validation failed: ' . json_encode($validation->getErrors()));
                return view('edit_user', ['user' => $user, 'errors' => $validation->getErrors()]);
            }

            $data = [
                'username' => $this->request->getPost('username'),
                'email'    => $this->request->getPost('email')
            ];

            if ($this->request->getPost('password')) {
                $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }

            $this->userModel->update($id, $data);
            session()->setFlashdata('success', 'User updated successfully.');
            return redirect()->to('/users');
        }

        return view('edit_user', ['user' => $user]);
    }

    public function delete($id)
    {
        // Check if logged-in user still exists
        $checkResult = $this->checkUserSession();
        if ($checkResult) return $checkResult;
        
        // Prevent users from deleting themselves
        $userId = session()->get('user_id');
        if ($id == $userId) {
            session()->setFlashdata('error', 'You cannot delete your own account.');
            return redirect()->to('/users');
        }
        
        $this->userModel->delete($id);
        session()->setFlashdata('success', 'User deleted successfully.');
        return redirect()->to('/users');
    }
}
