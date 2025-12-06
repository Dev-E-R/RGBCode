<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\File;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('file.{fileId}', function ($user, $fileId) {
    $file = File::find($fileId);
    
    if (!$file) {
        return false;
    }
    
    // Allow access if user is the owner or a collaborator
    return $file->user_id === $user->id || $file->collaborators->contains($user->id);
});
