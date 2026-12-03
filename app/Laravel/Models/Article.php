<?php

namespace App\Laravel\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Article extends Model
{
    use SoftDeletes;
    /**
     * Enable soft delete in table
     * @var boolean
     */
    protected $softDelete = true;

    /**
     * The database table used by the model.
     *
     * @var string
     */
    protected $table = 'articles';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'title',
        'content',
        'image',
    ];

    /**
     * The attributes excluded from the model's JSON form.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that created within the model.
     *
     * @var array
     */
    protected $appends = [];

    // public function getDirectoryAttribute($value){
    //     return str_replace(env("AWS_S3_URL"),env("AWS_S3_CDN"),$value);
    // }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'featured_until' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo('App\Laravel\Models\User', 'user_id', 'id');
    }

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->filename)) {
            if (($this->source ?? 'file') === 'file' && !empty($this->path)) {
                return asset($this->path . '/resized/' . $this->filename);
            }

            if (!empty($this->directory)) {
                return rtrim($this->directory, '/') . '/resized/' . $this->filename;
            }
        }

        if (!empty($this->image)) {
            return asset($this->image);
        }

        return asset('assets/images/article-' . rand(1, 5) . '.jpg');
    }
}
