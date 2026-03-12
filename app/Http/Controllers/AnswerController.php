<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Http\Controllers\Controller;
use App\Http\Requests\AnswerRequest;
use Essa\APIToolKit\Api\ApiResponse;
use App\Http\Requests\DisplayRequest;
use App\Http\Resources\AnswerResource;

class AnswerController extends Controller
{
    use ApiResponse;

    public function index(DisplayRequest $request)
    {
        $status = $request->query("status");
        $pagination = $request->query("pagination");

        $answers = Answer::when($status === "inactive", function ($query) {
            $query->onlyTrashed();
        })
            ->useFilters()
            ->dynamicPaginate();

        if ($answers->isEmpty()) {
            return $this->responseNotFound("No Answers Found", "Not Found");
        }

        if (!$pagination) {
            AnswerResource::collection($answers);
        } else {
            $answers = AnswerResource::collection($answers);
        }

        return $this->responseSuccess(
            "Answers retrieved successfully",
            $answers
        );
    }

    public function store(AnswerRequest $request)
    {
        $validated = $request->validated();

        $answer = Answer::create([
            "answer" => $validated["answer"],
        ]);

        return $this->responseCreated(
            "Answer created successfully",
            new AnswerResource($answer)
        );
    }

    public function update(AnswerRequest $request, $id)
    {
        $answer = Answer::withTrashed()->find($id);

        if (!$answer) {
            return $this->responseNotFound("Answer not found", "Not Found");
        }

        $answer->update($request->validated());

        return $this->responseSuccess(
            "Answer updated successfully",
            new AnswerResource($answer)
        );
    }

    public function destroy(int $id)
    {
        $answer = Answer::withTrashed()->find($id);

        if (!$answer) {
            return $this->responseNotFound("Answer not found", "Not Found");
        }

        $is_active = Answer::withTrashed()
            ->where("id", $id)
            ->first();

        if (!$is_active) {
            return $is_active;
        } elseif (!$is_active->deleted_at) {
            $is_active->delete();
            $message = "Answer deleted successfully";
        } else {
            $is_active->restore();
            $message = "Answer restored successfully";
        }

        return $this->responseSuccess($message, $answer);
    }
}
