<?php

namespace App\Models;

use App\Support\ImageStore;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Gallery extends Model
{
    protected $table = 'gallery';

    protected $fillable = ['title', 'image_path', 'user_id'];

    protected $casts = ['user_id' => 'integer'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => asset(ImageStore::DIRECTORY.'/'.rawurlencode($this->image_path)));
    }
}
