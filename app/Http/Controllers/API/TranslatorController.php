<?php

namespace App\Http\Controllers\API;
use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\translater;
use Illuminate\Support\Facades\Log;
class TranslatorController extends Controller
{
    protected $translationService;

    
    public function __construct(translater $translater)
    {
        \Log::info(["TranslatorController initialized", $translater]);
        $this->translationService = $translater;
    }

    public function translateContent()
        {
            // Example: translate a specific content
            $content = 'Hello, how are you?';  // This would be dynamic based on your database content

            $translatedContent = $this->translationService->translate($content);

            return response()->json([
                'translated' => $translatedContent
            ]);
        }
    public function translateAllContent1()
    {
        $allContent = DB::table('translations')->get();  // Get all key-value pairs or content

        foreach ($allContent as $content) {
            $content->pa = $this->translationService->translate($content->en);
            $content->save();
        }

        return response()->json(['message' => 'All content translated to Punjabi']);
    }
  public function translateAllContent()
    {
        // Get all English content (initially filled in the database)
        $allContent = DB::table('translations')->whereNotNull('en')->get();

        foreach ($allContent as $content) {
            // Translate each English content to Punjabi
            $translatedContent = $this->translationService->translate($content->en);

            if ($translatedContent) {
                // Update the Punjabi field (pa) with translated content
                DB::table('translations')
                    ->where('id', $content->id)
                    ->update(['pa' => $translatedContent, 'updated_at' => now()]);
            }
        }

        return response()->json(['message' => 'All content translated to Punjabi successfully']);
    }

    public function translateSingle($id)
{
    $record = DB::table('translations')->find($id);

    if (!$record) return response()->json(['message' => 'Record not found.'], 404);

    $translated = $this->translationService->translate($record->en);
    Log::info("Translated text: " . $translated);
    DB::table('translations')->where('id', $id)->update(['pa' => $translated]);

    return response()->json(['message' => 'Translated successfully', 'pa' => $translated]);
}

}
