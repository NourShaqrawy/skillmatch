<?php

namespace App\Services\Applicant;

use App\Models\Applicant;

class ApplicantNoteService
{
    public function addNote(Applicant $applicant, array $data)
    {
        return $applicant->notes()->create($data);
    }

    public function deleteNote($note)
    {
        return $note->delete();
    }

    public function listNotes(Applicant $applicant)
    {
        return $applicant->notes()->latest()->get();
    }
}
