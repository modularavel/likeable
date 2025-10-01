<?php

namespace Modularavel\Likeable\Http\Livewire;

use Illuminate\View\View;
use Livewire\Component;

class LikeButton extends Component
{
    public $model;
    public $modelId;
    public $modelType;
    public $showCount = true;
    public $showDislike = true;

    public $likesCount = 0;
    public $dislikesCount = 0;
    public $isLiked = false;
    public $isDisliked = false;

    protected $listeners = ['refreshLikes' => 'loadLikes'];

    public function mount($model = null, $modelId = null, $modelType = null, $showCount = true, $showDislike = true): void
    {
        if ($model) {
            $this->model = $model;
            $this->modelId = $model->id;
            $this->modelType = get_class($model);
        } else {
            $this->modelId = $modelId;
            $this->modelType = $modelType;
            $this->model = $this->modelType::find($this->modelId);
        }

        $this->showCount = $showCount;
        $this->showDislike = $showDislike;

        $this->loadLikes();
    }

    public function loadLikes(): void
    {
        if (!$this->model) {
            $this->model = $this->modelType::find($this->modelId);
        }

        $this->likesCount = $this->model->likesCount();
        $this->dislikesCount = $this->model->dislikesCount();
        $this->isLiked = $this->model->isLikedBy();
        $this->isDisliked = $this->model->isDislikedBy();
    }

    public function like(): void
    {
        $this->model->like();
        $this->loadLikes();
        $this->dispatch('likeToggled', $this->modelId, $this->modelType);
    }

    public function dislike(): void
    {
        $this->model->dislike();
        $this->loadLikes();
        $this->dispatch('dislikeToggled', $this->modelId, $this->modelType);
    }

    public function render(): View|string
    {
        return view('likeable::livewire.like-button');
    }
}
