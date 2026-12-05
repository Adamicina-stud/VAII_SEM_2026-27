<?php

namespace App\Controllers;

use App\Models\Rating;
use App\Models\Story;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class RatingController extends BaseController
{
    public function index(Request $request): Response
    {
        $ratings = Rating::getAll(orderBy: 'id DESC');

        $session = $this->app->getSession();

        $csrfToken = $session->get('rating_delete_csrf');

        if (!is_string($csrfToken) || $csrfToken === '') {
            $csrfToken = bin2hex(random_bytes(32));
            $session->set('rating_delete_csrf', $csrfToken);
        }

        return $this->html(compact('ratings', 'csrfToken'));
    }

    public function add(Request $request): Response
    {
        $rating = new Rating();
        if ($request->get('story_id') !== null) {
            $storyId = filter_var($request->get('story_id'), FILTER_VALIDATE_INT);
            if (!$storyId || $storyId < 1 || Story::getOne($storyId) === null) {
                throw new HttpException(404);
            }
            $rating->story_id = $storyId;
        }
        return $this->form($rating);
    }

    public function edit(Request $request): Response
    {
        return $this->form($this->getRatingOr404($request->get('id')));
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }
        $id = filter_var($request->post('id'), FILTER_VALIDATE_INT);
        if ($id === false || $id < 0) {
            throw new HttpException(400);
        }
        $rating = $id > 0 ? $this->getRatingOr404($id) : new Rating();
        $storyId = filter_var($request->post('story_id'), FILTER_VALIDATE_INT);
        $score = filter_var($request->post('score'), FILTER_VALIDATE_INT);
        $errors = [];
        if (!$storyId || $storyId < 1 || Story::getOne($storyId) === null) {
            $errors[] = 'Vyber existujúci príbeh.';
            $rating->story_id = 0;
        } else {
            $rating->story_id = $storyId;
        }
        if ($score === false || $score < 1 || $score > 10) {
            $errors[] = 'Hodnotenie musí byť celé číslo od 1 do 10.';
            $rating->score = 0;
        } else {
            $rating->score = $score;
        }
        if ($errors !== []) {
            return $this->form($rating, $errors);
        }
        $rating->save();
        return $this->redirect($this->url('story.detail', ['id' => $rating->story_id]) . '#hodnotenia');
    }

    /**
     * Vytvorí alebo aktualizuje hodnotenie
     * prihláseného používateľa.
     */
    public function saveInline(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $session = $this->app->getSession();
        $expectedToken = $session->get('story_rating_csrf');
        $submittedToken = $request->post('csrf_token');
        if (!is_string($expectedToken) || !is_string($submittedToken)
            || !hash_equals($expectedToken, $submittedToken)) {
            throw new HttpException(403);
        }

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
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $expectedToken = $this->app
            ->getSession()
            ->get('rating_delete_csrf');

        $submittedToken = $request->post('csrf_token');

        if (!is_string($expectedToken)
            || !is_string($submittedToken)
            || !hash_equals($expectedToken, $submittedToken)) {
            throw new HttpException(403);
        }

        $rating = $this->getRatingOr404($request->post('id'));
        $storyId = $rating->story_id;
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

    private function form(Rating $rating, array $errors = []): Response
    {
        $stories = Story::getAll(orderBy: 'title ASC, id ASC');
        return $this->html(compact('rating', 'stories', 'errors'), 'form');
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
