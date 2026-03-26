<?php

namespace App\Http\Controllers\Api\Application;

use App\Http\Controllers\Controller;
use App\Http\Requests\Application\ApplyRequest;
use App\Http\Requests\Application\MoveStageRequest;
use App\Http\Requests\Application\ScheduleInterviewRequest;
use App\Http\Resources\Application\ApplicationResource;
use App\Services\Application\ApplicationService;
use App\Services\Application\ApplicationStatusService;
use App\Services\Application\InterviewService;
use Illuminate\Http\JsonResponse;

class ApplicationController extends Controller
{
    protected ApplicationService $applicationService;
    protected ApplicationStatusService $statusService;
    protected InterviewService $interviewService;

    public function __construct(
        ApplicationService $applicationService,
        ApplicationStatusService $statusService,
        InterviewService $interviewService
    ) {
        $this->applicationService = $applicationService;
        $this->statusService = $statusService;
        $this->interviewService = $interviewService;
    }

    // 🟦 تقديم طلب جديد
    public function apply(ApplyRequest $request)
    {
        $application = $this->applicationService->apply($request->validated());
        return new ApplicationResource($application);
    }

    // 🟦 عرض طلب واحد
    public function show($id)
    {
        $application = $this->applicationService->find($id);
        return new ApplicationResource($application->load(['status', 'interviews']));
    }

    // 🟦 نقل الطلب بين المراحل
    public function moveStage(MoveStageRequest $request, $id)
    {
        $application = $this->applicationService->find($id);
        $this->statusService->moveStage($application, $request->validated()['stage']);
        return new ApplicationResource($application->load('status'));
    }

    // 🟦 جدولة مقابلة
    public function scheduleInterview(ScheduleInterviewRequest $request, $id)
    {
        $application = $this->applicationService->find($id);
        $this->interviewService->schedule($application, $request->validated());
        return new ApplicationResource($application->load('interviews'));
    }

    // 🟦 حذف طلب
    public function destroy($id): JsonResponse
    {
        $application = $this->applicationService->find($id);
        $this->applicationService->delete($application);
        return response()->json(['message' => 'Application deleted successfully']);
    }
}
