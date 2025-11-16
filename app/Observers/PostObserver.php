<?php

namespace App\Observers;

use App\Models\Post;
use App\Jobs\SendPostPublishedNotification;

class PostObserver
{
    /**
     * Handle the Post "created" event.
     */
    public function created(Post $post): void
    {
        // Automatically set published_at when a post is created
        $post->published_at = now();
        $post->save();
        SendPostPublishedNotification::dispatch($post);
    }

    /**
     * Handle the Post "updated" event.
     */
    public function updated(Post $post): void
    {
        // Update the updated_at timestamp
        $post->updated_at = now();
        SendPostPublishedNotification::dispatch($post);
    }

    /**
     * Handle the Post "deleted" event.
     */
    public function deleted(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "restored" event.
     */
    public function restored(Post $post): void
    {
        //
    }

    /**
     * Handle the Post "force deleted" event.
     */
    public function forceDeleted(Post $post): void
    {
        //
    }
}
