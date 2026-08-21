<?php
// app/Models/Question.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // 追加
use Illuminate\Database\Eloquent\Relations\HasMany; // 追加

class Question extends Model
{
    use HasFactory;
    // 以下12行をコーディング
    protected $fillable = ['image', 'text', 'supplement', 'quiz_id'];

    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }
}
