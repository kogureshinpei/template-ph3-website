<?php
// app/Models/Quiz.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany; // 追加
use Illuminate\Database\Eloquent\SoftDeletes; // 追加week39


class Quiz extends Model
{
    use HasFactory, SoftDeletes; // 追加week39
    // 以下6行をコーディング
    protected $fillable = ['name'];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
