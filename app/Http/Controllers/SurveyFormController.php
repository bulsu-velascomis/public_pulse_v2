<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\DisplayRequest;
use App\Http\Requests\SubmitSurveyRequest;
use App\Http\Requests\SubmittedRequest;
use App\Http\Requests\SurveyFormRequest;
use App\Http\Resources\RecordResource;
use App\Http\Resources\SurveyFormResource;
use App\Models\Questionnaire;
use App\Models\Record;
use App\Models\SurveyForm;
use Essa\APIToolKit\Api\ApiResponse;
use Illuminate\Http\Request;

class SurveyFormController extends Controller
{
    use ApiResponse;

    public function index(DisplayRequest $request)
    {
        $user = $request->user();
        $status = $request->query("status");
        $pagination = $request->pagination;

        $query = SurveyForm::query();

        if ($user && !$user->hasRole("Admin")) {
            if (!$user->charging_id) {
                return $this->responseNotFound(
                    "No Survey Forms Found",
                    "Not Found"
                );
            }
            $query->whereHas("chargings", function ($q) use ($user) {
                $q->where("charging_id", $user->charging_id);
            });
        }

        $surveyForms = $query
            ->when($status === "inactive", function ($q) {
                $q->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        if ($surveyForms->isEmpty()) {
            return $this->responseNotFound(
                "No Survey Forms Found",
                "Not Found"
            );
        }

        if (!$pagination) {
            SurveyFormResource::collection($surveyForms);
        } else {
            $surveyForms = SurveyFormResource::collection($surveyForms);
        }

        return $this->responseSuccess(
            "Survey Forms retrieved successfully",
            $surveyForms
        );
    }

    public function store(SurveyFormRequest $request)
    {
        $data = $request->validated();

        $surveyForm = SurveyForm::create($data);

        if (isset($data["charging_ids"])) {
            $surveyForm->chargings()->sync($data["charging_ids"]);
        }

        if (isset($data["sections"])) {
            $questionnaireIds = [];
            foreach ($data["sections"] as $sectionIndex => $section) {
                $questions = $section["questions"];

                // Normalize questions to ensure each has attachment field
                $questions = collect($questions)
                    ->map(function ($question) {
                        if (!isset($question["attachment"])) {
                            $question["attachment"] = "none";
                        }
                        return $question;
                    })
                    ->toArray();

                $questionnaire = Questionnaire::create([
                    "section_header_id" => $section["section_header_id"],
                    "questions" => $questions,
                ]);
                $questionnaireIds[] = $questionnaire->id;
            }
            $surveyForm->questionnaires()->sync($questionnaireIds);
        }

        $surveyForm->load("questionnaires.sectionHeader", "chargings");

        return $this->responseCreated(
            "Survey form created successfully",
            new SurveyFormResource($surveyForm)
        );
    }

    public function update(SurveyFormRequest $request, int $id)
    {
        $surveyForm = SurveyForm::withTrashed()->find($id);

        if (!$surveyForm) {
            return $this->responseNotFound(
                "Survey Form not found",
                "Not Found"
            );
        }

        $data = $request->validated();

        $surveyForm->update($data);

        if (isset($data["charging_ids"])) {
            $surveyForm->chargings()->sync($data["charging_ids"]);
        }

        if (isset($data["sections"])) {
            $questionnaireIds = [];
            foreach ($data["sections"] as $sectionIndex => $section) {
                $questions = $section["questions"];

                $questions = collect($questions)
                    ->map(function ($question) {
                        if (!isset($question["attachment"])) {
                            $question["attachment"] = "none";
                        }
                        return $question;
                    })
                    ->toArray();

                $questionnaire = Questionnaire::create([
                    "section_header_id" => $section["section_header_id"],
                    "questions" => $questions,
                ]);
                $questionnaireIds[] = $questionnaire->id;
            }
            $surveyForm->questionnaires()->sync($questionnaireIds);
        }

        $surveyForm->load("questionnaires.sectionHeader", "chargings");

        return $this->responseSuccess(
            "Survey form updated successfully",
            new SurveyFormResource($surveyForm)
        );
    }

    public function destroy(Request $request, int $id)
    {
        $surveyForm = SurveyForm::withTrashed()->find($id);

        if (!$surveyForm) {
            return $this->responseNotFound(
                "Survey Form not found",
                "Not Found"
            );
        }

        if ($surveyForm->trashed()) {
            $surveyForm->restore();
            $message = "Survey Form restored successfully";
        } else {
            $surveyForm->delete();
            $message = "Survey Form deleted successfully";
        }

        return $this->responseSuccess(
            $message,
            new SurveyFormResource($surveyForm)
        );
    }

    public function show(int $id)
    {
        $surveyForm = SurveyForm::withTrashed()->find($id);

        if (!$surveyForm) {
            return $this->responseNotFound(
                "Survey Form not found",
                "Not Found"
            );
        }

        $surveyForm->load("questionnaires.sectionHeader", "chargings");

        return $this->responseSuccess(
            "Survey form retrieved successfully",
            new SurveyFormResource($surveyForm)
        );
    }

    public function submitSurvey(SubmitSurveyRequest $request)
    {
        $user = $request->user();

        if (!$user) {
            return $this->responseUnAuthorized(
                "User must be authenticated",
                "Unauthorized"
            );
        } elseif ($user->role && $user->role->name === "Admin") {
            return $this->responseUnAuthorized(
                "Admin users cannot answer surveys",
                "Forbidden"
            );
        }

        $validated = $request->validated();

        if (isset($validated["answers"]) && is_array($validated["answers"])) {
            foreach ($validated["answers"] as $sectionIndex => &$section) {
                if (!isset($section["questions"])) {
                    continue;
                }
                foreach ($section["questions"] as $qIndex => &$question) {
                    $fileKey = "answers.{$sectionIndex}.questions.{$qIndex}.attachment";

                    if ($request->hasFile($fileKey)) {
                        $file = $request->file($fileKey);
                        if (is_array($file)) {
                            $file = reset($file);
                        }
                        if ($file && is_object($file)) {
                            $path = $file->store("survey_responses", "public");
                            if ($path) {
                                $question["attachment"] = $path;
                            }
                        }
                    }

                    if (!isset($question["attachment"])) {
                        $question["attachment"] = null;
                    }
                }
                unset($question);
            }
            unset($section);
        }

        $surveyForm = SurveyForm::join(
            "charging_survey_form",
            "survey_forms.id",
            "=",
            "charging_survey_form.survey_form_id"
        )
            ->where("charging_survey_form.charging_id", $user->charging_id)
            ->where("survey_forms.id", $validated["survey_form_id"])
            ->where(function ($query) {
                $query
                    ->where("date_start", "<=", now())
                    ->orWhereNull("date_start");
            })
            ->where(function ($query) {
                $query->where("date_end", ">=", now())->orWhereNull("date_end");
            })
            ->select("survey_forms.*")
            ->first();

        if (!$surveyForm) {
            return $this->responseUnprocessable(
                "Survey form is not accepting responses at this time",
                "Unprocessable"
            );
        }

        $existingRecord = Record::where(
            "survey_form_id",
            $validated["survey_form_id"]
        )
            ->where("user_id", $user->id)
            ->first();

        if ($existingRecord) {
            return $this->responseConflictError(
                "You have already submitted this survey",
                "Conflict"
            );
        }

        $record = Record::create([
            "survey_form_id" => $validated["survey_form_id"],
            "user_id" => $user->id,
            "answers" => $validated["answers"],
            "date_taken" => now(),
        ]);

        $record->load([
            "surveyForm.questionnaires.sectionHeader",
            "surveyForm.chargings",
        ]);

        return $this->responseCreated(
            "Survey submitted successfully",
            new RecordResource($record)
        );
    }

    public function submittedSurvey(SubmittedRequest $request)
    {
        $user = $request->user();

        if (!$user) {
            return $this->responseUnAuthorized(
                "User must be authenticated",
                "Unauthorized"
            );
        }

        $query = Record::with(
            "surveyForm.questionnaires.sectionHeader",
            "surveyForm.chargings"
        );

        if (!$user->hasRole("Admin")) {
            $query->where("user_id", $user->id);
        }

        $submittedSurveys = $query->get();

        if ($submittedSurveys->isEmpty()) {
            return $this->responseNotFound(
                "You have not submitted any surveys yet",
                "Not Found"
            );
        }

        return $this->responseSuccess(
            "Submitted surveys retrieved successfully",
            RecordResource::collection($submittedSurveys)
        );
        $submittedSurveys;
    }
}
