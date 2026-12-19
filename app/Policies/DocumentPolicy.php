<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user, string $category): bool
    {
        return $user->hasArchiveAccess($category, 'view');
    }

    public function create(User $user, string $category): bool
    {
        return $user->hasArchiveAccess($category, 'upload');
    }

    public function view(User $user, Document $document): bool
    {
        return $this->viewAny($user, $document->category);
    }

    public function update(User $user, Document $document): bool
    {
        return $this->view($user, $document)
            && $user->hasArchiveAccess($document->category, 'update')
            && ($user->role === 'admin' || $document->uploaded_by == $user->id);
    }

    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document) && $user->hasArchiveAccess($document->category, 'download');
    }

    public function delete(User $user, Document $document): bool
    {
        return $user->is_active && $user->role === 'admin';
    }

    public function restore(User $user, Document $document): bool
    {
        return $this->delete($user, $document);
    }
}
