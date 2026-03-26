<?php

namespace App\Http\Controllers\Api\Job;

use App\Http\Controllers\Controller;
use App\Http\Requests\Job\StoreJobRequest;
use App\Http\Requests\Job\UpdateJobRequest;
use App\Http\Requests\Job\StoreJobSkillRequest;
use App\Http\Resources\Job\JobResource;
use App\Services\Job\JobService;
use App\Services\Job\JobSkillService;
use App\Services\Job\JobViewService;
use Illuminate\Http\JsonResponse;

class JobController extends Controller
{
    protected JobService $jobService;
    protected JobSkillService $skillService;
    protected JobViewService $viewService;

    public function __construct(
        JobService $jobService,
        JobSkillService $skillService,
        JobViewService $viewService
    ) {
        $this->jobService = $jobService;
        $this->skillService = $skillService;
        $this->viewService = $viewService;
    }

    // 🟦 عرض جميع الوظائف
    public function index()
    {
        $jobs = $this->jobService->list();
        return JobResource::collection($jobs);
    }

    // 🟦 إنشاء وظيفة جديدة
    public function store(StoreJobRequest $request)
    {
        $job = $this->jobService->create($request->validated());
        return new JobResource($job);
    }

    // 🟦 عرض وظيفة واحدة مع علاقاتها
    public function show($id)
    {
        $job = $this->jobService->find($id);
        // إضافة خدمة العرض (views) إذا أردت تسجيل المشاهدة
        $this->viewService->recordView($job);
        return new JobResource($job->load('skills'));
    }

    // 🟦 تحديث وظيفة
    public function update(UpdateJobRequest $request, $id)
    {
        $job = $this->jobService->find($id);
        $updated = $this->jobService->update($job, $request->validated());
        return new JobResource($updated);
    }

    // 🟦 حذف وظيفة
    public function destroy($id): JsonResponse
    {
        $job = $this->jobService->find($id);
        $this->jobService->delete($job);
        return response()->json(['message' => 'Job deleted successfully']);
    }

    // 🟦 إضافة مهارات للوظيفة
    public function addSkills(StoreJobSkillRequest $request, $id)
    {
        $job = $this->jobService->find($id);
        $this->skillService->syncSkills($job, $request->validated()['skills']);
        return new JobResource($job->load('skills'));
    }
}
