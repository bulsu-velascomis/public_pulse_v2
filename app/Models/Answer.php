<?php

namespace App\Models;

use App\Filters\AnswerFilter;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Answer extends Model
{
    use HasFactory, Filterable, SoftDeletes;

    protected string $default_filters = AnswerFilter::class;

    protected $table = "answers";

    protected $fillable = ["answer"];

    // protected $casts = [
    //     "options" => "array",
    // ];

    // public function questionnaire()
    // {
    //     return $this->belongsTo(Questionnaire::class);
    // }
}
