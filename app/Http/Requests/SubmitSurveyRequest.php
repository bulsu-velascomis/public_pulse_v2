<?php

namespace App\Http\Requests;

use App\Models\Questionnaire;
use Illuminate\Foundation\Http\FormRequest;

class SubmitSurveyRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "survey_form_id" => "required|exists:survey_forms,id",
            "answers" => "required|array|min:1",
            "answers.*.section_header_id" =>
                "required|exists:section_headers,id",
            "answers.*.questions" => "required|array",
            "answers.*.questions.*.question_number" => "required|integer",
            "answers.*.questions.*.answer" => "nullable",
            "answers.*.questions.*.attachment" => "nullable",
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (
                !isset($this->answers) ||
                !is_array($this->answers) ||
                empty($this->answers)
            ) {
                return;
            }

            $questionnaires = Questionnaire::whereIn(
                "section_header_id",
                collect($this->answers)
                    ->pluck("section_header_id")
                    ->filter()
            )
                ->get()
                ->keyBy("section_header_id");

            foreach ($this->answers as $sectionIndex => $section) {
                if (!isset($section["section_header_id"])) {
                    continue;
                }

                $questions =
                    $questionnaires->get($section["section_header_id"])
                        ?->questions ?? [];

                foreach ($section["questions"] ?? [] as $qIndex => $submitted) {
                    $definition = collect($questions)->firstWhere(
                        "number",
                        $submitted["question_number"]
                    );

                    $attachmentRequirement =
                        $definition["attachment"] ?? "none";

                    if (
                        $definition &&
                        !($definition["is_optional"] ?? false) &&
                        $attachmentRequirement === "none" &&
                        empty($submitted["answer"]) &&
                        $submitted["answer"] !== "0"
                    ) {
                        $validator
                            ->errors()
                            ->add(
                                "answers.{$sectionIndex}.questions.{$qIndex}.answer",
                                "This question is required."
                            );
                    }
                    $attachment = $submitted["attachment"] ?? null;

                    if (
                        $attachmentRequirement === "required" &&
                        empty($attachment)
                    ) {
                        $validator
                            ->errors()
                            ->add(
                                "answers.{$sectionIndex}.questions.{$qIndex}.attachment",
                                "File attachment is required for this question."
                            );
                    }

                    if (!empty($attachment) && is_object($attachment)) {
                        $fileKey = "answers.{$sectionIndex}.questions.{$qIndex}.attachment";
                        $file = $this->file($fileKey);

                        if ($file) {
                            if ($file->getSize() > 262144 * 1024) {
                                $validator
                                    ->errors()
                                    ->add(
                                        $fileKey,
                                        "File must not exceed 256 MB."
                                    );
                            }

                            $allowedMimes = [
                                "jpg",
                                "jpeg",
                                "png",
                                "pdf",
                                "doc",
                                "docx",
                            ];
                            $fileMime = $file->guessExtension();
                            if (!in_array($fileMime, $allowedMimes)) {
                                $validator
                                    ->errors()
                                    ->add(
                                        $fileKey,
                                        "File type must be jpg, jpeg, png, pdf, doc, or docx."
                                    );
                            }
                        }
                    }
                }
            }
        });
    }
}
