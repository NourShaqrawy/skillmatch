<?php

namespace App\Http\Controllers\Api\Cv;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cv\UploadCvRequest;
use App\Http\Requests\Cv\ExtractCvSkillsRequest;
use App\Http\Requests\Cv\RewriteExperienceRequest;
use App\Http\Resources\Cv\CvResource;
use App\Services\Cv\CvService;
use App\Services\Cv\CvSkillService;
use App\Services\Cv\CvExperienceRewriteService;
use Illuminate\Http\JsonResponse;

class CvController extends Controller
{
    protected CvService $cvService;
    protected CvSkillService $skillService;
    protected CvExperienceRewriteService $rewriteService;

    public function __construct(
        CvService $cvService,
        CvSkillService $skillService,
        CvExperienceRewriteService $rewriteService
    ) {
        $this->cvService = $cvService;
        $this->skillService = $skillService;
        $this->rewriteService = $rewriteService;
    }

    // 🟦 رفع CV جديد
    public function store(UploadCvRequest $request)
    {
        $cv = $this->cvService->upload($request->validated());
        return new CvResource($cv);
    }

    // 🟦 عرض CV واحد مع علاقاته
    public function show($id)
    {
        $cv = $this->cvService->find($id);
        return new CvResource($cv->load(['skills', 'experienceRewrites']));
    }

    // 🟦 تحديث CV (باستخدام نفس UploadCvRequest)
    public function update(UploadCvRequest $request, $id)
    {
        $cv = $this->cvService->find($id);
        $updated = $this->cvService->update($cv, $request->validated());
        return new CvResource($updated);
    }

    // 🟦 حذف CV
    public function destroy($id): JsonResponse
    {
        $cv = $this->cvService->find($id);
        $this->cvService->delete($cv);
        return response()->json(['message' => 'CV deleted successfully']);
    }

    // 🟦 استخراج أو مزامنة المهارات من CV
    public function extractSkills(ExtractCvSkillsRequest $request, $id)
    {
        $cv = $this->cvService->find($id);
        $this->skillService->syncSkills($cv, $request->validated()['skills']);
        return new CvResource($cv->load('skills'));
    }

    // 🟦 إعادة صياغة خبرة
    public function rewriteExperience(RewriteExperienceRequest $request, $id)
    {
        $cv = $this->cvService->find($id);
        $this->rewriteService->rewrite($cv, $request->validated());
        return new CvResource($cv->load('experienceRewrites'));
    }
}
