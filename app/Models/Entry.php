<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    use HasFactory;

    public const STYLES = [
        'titre1'   => 'Title 1',
        'titre2'   => 'Title 2',
        'titre3'   => 'Title 3',
        'citation' => 'Quote',
        'body'     => 'Body',
    ];

    public $timestamps = false;
    protected $fillable = ['login', 'title', 'content', 'image'];

    public function getBlocksAttribute(): array
    {
        $data = json_decode($this->content, true);

        if (is_array($data) && isset($data[0]['style'])) {
            return $data;
        }
        return [['style' => 'body', 'text' => (string) $this->content]];
    }
}