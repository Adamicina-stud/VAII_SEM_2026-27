<?php

namespace App\Controllers;

use App\Models\Story;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class StoryController extends BaseController
{
    public function index(Request $request): Response
    {
        $stories = Story::getAll(
            orderBy: 'created_at DESC, id DESC'
        );

        return $this->html(compact('stories'));
    }


    public function add(Request $request): Response
    {
        $story = new Story();

        return $this->html(compact('story'));
    }



    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        $id = (int)$request->post('id');

        if ($id > 0) {
            $story = Story::getOne($id);

            if ($story === null) {
                throw new \Framework\Http\HttpException(404);
            }
        } else {
            $story = new Story();
            $story->createdAt = date('Y-m-d H:i:s');
        }

        $story->setFromRequest($request);

        $story->title = trim($story->title);
        $story->author = trim($story->author);
        $story->content = trim($story->content);

        if ($story->title === '' ||
            $story->author === '' ||
            $story->content === '' ||
            mb_strlen($story->title) > 120 ||
            mb_strlen($story->author) > 100) {
            return $this->html([
                'story' => $story,
                'error' => 'Skontroluj povinné polia a ich dĺžku.'
            ], 'add');
        }

        $action = $request->post('story_action');

        $story->status = in_array(
            $action,
            ['draft', 'pending'],
            true
        ) ? $action : 'draft';

        $story->save();

        return $this->redirect($this->url('story.index', ['savedDraft' => $id]));
    }



    public function edit(Request $request): Response
    {
        $id = (int)$request->value('id');

        $story = Story::getOne($id);

        if ($story === null) {
            throw new \Framework\Http\HttpException(404);
        }

        return $this->html(compact('story'), 'add');
    }


    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        $id = (int)$request->post('id');
        $story = Story::getOne($id);

        if ($story === null) {
            throw new \Framework\Http\HttpException(404);
        }

        $story->delete();

        return $this->redirect($this->url('story.index'));
    }

    public function detail(Request $request): Response
    {
        $id = filter_var($request->get('id'), FILTER_VALIDATE_INT);
        $story = is_int($id) && $id > 0 ? Story::getOne($id) : null;
        if ($story === null) {
            throw new \Framework\Http\HttpException(404);
        }

        $ratings = $story->getRatings();
        $average = $ratings === [] ? null : array_sum(array_map(
                static fn(\App\Models\Rating $rating): int => $rating->score,
                $ratings
            )) / count($ratings);

        // Reláciu používame len na CSRF token a jednorazové chybové hlásenia.
        // Hodnotenia zatiaľ nie sú priradené používateľom.
        $session = $this->app->getSession();
        $csrfToken = $session->get('story_rating_csrf');
        if (!is_string($csrfToken) || $csrfToken === '') {
            $csrfToken = bin2hex(random_bytes(32));
            $session->set('story_rating_csrf', $csrfToken);
        }
        $ratingError = $session->get('story_rating_error');
        $session->remove('story_rating_error');

        return $this->html(compact('story', 'ratings', 'average', 'csrfToken', 'ratingError'));
    }
}
