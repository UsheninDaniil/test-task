<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class User extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'city',
    ];

    /**
     * @return HasMany
     */
    public function images(): HasMany
    {
        return $this->hasMany(UserImage::class);
    }

    /**
     * @param UploadedFile $file
     * @return void
     */
    public function saveImage(UploadedFile $file): void
    {
        $userImage = new UserImage([
            'image' => Str::uuid()->toString() . '.' . $file->extension(),
            'user_id' => $this->id
        ]);

        $file->storeAs("images/" . $this->id, $userImage->image, 'public');

        $userImage->save();
    }
}
