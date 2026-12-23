<?php

namespace App\Models;

use App\Support\ImageStore;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Post extends Model
{
    use Sluggable;

    public const TYPES = ['Draft', 'Scheduled', 'Published'];

    /** La colonna image_path non ammette NULL: "null" significa senza immagine. */
    public const NO_IMAGE = 'null';

    protected $attributes = ['image_path' => self::NO_IMAGE];

    protected $fillable = [
        'slug', 'title', 'tag', 'description', 'image_path', 'type', 'published_at', 'user_id', 'category_id',
    ];

    protected $casts = ['user_id' => 'integer', 'category_id' => 'integer', 'published_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function sluggable(): array
    {
        return ['slug' => [
            'source' => 'title',
            // Un titolo di soli simboli darebbe un indirizzo vuoto; "create" è già una pagina.
            'method' => fn (string $title, string $separator) => Str::slug($title, $separator) ?: 'post',
            'reserved' => ['create'],
        ]];
    }

    /**
     * Post che tutti gli utenti possono leggere: i pubblicati e i programmati la cui data è passata.
     * Il controllo avviene in lettura, quindi non serve alcun cron.
     */
    public function scopeLive(Builder $query): void
    {
        $query->where(fn (Builder $query) => $query
            ->where('type', 'Published')
            ->orWhere(fn (Builder $query) => $query->where('type', 'Scheduled')->where('published_at', '<=', now())));
    }

    /** Programmati ancora in attesa, compresi quelli vecchi rimasti senza data. */
    public function scopePending(Builder $query): void
    {
        $query->where('type', 'Scheduled')
            ->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '>', now()));
    }

    /** Post pubblicati più quelli dell'utente, in qualsiasi stato. */
    public function scopeVisibleTo(Builder $query, User $user): void
    {
        $query->where(fn (Builder $query) => $query->live()->orWhere('user_id', $user->id));
    }

    public function isLive(): bool
    {
        return $this->type === 'Published'
            || ($this->type === 'Scheduled' && $this->published_at?->lte(now()) === true);
    }

    /** Stato effettivo: un programmato la cui data è passata è a tutti gli effetti pubblicato. */
    protected function status(): Attribute
    {
        return Attribute::get(fn () => $this->isLive() ? 'Published' : $this->type);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => $this->image_path === self::NO_IMAGE
            ? null
            : asset(ImageStore::DIRECTORY.'/'.rawurlencode($this->image_path)));
    }
}
