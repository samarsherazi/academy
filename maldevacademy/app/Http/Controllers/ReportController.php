<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use App\Models\Report;

class ReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.subscription');
    }

    public function reportSnippet(Request $request){
        
        $encryptedSnippetId = $request->input('snippetId');

        try {
            // Decrypt the snippet ID
            $snippetId = Crypt::decryptString($encryptedSnippetId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // If the decryption fails, return an error response
            return response()->json(['error' => 'Invalid snippet ID.'], 400);
        }

        // Define validation rules
        $rules = [
            'reason' => 'required',
            'reportComments' => 'required|string|max:1000',
        ];

        // Validate the request data
        $validatedData = $request->validate($rules);
    
        $reportedComments = $request->input('reportComments');
        $selectedReason = $request->input('reason');
    
        // Determine the custom text for the selected reason
        switch ($selectedReason) {
            case 'reason1':
                $selectedReason = 'Description inaccuracy or error';
                break;
            case 'reason2':
                $selectedReason = 'Module inaccuracy or error';
                break;
            case 'reason3':
                $selectedReason = 'Usage inaccuracy or error';
                break;
            case 'reason4':
                $selectedReason = 'External file inaccuracy or error';
                break;
            case 'reason5':
                $selectedReason = 'Code inaccuracy or error';
                break;
            case 'reason6':
                $selectedReason = 'Other';
                break;
            default:
                $selectedReason = 'Other'; // Default to this
                break;
        }
    
        // Insert the report data into the database
        Report::create([
            'snippet_id' => $snippetId,
            'reason' => $selectedReason,
            'comments' => $reportedComments,
            'user_id' => Auth::id()
        ]);
    
        // Return a success response
        return response()->json(['message' => 'Report submitted successfully.'], 200);
    }
}
