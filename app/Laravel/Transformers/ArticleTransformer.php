<?php

namespace App\Laravel\Transformers;

use App\Laravel\Models\Article;
use League\Fractal\TransformerAbstract;

use App\Laravel\Traits\ResponseGenerator;

class ArticleTransformer extends TransformerAbstract
{
    use ResponseGenerator;

    public function transform(Article $article)
    {
        return [
            'author' => $article->user->first_name . ' ' . $article->user->last_name,
            'id' => $article->id ?: 0,
            'title' => $article->title ?: "",
            'content' => $article->content ?: "",
            'views' => $article->view ?: 0,
            'date_created' => $this->date_response($article->created_at),
            'is_featured' => $article->featured_until ? true : false,
            'date_modified' => $this->date_response($article->updated_at),
            'image' => $this->image_response($article->directory, $article->filename),
            'is_archived' => $article->trashed(),
            'archived_at' => $this->date_response($article->deleted_at),
        ];
    }
}
