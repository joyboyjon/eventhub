<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\UserModel;

class AuthController extends Controller
{
    private UserModel $users;

    public function __construct()
    {
        parent::__construct();
        $this->users = new UserModel();
    }

    /**
     * GET: afiseaza formularul de login. POST: verifica emailul si parola.
     */
    public function login(): void
    {
        $this->requireGuest();

        $errors = [];
        $old = ['email' => ''];

        if ($this->isPost()) {
            $old['email'] = $this->input('email');
            $password = $this->input('password', false);
            $user = $this->users->findByEmail($old['email']);

            if ($user === null || !password_verify($password, $user['password_hash'])) {
                $errors['general'] = 'Email sau parolă greșită.';
            } elseif ($user['is_blocked']) {
                $errors['general'] = 'Contul tău a fost blocat. Contactează un administrator.';
            } else {
                Session::login($user);
                Session::flash('success', 'Bine ai revenit, ' . $user['name'] . '!');
                $this->redirect('home');
            }
        }

        $this->render('auth/login', [
            'title' => 'Autentificare',
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    /**
     * GET: afiseaza formularul de inregistrare. POST: valideaza datele si creeaza contul.
     */
    public function register(): void
    {
        $this->requireGuest();

        $errors = [];
        $old = ['name' => '', 'email' => '', 'role' => UserModel::ROLE_PARTICIPANT];

        if ($this->isPost()) {
            $old = [
                'name' => $this->input('name'),
                'email' => $this->input('email'),
                'role' => $this->input('role'),
            ];
            $password = $this->input('password', false);
            $passwordConfirm = $this->input('password_confirm', false);

            $errors = $this->validateRegistration($old, $password, $passwordConfirm);

            if ($errors === []) {
                $userId = $this->users->create($old['name'], $old['email'], $password, $old['role']);
                Session::login($this->users->findById($userId));
                Session::flash('success', 'Contul a fost creat. Bine ai venit, ' . $old['name'] . '!');
                $this->redirect('home');
            }
        }

        $this->render('auth/register', [
            'title' => 'Creează cont',
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    /**
     * Delogarea se face doar prin POST (formular cu token CSRF), nu printr-un link.
     */
    public function logout(): void
    {
        $this->requirePost();

        Session::logout();
        Session::flash('success', 'Te-ai delogat cu succes.');
        $this->redirect('home');
    }

    /**
     * Returneaza erorile gasite, sub forma camp => mesaj. Array gol = date valide.
     */
    private function validateRegistration(array $data, string $password, string $passwordConfirm): array
    {
        $errors = [];

        $nameLength = mb_strlen($data['name']);
        if ($nameLength < 3 || $nameLength > 100) {
            $errors['name'] = 'Numele trebuie să aibă între 3 și 100 de caractere.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Adresa de email nu este validă.';
        } elseif ($this->users->emailExists($data['email'])) {
            $errors['email'] = 'Există deja un cont cu acest email.';
        }

        if (mb_strlen($password) < 8) {
            $errors['password'] = 'Parola trebuie să aibă cel puțin 8 caractere.';
        } elseif ($password !== $passwordConfirm) {
            $errors['password_confirm'] = 'Parolele nu coincid.';
        }

        if (!in_array($data['role'], UserModel::SELF_REGISTER_ROLES, true)) {
            $errors['role'] = 'Tipul de cont ales nu este valid.';
        }

        return $errors;
    }
}