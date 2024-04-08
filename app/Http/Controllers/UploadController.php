<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Snippet;
use App\Models\Tag;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class UploadController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('custom.basic.auth');
    }

    public function ShowUploadForm(Request $request){

        // Ensures that only users with ID 1 or 2 can access this function
        if (!auth()->check() || !in_array(auth()->id(), [1, 2])) {
            abort(403, 'Unauthorized');
        }

        return view('upload.upload');
    }


    public function uploadSnippets(Request $request)
    { 
        // Ensures that only users with ID 1 or 2 can access this function
        if (!auth()->check() || !in_array(auth()->id(), [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $file = $request->file('csv_file');

        if ($file->getClientOriginalExtension() !== 'csv') {
            return back()->with('error', 'The file must be a CSV.');
        }

        $filename = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('uploads', $filename);
        $absolutePath = storage_path('app/'.$path);
    
        Excel::import(new SnippetsImport, $absolutePath);
        
        return back()->with('success', 'Snippets imported successfully.');
    }
}

class SnippetsImport implements ToModel, WithHeadingRow
{
    private function parseKeyValuePairs($string)
    {
        $pairs = explode('|', $string);
        $result = [];
        foreach ($pairs as $pair) {
            // Split the pair into key and value, then trim both to remove leading/trailing spaces
            list($key, $value) = array_map('trim', explode(':', $pair));
            $result[$key] = $value;
        }
        return $result;
    }

    public function model(array $row)
    {

        $snippet = new Snippet([
            'title'              => $row['title'],
            'description'        => $row['description'],
            'usage'              => $row['usage'],
            'modules'            => isset($row['modules']) ? $this->parseKeyValuePairs($row['modules']) : [],
            'external_files'     => isset($row['external_files']) ? explode('|', $row['external_files']) : [],
            'improvement_metric' => $row['improvement_metric'],
            'code'               => base64_decode($row['code']),
            'languages'          => isset($row['languages']) ? explode('|', $row['languages']) : [],
            'tags'               => isset($row['tags']) ? explode('|', $row['tags']) : [],
        ]);

        $snippet->save(); 

        // Handle the tags
        if (isset($row['tags'])) {
            $tags = explode('|', $row['tags']);
            foreach ($tags as $tagName) {
                $tag = new Tag([
                    'snippet_id' => $snippet->id,
                    'tag'        => $tagName
                ]);
                $tag->save(); // Save each tag to the database
            }
        }

        return $snippet;
    }
}