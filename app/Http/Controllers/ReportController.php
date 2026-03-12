<?php

namespace App\Http\Controllers;

use App\Exports\ReportsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReportRequest;
use App\Http\Requests\StatusRequest;
use App\Http\Resources\ReportResource;
use App\Models\Record;
use App\Models\Report;
use App\Models\User;
use Essa\APIToolKit\Api\ApiResponse;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    use ApiResponse;

    public function index(StatusRequest $request)
    {
        $status = $request->query("status");
        $pagination = $request->pagination;
        $report = Report::with(["record.surveyForms"])
            ->when($status === "inactive", function ($query) {
                $query->onlyTrashed();
            })
            ->useFilters()
            ->dynamicPaginate();

        if ($report->isEmpty()) {
            return $this->responseNotFound("No Report Found", "Not Found");
        }

        if (!$pagination) {
            ReportResource::collection($report);
        } else {
            $report = ReportResource::collection($report);
        }
        $report->load(
            "record.surveyForms",
            "total_reponses",
            "total_employees",
            "percentage"
        );

        return $this->responseSuccess("Report retrieved successfully", $report);
    }

    public function store(ReportRequest $request)
    {
        $validated = $request->validated();

        $record = Record::with("user")->findOrFail($validated["record_id"]);

        $surveyFormId = $record->survey_form_id;
        $chargingId = $record->user->charging_id;

        $totalResponses = Record::where("survey_form_id", $surveyFormId)
            ->whereHas("user", function ($query) use ($chargingId) {
                $query->where("charging_id", $chargingId);
            })
            ->count();

        $totalEmployees = User::where("charging_id", $chargingId)->count();

        $percentage =
            $totalEmployees > 0
                ? round(($totalResponses / $totalEmployees) * 100, 2)
                : 0;

        $report = Report::create([
            "record_id" => $validated["record_id"],
            "total_reponses" => $totalResponses,
            "total_employees" => $totalEmployees,
            "percentage" => $percentage,
        ]);

        return $this->responseCreated(
            "Report created successfully",
            new ReportResource($report)
        );
    }

    public function export(ReportRequest $request)
    {
        $surveyFormId = $request->query("survey_form_id");

        return Excel::download(
            new ReportsExport($surveyFormId),
            "reports.xlsx"
        );
    }

    // public function update(ReportRequest $request, int $id)
    // {
    //     $report = Report::withTrashed()->find($id);

    //     if (! $report) {
    //         return $this->responseNotFound('Report not found', $report);
    //     }

    //     $report->update($request->validated());

    //     return $this->responseSuccess(
    //         'Report updated successfully',
    //         new ReportResource($report)
    //     );
    // }

    // public function destroy(int $id)
    // {
    //     $report = Report::withTrashed()->find($id);

    //     if (! $report) {
    //         return $this->responseNotFound('Report not found', $report);
    //     }

    //     if ($report->trashed()) {
    //         $report->restore();

    //         return $this->responseSuccess(
    //             'Report restored successfully',
    //             new ReportResource($report)
    //         );
    //     }

    //     $report->delete();

    //     return $this->responseSuccess(
    //         'Report deleted successfully',
    //         null
    //     );
    // }
}
