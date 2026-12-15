<?php
/**
 * Handles teacher registration and shared teacher/administrator login.
 */

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Repositories\UserRepository;
use PDOException;
use RuntimeException;

final class AuthController extends Controller
{
    public function __construct(private ?UserRepository $users = null)
    {
    }

    public function loginForm(): Response
    {
        if (Session::check()) {
            return $this->redirectForRole(Session::user()['role']);
        }

        return $this->render('auth/login', ['pageTitle' => 'Log in'], 'layouts/auth');
    }

    public function registerForm(): Response
    {
        if (Session::check()) {
            return $this->redirectForRole(Session::user()['role']);
        }

        return $this->render('auth/register', ['pageTitle' => 'Create teacher account'], 'layouts/auth');
    }

    public function login(Request $request): Response
    {
        $input = [
            'email' => is_string($request->input('email')) ? trim($request->input('email')) : '',
            'password' => is_string($request->input('password')) ? $request->input('password') : '',
        ];
        $errors = (new Validator($input))->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($errors !== []) {
            set_flash('error', 'Please correct the highlighted fields and try again.');
            $this->validationErrors($errors, ['email' => $input['email']]);
            return $this->redirect('/login');
        }

        $user = $this->users()->findByEmail($input['email']);
        if (
            $user === null
            || $user['status'] !== 'active'
            || !password_verify($input['password'], $user['password'])
        ) {
            set_flash('error', 'The email or password is incorrect, or this account is inactive.');
            $this->flash('old', ['email' => $input['email']]);
            return $this->redirect('/login');
        }

        Session::login([
            'id' => $user['id'],
            'role' => $user['role'],
            'name' => trim($user['first_name'] . ' ' . $user['last_name']),
            'email' => $user['email'],
        ]);
        set_flash('success', 'Signed in successfully.');

        return $this->redirectForRole($user['role']);
    }

    public function register(Request $request): Response
    {
        $input = [];
        foreach (['first_name', 'middle_name', 'last_name', 'contact_number', 'email', 'password', 'password_confirmation'] as $field) {
            $value = $request->input($field, '');
            $input[$field] = is_string($value)
                ? (in_array($field, ['password', 'password_confirmation'], true) ? $value : trim($value))
                : '';
        }

        $errors = (new Validator($input))->validate([
            'first_name' => ['required', 'max:100'],
            'middle_name' => ['max:100'],
            'last_name' => ['required', 'max:100'],
            'contact_number' => ['max:20', 'phone'],
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        if ($errors !== []) {
            set_flash('error', 'Please correct the highlighted fields and try again.');
            $this->validationErrors($errors, [
                'first_name' => $input['first_name'],
                'middle_name' => $input['middle_name'],
                'last_name' => $input['last_name'],
                'contact_number' => $input['contact_number'],
                'email' => $input['email'],
            ]);
            return $this->redirect('/register');
        }

        $hashedPassword = password_hash($input['password'], PASSWORD_DEFAULT);
        if ($hashedPassword === false) {
            throw new RuntimeException('The password could not be securely hashed.');
        }

        try {
            $userId = $this->users()->createTeacher([
                ...$input,
                'password' => $hashedPassword,
            ]);
        } catch (PDOException $exception) {
            if ($exception->getCode() === '23000' && (int) ($exception->errorInfo[1] ?? 0) === 1062) {
                set_flash('error', 'An account with this email address already exists.');
                $this->validationErrors(['email' => ['An account with this email address already exists.']], [
                    'first_name' => $input['first_name'],
                    'middle_name' => $input['middle_name'],
                    'last_name' => $input['last_name'],
                    'contact_number' => $input['contact_number'],
                    'email' => $input['email'],
                ]);
                return $this->redirect('/register');
            }

            throw $exception;
        }

        Session::login([
            'id' => $userId,
            'role' => 'teacher',
            'name' => trim($input['first_name'] . ' ' . $input['last_name']),
            'email' => $input['email'],
        ]);
        set_flash('success', 'Your teacher account was created successfully.');

        return $this->redirect('/teacher/dashboard');
    }

    public function logout(): Response
    {
        Session::logout();
        set_flash('success', 'You have been signed out successfully.');
        return Response::redirect(url('/'));
    }

    private function redirectForRole(string $role): Response
    {
        return $this->redirect($role === 'admin' ? '/admin/dashboard' : '/teacher/dashboard');
    }

    private function users(): UserRepository
    {
        return $this->users ??= new UserRepository(\App\Core\Database::getConnection());
    }
}
