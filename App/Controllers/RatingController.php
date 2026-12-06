<?php

namespace App\Controllers;

use App\Models\Rating;
use App\Models\Story;
use App\Security\Csrf;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RatingController extends BaseController
{
    public function index(Request $request): Response
    {
        $ratings = Rating::getAll(orderBy: 'id DESC');

        return $this->html(compact('ratings'));
    }

    /**
     * Vytvorí alebo aktualizuje hodnotenie
     * prihláseného používateľa.
     */
    public function saveInline(Request $request): Response
    {
        Csrf::verify($request);

        $session = $this->app->getSession();

        $storyId = filter_var($request->post('story_id'), FILTER_VALIDATE_INT);
        if (!is_int($storyId) || $storyId < 1 || Story::getOne($storyId) === null) {
            throw new HttpException(404);
        }

        $story = Story::getOne($storyId);

        if ($story->status !== 'published') {
            throw new HttpException(403);
        }

        $redirect = $this->url('story.detail', ['id' => $storyId]) . '#hodnotenie';
        $score = filter_var($request->post('score'), FILTER_VALIDATE_INT);
        if (!is_int($score) || $score < 1 || $score > 10) {
            $session->set('story_rating_error', 'Vyber celé číslo od 1 do 10.');
            return $this->redirect($redirect);
        }

        Rating::saveUserRating(
            $storyId,
            $this->user->getId(),
            $score
        );

        return $this->redirect($redirect);
    }

    public function delete(Request $request): Response
    {
        Csrf::verify($request);

        $rating = $this->getRatingOr404($request->post('id'));
        $rating->delete();
        return $this->redirect($this->url('rating.index'));
    }

    private function getRatingOr404(mixed $value): Rating
    {
        $id = filter_var($value, FILTER_VALIDATE_INT);
        $rating = $id && $id > 0 ? Rating::getOne($id) : null;
        if ($rating === null) {
            throw new HttpException(404);
        }
        return $rating;
    }

    public function authorize(
        Request $request,
        string $action
    ): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        return match ($action) {
            'saveInline' => true,
            'index', 'delete' => $this->user->isAdmin(),
            default => false
        };
    }
}
