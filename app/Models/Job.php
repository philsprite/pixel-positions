<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Tag;
use App\Models\Employer;
use Illuminate\Support\Str;

class Job extends Model
{
    /** @use HasFactory<\Database\Factories\JobFactory> */
    use HasFactory;

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function tag(string $name)
{
    $name = trim($name);
    if ($name === '') return;

    // Optional: normalisiere Groß/Kleinschreibung falls du das willst:
    // $name = mb_convert_case($name, MB_CASE_TITLE);

    $tag = Tag::firstOrCreate(['name' => $name]);


    // Verknüpfe ohne Duplikate
    $this->tags()->syncWithoutDetaching([$tag->id]);
}

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

}
