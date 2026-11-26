<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
class PictureUrl extends Model
{
    use Searchable;
    protected $table = 'pictures_url';
    //Define que columnas pueden ser rellenadas
    //masivamenre
    protected $fillable = [
        'user_id',
        'picture_url',
        'title',
        'description'
    ];
    //
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function toSearchableArray(): array
    {
        $this->loadMissing('user:id,name');

        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_name' => $this->user?->name ?? '',
            'title' => $this->title,
            'description' => $this->description ?? '',
        ];
    }
}
