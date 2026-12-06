<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use App\Security\Csrf;
use Framework\Http\HttpException;
use Exception;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\Responses\ViewResponse;

/**
 * Class AuthController
 *
 * This controller handles authentication actions such as login, logout, and redirection to the login page. It manages
 * user sessions and interactions with the authentication system.
 *
 * @package App\Controllers
 */
class AuthController extends BaseController
{
    /**
     * Redirects to the login page.
     *
     * This action serves as the default landing point for the authentication section of the application, directing
     * users to the login URL specified in the configuration.
     *
     * @return Response The response object for the redirection to the login page.
     */
    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function authorize(
        Request $request,
        string $action
    ): bool
    {
        return match ($action) {
            'index', 'login', 'register' => true,
            'logout' => $this->user->isLoggedIn(),
            default => false
        };
    }

    /**
     * Authenticates a user and processes the login request.
     *
     * This action handles user login attempts. If the login form is submitted, it attempts to authenticate the user
     * with the provided credentials. Upon successful login, the user is redirected to the admin dashboard.
     * If authentication fails, an error message is displayed on the login page.
     *
     * @return Response The response object which can either redirect on success or render the login view with
     *                  an error message on failure.
     * @throws Exception If the parameter for the URL generator is invalid throws an exception.
     */
    public function login(Request $request): Response
    {
        $logged = null;
        if ($request->isPost()) {
            Csrf::verify($request);
            $username = $request->post('username');
            $password = $request->post('password');

            $logged = is_string($username)
                && is_string($password)
                && $this->app->getAuthenticator()->login(
                    trim($username),
                    $password
                );

            if ($logged) {
                session_regenerate_id(true);
                Csrf::rotate();

                return $this->redirect($this->url('home.index')
                );
            }
        }

        $message = $logged === false ? 'Nesprávne meno alebo heslo.' : null;
        return $this->html(compact("message"));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $errors = [];
        $username = '';
        $email = '';

        if ($request->isPost()) {
            $username = $request->post('username');
            $email = $request->post('email');
            $password = $request->post('password');
            $passwordConfirm = $request->post('password_confirm');

            $username = is_string($username) ? trim($username) : '';
            $email = is_string($email) ? trim($email) : '';
            $password = is_string($password) ? $password : '';
            $passwordConfirm = is_string($passwordConfirm)
                ? $passwordConfirm
                : '';
            if (!Csrf::isValid($request)) {
                $errors[] = 'Neplatná požiadavka.';
            }
            if (!preg_match('/\A[\p{L}0-9_ ]{3,50}\z/u', $username)) {
                $errors[] = 'Používateľské meno musí obsahovať
                3 až 50 písmen, číslic, medzier alebo podčiarkovníkov.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)
                || strlen($email) > 255) {
                $errors[] = 'Zadajte platnú e-mailovú adresu.';
            }
            if (strlen($password) < 8) {
                $errors[] = 'Heslo musí obsahovať minimálne 8 znakov.';
            }

            if (strlen($password) > 72
                || str_contains($password, "\0")) {
                $errors[] = 'Heslo má neplatnú dĺžku alebo obsah.';
            }

            if ($password !== $passwordConfirm) {
                $errors[] = 'Heslá sa nezhodujú.';
            }
            if (empty($errors)) {
                if (User::findByUsername($username) !== null) {
                    $errors[] = 'Používateľské meno už existuje.';
                }

                if (User::findByEmail($email) !== null) {
                    $errors[] = 'E-mailová adresa sa už používa.';
                }
            }
            if (empty($errors)) {
                $newUser = new User();

                $newUser->username = $username;
                $newUser->email = $email;
                $newUser->password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
                $newUser->role = 'user';
                $newUser->createdAt = date('Y-m-d H:i:s');

                try {
                    $newUser->save();

                    return $this->redirect(
                        $this->url('auth.login')
                    );
                } catch (\Exception $exception) {
                    $cause = $exception->getPrevious();

                    if ($cause instanceof \PDOException
                        && ($cause->errorInfo[1] ?? null) === 1062) {
                        $errors[] = 'Používateľské meno alebo e-mail
                už existuje.';
                    } else {
                        throw $exception;
                    }
                }
            }
        }

        return $this->html(compact(
            'errors', 'username', 'email'
        ));
    }

    /**
     * Logs out the current user.
     *
     * This action terminates the user's session and redirects them to a view. It effectively clears any authentication
     * tokens or session data associated with the user.
     *
     * @return ViewResponse The response object that renders the logout view.
     */
    public function logout(Request $request): Response
    {
        Csrf::verify($request);
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}
