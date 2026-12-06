<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Http\HttpException;
use Framework\DB\Connection;
use App\Security\Csrf;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Class AdminController
 *
 * This controller manages admin-related actions within the application.It extends the base controller functionality
 * provided by BaseController.
 *
 * @package App\Controllers
 */
class AdminController extends BaseController
{
    /**
     * Authorizes actions in this controller.
     *
     * This method checks if the user is logged in, allowing or denying access to specific actions based
     * on the authentication state.
     *
     * @param string $action The name of the action to authorize.
     * @return bool Returns true if the user is logged in; false otherwise.
     */
    public function authorize(
        Request $request,
        string $action
    ): bool
    {
        return $this->user->isLoggedIn()
            && $this->user->isAdmin()
            && in_array($action, ['index', 'changeRole'], true);
    }

    /**
     * Displays the index page of the admin panel.
     *
     * This action requires authorization. It returns an HTML response for the admin dashboard or main page.
     *
     * @return Response Returns a response object containing the rendered HTML.
     */
    public function index(Request $request): Response
    {
        $users = User::getAll(
            orderBy: 'id ASC'
        );

        return $this->html(compact('users', ));
    }

    public function changeRole(Request $request): Response
    {
        Csrf::verify($request);

        $id = filter_var(
            $request->post('id'),
            FILTER_VALIDATE_INT
        );

        $role = $request->post('role');

        if ($id === false || $id <= 0
            || !in_array($role, ['user', 'moderator', 'admin'], true)) {
            throw new HttpException(400);
        }

        if ($id === $this->user->getId()) {
            throw new HttpException(403);
        }

        $targetUser = User::getOne($id);

        if ($targetUser === null) {
            throw new HttpException(404);
        }

        $stmt = Connection::getInstance()->prepare(
            'UPDATE users SET role = ? WHERE id = ?'
        );

        $stmt->execute([$role, $id]);

        return $this->redirect($this->url('admin.index'));
    }
}
