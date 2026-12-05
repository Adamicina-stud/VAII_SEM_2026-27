<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Story;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */

    public function index(Request $request): Response
    {
        $stories = Story::getAll(
            whereClause: 'status = ?',
            whereParams: ['published'],
            orderBy: 'created_at DESC, id DESC',
            limit: 3
        );

        // Najobľúbenejšie: priemer hodnotenia, pri zhode počet hodnotení,
        // potom novšie príbehy. Príbehy bez hodnotenia majú priemer 0.
        $topStories = Story::getAll(
            whereClause: 'status = ?',
            whereParams: ['published'],
            orderBy: 'COALESCE((SELECT AVG(r.score) FROM ratings r WHERE r.story_id = stories.id), 0) DESC, '
            . '(SELECT COUNT(*) FROM ratings r WHERE r.story_id = stories.id) DESC, '
            . 'created_at DESC, id DESC',
            limit: 3
        );

        return $this->html(compact('stories', 'topStories'));
    }



    public function create(Request $request): Response
    {
        return $this->html();
    }
}
