<?php

namespace App\Http\Controllers\Api\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\StoreApplicantRequest;
use App\Http\Requests\Applicant\UpdateApplicantRequest;
use App\Http\Requests\Applicant\StoreApplicantSkillRequest;
use App\Http\Requests\Applicant\StoreApplicantNoteRequest;
use App\Http\Resources\Applicant\ApplicantResource;
use App\Services\Applicant\ApplicantService;
use App\Services\Applicant\ApplicantSkillService;
use App\Services\Applicant\ApplicantNoteService;
use Illuminate\Http\JsonResponse;

class ApplicantController extends Controller
{
    protected ApplicantService $applicantService;
    protected ApplicantSkillService $skillService;
    protected ApplicantNoteService $noteService;

    public function __construct(
        ApplicantService $applicantService,
        ApplicantSkillService $skillService,
        ApplicantNoteService $noteService
    ) {
        $this->applicantService = $applicantService;
        $this->skillService = $skillService;
        $this->noteService = $noteService;
    }

    public function index()
    {
        $applicants = $this->applicantService->list();
        return ApplicantResource::collection($applicants);
    }

    public function store(StoreApplicantRequest $request)
    {
        $applicant = $this->applicantService->create($request->validated());
        return new ApplicantResource($applicant);
    }

    public function show($id)
    {
        $applicant = $this->applicantService->find($id);
        return new ApplicantResource($applicant->load(['skills', 'notes', 'cv']));
    }

    public function update(UpdateApplicantRequest $request, $id)
    {
        $applicant = $this->applicantService->find($id);
        $updated = $this->applicantService->update($applicant, $request->validated());
        return new ApplicantResource($updated);
    }

    public function destroy($id): JsonResponse
    {
        $applicant = $this->applicantService->find($id);
        $this->applicantService->delete($applicant);
        return response()->json(['message' => 'Applicant deleted successfully']);
    }

    // 🟦 إضافة مهارات باستخدام ApplicantSkillService
    public function addSkills(StoreApplicantSkillRequest $request, $id)
    {
        $applicant = $this->applicantService->find($id);
        $this->skillService->addSkill($applicant, $request->validated()['skills']);
        return new ApplicantResource($applicant->load('skills'));
    }

    // 🟦 إضافة ملاحظة باستخدام ApplicantNoteService
    public function addNote(StoreApplicantNoteRequest $request, $id)
    {
        $applicant = $this->applicantService->find($id);
        $this->noteService->addNote($applicant, $request->validated());
        return new ApplicantResource($applicant->load('notes'));
    }
}
