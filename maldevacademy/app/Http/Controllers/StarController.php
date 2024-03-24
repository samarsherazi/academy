<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Snippet;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class StarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('check.subscription');
    }

    public function toggleStar(Request $request, $encryptedSnippetId)
    {
        try {
            // Decrypt the snippet ID
            $snippetId = Crypt::decryptString($encryptedSnippetId);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            // If the decryption fails, return an error response
            return response()->json(['error' => 'Invalid snippet ID.'], 400);
        }
    
        // Retrieve the snippet and the authenticated user
        $snippet = Snippet::findOrFail($snippetId);
        $user = $request->user();
    
        try {
            // Use a database transaction to avoid race conditions
            DB::transaction(function () use ($user, $snippet) {
                if ($user->starredSnippets()->where('snippet_id', $snippet->id)->exists()) {
                    // If the user has already starred the snippet, unstar it
                    $user->starredSnippets()->detach($snippet->id);
                    $snippet->decrement('stars_count');
                } else {
                    // Before starring a new snippet, check if the user has already starred 60 snippets
                    if ($user->starredSnippets()->count() >= 60) {
                        // If the user has already starred 60 snippets, throw an exception
                        throw new \Exception('You cannot star anymore snippets.');
                    }
                    // If the user has not starred the snippet, star it
                    $user->starredSnippets()->attach($snippet->id);
                    $snippet->increment('stars_count');
                }
            });
    
            // Check if the current user has starred the snippet after the toggle
            $userHasStarred = $user->starredSnippets()->where('snippet_id', $snippet->id)->exists();
    
            // Return the new star count and whether the user has starred the snippet
            return response()->json([
                'newStarCount' => $snippet->fresh()->stars_count,
                'userHasStarred' => $userHasStarred
            ]);
        } catch (\Exception $e) {
            // Catch any exceptions thrown within the transaction
            return response()->json(['error' => $e->getMessage()], 403);
        }
    }
    

    public function viewStarred(Request $request)
    {
        $user = Auth::user();
        $query = $request->input('q', '');
        $searchCode = $request->input('codeSearch', 'false') == 'true';

        // This cannot be called in the sanitize function
        if (strlen($query) > 85) {
            return redirect()->route('viewStarred')->with('error', 'Please enter a shorter query.');
        }
    
        // Sanitize and validate the query
        [$isValid, $error, $sanitizedQuery] = $this->sanitizeAndValidateQuery($query);

        // Get the total count of all starred snippets for the user
        $totalStarredSnippets = $user->starredSnippets()->count();
    
        // Start measuring query time
        $start = microtime(true);
    
        $starredSnippetsQuery = $user->starredSnippets();
    
        try{
            if ($isValid && !empty($sanitizedQuery)) {
                if ($searchCode) {
                    $starredSnippetsQuery->whereRaw("MATCH(code) AGAINST(? IN BOOLEAN MODE)", [$sanitizedQuery]);
                } else {
                    $starredSnippetsQuery->whereRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE)", [$sanitizedQuery]);
                    // $starredSnippetsQuery->whereRaw("MATCH(title, description, keywords) AGAINST(? IN BOOLEAN MODE)", [$sanitizedQuery]);
                }
            }

            // Get the total count before applying pagination
            $numOfResultsCount = $starredSnippetsQuery->count();
        } catch (\Exception $e) {
            return redirect()->route('viewStarred')->with('error', 'Please enter a valid query.');
        }
        
        // Apply pagination
        $perPage = 10;
        $page = $request->input('page', 1);
        $results = $starredSnippetsQuery->paginate($perPage, ['*'], 'page', $page);
        $lastPage = $results->lastPage();
        
        if ($page > $lastPage){ // Check if the requested page is beyond the last page
            abort(404);
        }
        
        // Stop measuring query time
        $end = microtime(true);
        $executionTime = number_format($end - $start, 3, '.', '');
        
        return view('starred', [
            'results' => $results,
            'numOfResults' => $numOfResultsCount,
            'totalStarredSnippets' => $totalStarredSnippets,
            'executionTime' => $executionTime,
            'searchQuery' => $query,
            'error' => $error
        ])->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
    


    private function sanitizeAndValidateQuery($query)
    {
        // Trim leading and trailing spaces
        $query = trim($query);
    
        // Check if the query is less than the minimum required length and not empty
        if (!empty($query) && strlen($query) < 3) {
            return [false, 'Please enter at least 3 characters.', $query];
        }

        $sanitizedQuery = preg_replace('/(?<=\w)-(?=\w)/', ' ', $query);
    
        // Additional sanitization for Full-Text Search
        // Remove or replace special characters that are not supported or can cause issues
        // $sanitizedQuery = preg_replace('/[^\p{L}\p{N}_]+/u', ' ', $sanitizedQuery);
        $sanitizedQuery = preg_replace('/[^a-zA-Z0-9_+\-"* ]+/', ' ', $sanitizedQuery);

        // Remove any - or + that come at the end of a word, even if there are multiple instances
        $sanitizedQuery = preg_replace('/(\w)[\-\+]+(\s|$)/', '$1$2', $sanitizedQuery);
        
        // Trim again to remove any white space that was casued from the sanitization
        $sanitizedQuery = trim($sanitizedQuery);

        // If a word has a wild card, make sure it's preceeded by 4 characters.
        if (preg_match_all('/(\*\s*\w+|\w+\s*\*)/', $sanitizedQuery, $matches)) {
            foreach ($matches[0] as $match) {
                // Directly check the match length without removing spaces
                $trimmedMatch = trim($match, " *"); // Trim only wildcards and spaces for accurate length check
                if (strlen($trimmedMatch) < 4) {
                    return [false, 'Words with a wildcard must be at least 4 characters.', $sanitizedQuery];
                }
            }
        }

        // This adjustment will ensure that any - or + at the end of words are removed from the query
        if (preg_match('/^[\s\-\+\*"]+$/', $sanitizedQuery)) {
            return [false, 'Please enter a valid query.', $sanitizedQuery];
        }
    
        return [true, '', $sanitizedQuery];
    }

}
