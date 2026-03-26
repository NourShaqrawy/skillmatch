<?php

namespace App\Services\Cv;

use App\Models\Cv;
use Illuminate\Support\Facades\Storage;

class CvService
{
    public function upload(array $data)
    {
        // رفع الملف
        $path = $data['file']->store('cvs', 'public');

        // إنشاء CV جديد
        return Cv::create([
            'applicant_id' => $data['applicant_id'],
            'file_path' => $path,
            'text_content' => $data['text_content'] ?? null,
        ]);
    }

    public function update(Cv $cv, array $data)
    {
        if (isset($data['file'])) {
            // حذف القديم
            Storage::disk('public')->delete($cv->file_path);

            // رفع الجديد
            $path = $data['file']->store('cvs', 'public');
            $cv->file_path = $path;
        }

        if (isset($data['text_content'])) {
            $cv->text_content = $data['text_content'];
        }

        $cv->save();
        return $cv;
    }

    public function delete(Cv $cv)
    {
        Storage::disk('public')->delete($cv->file_path);
        return $cv->delete();
    }

    public function find($id)
    {
        return Cv::findOrFail($id);
    }
}
