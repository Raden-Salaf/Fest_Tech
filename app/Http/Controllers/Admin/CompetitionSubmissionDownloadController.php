<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompetitionSubmission;
use App\Models\CompetitionSubmissionAnswer;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompetitionSubmissionDownloadController extends Controller
{
    /**
     * Mengunduh file jawaban peserta secara privat.
     */
    public function download(
        CompetitionSubmission $submission,
        CompetitionSubmissionAnswer $answer
    ): StreamedResponse {
        // Pastikan jawaban benar-benar berasal dari pengumpulan ini.
        $belongsToSubmission = $answer->version()
            ->where('submission_id', $submission->id)
            ->exists();

        abort_unless($belongsToSubmission, 404);

        // Pastikan jawaban memiliki file dan file masih tersedia.
        abort_unless(
            filled($answer->stored_file_path) &&
            Storage::disk('local')->exists($answer->stored_file_path),
            404
        );

        // Gunakan nama file asli, tetapi hilangkan karakter yang berbahaya.
        $downloadName = basename(
            str_replace('\\', '/', $answer->original_file_name ?: 'file-karya')
        );

        $downloadName = preg_replace('/[\x00-\x1F\x7F"]/', '_', $downloadName);

        // File dikirim langsung dari private local storage.
        return Storage::disk('local')->download(
            $answer->stored_file_path,
            $downloadName
        );
    }
}
