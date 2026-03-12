<?php

namespace App\Models;

use App\Models\SectionHeader;
use App\Filters\QuestionnaireFilter;
use Essa\APIToolKit\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Questionnaire extends Model
{
    use HasFactory, SoftDeletes, Filterable;

    protected string $default_filters = QuestionnaireFilter::class;

    protected $table = "questionnaires";

    protected $fillable = [
        "section_header_id",
        "questions",
        "description",
        "type",
    ];

    protected $casts = [
        "questions" => "array",
    ];

    public function sectionHeader()
    {
        return $this->belongsTo(SectionHeader::class, "section_header_id");
    }
}
