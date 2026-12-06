<?php

namespace App\Controllers;

use App\Security\Csrf;
use App\Models\Story;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\HttpException;
use Framework\Http\Responses\Response;
use Framework\DB\Connection;

class ModerationController extends BaseController
{
    public function authorize(
        Request $request,
        string $action
    ): bool
    {
        return $this->user->isLoggedIn()
            && (
                $this->user->isModerator()
                || $this->user->isAdmin()
            )
            && in_array($action, ['index', 'detail', 'decide'], true);
    }

    public function index(Request $request): Response
    {
        $stories = Story::getAll(
            whereClause: 'status = ?',
            whereParams: ['pending'],
            orderBy: 'created_at ASC, id ASC'
        );

        return $this->html(compact('stories'));
    }

    public function decide(Request $request): Response
    {
        Csrf::verify($request);

        $id = filter_var(
            $request->post('id'),
            FILTER_VALIDATE_INT
        );

        $decision = $request->post('decision');

        if ($id === false || $id <= 0
            || !in_array($decision, ['published', 'rejected'], true)) {
            throw new HttpException(400);
        }

        $story = Story::getOne($id);

        if ($story === null) {
            throw new HttpException(404);
        }

        if ($story->status !== 'pending') {
            throw new HttpException(409);
        }

        $reviewedVersion = $request->post('reviewed_version');

        $currentVersion = hash('sha256', serialize([
            $story->title,
            $story->content
        ]));

        if (!is_string($reviewedVersion)
            || !hash_equals($currentVersion, $reviewedVersion)) {
            throw new HttpException(409);
        }

        $stmt = Connection::getInstance()->prepare(
            "UPDATE stories
         SET status = ?
         WHERE id = ?
           AND status = 'pending'
           AND BINARY title = BINARY ?
           AND BINARY content = BINARY ?"
        );

        $stmt->execute([
            $decision,
            $id,
            $story->title,
            $story->content
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new HttpException(409);
        }

        return $this->redirect(
            $this->url('moderation.index')
        );
    }

    public function detail(Request $request): Response
    {
        $id = filter_var(
            $request->get('id'),
            FILTER_VALIDATE_INT
        );

        $story = is_int($id) && $id > 0
            ? Story::getOne($id)
            : null;

        if ($story === null) {
            throw new HttpException(404);
        }

        if ($story->status !== 'pending') {
            throw new HttpException(409);
        }

        return $this->html(compact(
            'story',
        ));
    }
}