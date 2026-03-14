<?php namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Tweet extends Model
{
    use HasFactory, SoftDeletes;

        protected $fillable = [
            'user_id',
            'content',
            'image',
            'parent_id', // Ensure this exists in the database
        ];

        protected $appends = [
            'image_url',
            'is_liked',
            'is_retweeted',
        ];

        protected $with = ['user'];

        protected $withCount = [
            'likes',
            'retweets',
            'comments'
        ];

        protected $casts = [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];

        public function user()
        {
            return $this->belongsTo(User::class);
        }

        public function likes()
        {
            return $this->hasMany(Like::class);
        }

        public function retweets()
        {
            return $this->hasMany(Retweet::class);
        }

        public function comments()
        {
            return $this->hasMany(Comment::class);
        }

        public function hashtags()
        {
            return $this->belongsToMany(Hashtag::class)->withTimestamps();
        }

        public function getImageUrlAttribute()
        {
            if (!$this->image) {
                return null;
            }
            return Storage::url('tweet-images/' . $this->image);
        }

        public function getIsLikedAttribute()
        {
            if (!auth()->check()) {
                return false;
            }
            return $this->likes()->where('user_id', auth()->id())->exists();
        }

        public function getIsRetweetedAttribute()
        {
            if (!auth()->check()) {
                return false;
            }
            return $this->retweets()->where('user_id', auth()->id())->exists();
        }

        public function extractHashtags()
        {
            preg_match_all('/#(\w+)/', $this->content, $matches);
            return $matches[1] ?? [];
        }

        public function getFormattedCreatedAtAttribute()
        {
            return $this->created_at->diffForHumans();
        }

        public function scopeWithMedia($query)
        {
            return $query->whereNotNull('image');
        }

        public function scopeFromFollowing($query)
        {
            if (auth()->check()) {
                return $query->whereIn('user_id', auth()->user()->following()->pluck('users.id'));
            }
            return $query;
        }

        protected static function boot()
        {
            parent::boot();

            static::creating(function ($tweet) {
                if (mb_strlen($tweet->content) > 280) {
                    throw new \Exception("Tweet content exceeds maximum length of 280 characters.");
                }
            });

            // Delete associated image only when permanently deleted
            static::forceDeleting(function ($tweet) {
                if ($tweet->image) {
                    Storage::delete('tweet-images/' . $tweet->image);
                }
            });
        }

        /**
         * A Tweet can be a reply to another tweet.
         */
        public function parent()
        {
            return $this->belongsTo(Tweet::class, 'parent_id');
        }

        /**
         * A Tweet can have many replies.
         */
        public function replies()
        {
            return $this->hasMany(Tweet::class, 'parent_id');
        }
    }
