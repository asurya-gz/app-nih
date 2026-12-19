<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use SoftDeletes;

    public const CATEGORIES = ['lpa' => 'LPA', 'bap' => 'BAP', 'proposal' => 'Proposal'];
    public const ACTIONS = ['view' => 'Lihat', 'upload' => 'Unggah', 'update' => 'Ubah', 'download' => 'Unduh'];
}
