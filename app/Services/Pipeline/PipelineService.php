<?php

namespace App\Services\Pipeline;

use App\Models\PipelineStage;

class PipelineService
{
    public function list($filters = [])
    {
        return PipelineStage::query()
            ->when(isset($filters['company_id']), function ($q) use ($filters) {
                $q->where('company_id', $filters['company_id']);
            })
            ->orderBy('order')
            ->get();
    }

    public function create(array $data)
    {
        // إذا لم يتم تحديد order، نضعه في آخر مرحلة
        if (!isset($data['order'])) {
            $data['order'] = PipelineStage::max('order') + 1;
        }

        return PipelineStage::create($data);
    }

    public function update(PipelineStage $stage, array $data)
    {
        $stage->update($data);
        return $stage;
    }

    public function delete(PipelineStage $stage)
    {
        // عند حذف مرحلة، يجب إعادة ترتيب المراحل
        $deletedOrder = $stage->order;

        $stage->delete();

        PipelineStage::where('order', '>', $deletedOrder)
            ->decrement('order');

        return true;
    }

    public function reorder(array $orderedIds)
    {
        // orderedIds = [3, 1, 2, 5, 4]
        foreach ($orderedIds as $index => $id) {
            PipelineStage::where('id', $id)->update([
                'order' => $index + 1
            ]);
        }

        return true;
    }

    public function find($id)
    {
        return PipelineStage::findOrFail($id);
    }
}
