<?php

namespace App\Http\Controllers;

use App\Exports\RecordsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\RecordRequest;
use App\Http\Requests\StatusRequest;
use App\Http\Resources\RecordResource;
use App\Models\Record;
use App\Services\Record\RecordService;
use Essa\APIToolKit\Api\ApiResponse;
use Maatwebsite\Excel\Facades\Excel;

class RecordController extends Controller
{
    use ApiResponse;

    protected RecordService $recordService;

    public function __construct(RecordService $recordService)
    {
        $this->recordService = $recordService;
    }

    public function index(StatusRequest $request)
    {
        $status = $request->query("status");

        $records = $this->recordService->getRecords($status);

        if ($records->total() === 0) {
            return $this->responseNotFound("No Record Found", "Not Found");
        }

        $records->load("surveyForm.questionnaires.sectionHeader",
            "surveyForm.chargings");

        return $this->responseSuccess(
            "Records retrieved successfully",
            RecordResource::collection($records)
        );
    }

    public function store(RecordRequest $request)
    {
        $data = $request->validated();
        $data["user_id"] = auth()->id();
        $data["date_taken"] = now();

        $record = $this->recordService->createRecord($data);

        $record = Record::with("surveyForm")->find($record->id);

        return $this->responseCreated(
            "Record created successfully",
            new RecordResource($record)
        );
    }

    public function export(RecordRequest $request)
    {
        $surveyFormId = $request->query("survey_form_id");

        return Excel::download(
            new RecordsExport($surveyFormId),
            "records.xlsx"
        );
    }
}
