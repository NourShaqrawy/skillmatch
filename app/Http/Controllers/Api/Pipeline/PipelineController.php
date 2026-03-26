<?php

namespace App\Http\Controllers\Api\Pipeline;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pipeline\StorePipelineStageRequest;
use App\Http\Requests\Pipeline\UpdatePipelineStageRequest;
use App\Http\Resources\Pipeline\PipelineStageResource;
use App\Http\Resources\Pipeline\PipelineStageCollection;
use App\Services\Pipeline\PipelineService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PipelineController extends Controller
{
    protected PipelineService $pipelineService;

    public function __construct(PipelineService $pipelineService)
    {
        $this->pipelineService = $pipelineService;
    }

    public function index()
    {
        $stages = $this->pipelineService->list();
        return new PipelineStageCollection($stages);
    }

    public function store(StorePipelineStageRequest $request)
    {
        $stage = $this->pipelineService->create($request->validated());
        return new PipelineStageResource($stage);
    }

    public function show($id)
    {
        $stage = $this->pipelineService->find($id);
        return new PipelineStageResource($stage);
    }

    public function update(UpdatePipelineStageRequest $request, $id)
    {
        $stage = $this->pipelineService->find($id);
        $updated = $this->pipelineService->update($stage, $request->validated());
        return new PipelineStageResource($updated);
    }

    public function destroy($id): JsonResponse
    {
        $stage = $this->pipelineService->find($id);
        $this->pipelineService->delete($stage);
        return response()->json(['message' => 'Pipeline stage deleted successfully']);
    }

    // 🟦 إعادة ترتيب المراحل
 public function reorder(Request $request)
{
    // نتوقع أن يرسل المستخدم مصفوفة IDs بالترتيب الجديد
    $orderedIds = $request->input('order'); 
    // مثال: [3, 1, 2, 5, 4]

    $this->pipelineService->reorder($orderedIds);

    return response()->json(['message' => 'Pipeline stages reordered successfully']);
}

}
