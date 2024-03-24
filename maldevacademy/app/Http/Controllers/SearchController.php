<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use App\Models\Tag;
use App\Models\Snippet;
use App\Models\Subscription;

class SearchController extends Controller
{

    // Custom checkSubscriptionStatus required
    // Do not use check.subscription middleware
    private function checkSubscriptionStatus() {
        if (auth()->check()) {
            $user = auth()->user();
            $today = now()->toDateTimeString();
        
            $subscription = Subscription::where('user_id', $user->id)
                            ->where('subscription_expiry_date', '>', $today)
                            ->orderBy('created_at', 'desc')
                            ->first();
        
            return $subscription ? true : false;
        }
        
        // User is not authenticated, assume they are not subscribed
        return false;
    }
    

    private function sortingFunction($queryBuilder, $sortBy)
    {
        switch ($sortBy) {
            case 'mostStars':
                $queryBuilder->orderBy('stars_count', 'desc'); // Sort by newest first
                break;
    
            case 'newest':
                $queryBuilder->orderBy('created_at', 'desc'); // Sort by newest first
                break;
    
            case 'oldest':
                $queryBuilder->orderBy('created_at', 'asc'); // Sort by oldest first
                break;
    
            default:
                // Default sorting logic (In this case its Best Match)
                break;
        }
    
        return $queryBuilder;
    }

    private function searchCode($sanitizedQuery, $perPage = 10, $page = 1, $sortBy = 'default')
    {
        $codeSearchQuery = Snippet::query()
                                    ->whereRaw("MATCH(code) AGAINST(? IN BOOLEAN MODE)", [$sanitizedQuery]);
        
        $codeSearchQuery = $this->sortingFunction($codeSearchQuery, $sortBy);
    
        $totalCount = $codeSearchQuery->count();
        $paginatedResults = $codeSearchQuery->paginate($perPage, ['*'], 'page', $page);
    
        return [
            'totalCount' => $totalCount,
            'results' => $paginatedResults
        ];
    }

    private function searchSnippets($sanitizedQuery, $perPage = 10, $page = 1, $sortBy = 'default')
    {
        // Define a list of common words to exclude from the search
        $commonWords = ['able', 'about', 'retrieve', 'check', 'current', 'checking', 'custom', 'ascii', '(ascii)', 'unicode', '(unicode)', 'above', 'abroad', 'according', 'accordingly', 'across', 'actually', 'adj', 'after', 'afterwards', 'again', 'against', 'ago', 'ahead', 'ain\'t', 'all', 'allow', 'allows', 'almost', 'alone', 'along', 'alongside', 'already', 'also', 'although', 'always', 'am', 'amid', 'amidst', 'among', 'amongst', 'an', 'and', 'another', 'any', 'anybody', 'anyhow', 'anyone', 'anything', 'anyway', 'anyways', 'anywhere', 'apart', 'appear', 'appreciate', 'appropriate', 'are', 'aren\'t', 'around', 'as', 'a\'s', 'aside', 'ask', 'asking', 'associated', 'at', 'available', 'away', 'awfully', 'back', 'backward', 'backwards', 'be', 'became', 'because', 'become', 'becomes', 'becoming', 'been', 'before', 'beforehand', 'begin', 'behind', 'being', 'believe', 'below', 'beside', 'besides', 'best', 'better', 'between', 'beyond', 'both', 'brief', 'but', 'by', 'came', 'can', 'cannot', 'cant', 'can\'t', 'caption', 'cause', 'causes', 'certain', 'certainly', 'changes', 'clearly', 'c\'mon', 'co', 'co.', 'com', 'come', 'comes', 'concerning', 'consequently', 'consider', 'considering', 'contain', 'containing', 'contains', 'corresponding', 'could', 'couldn\'t', 'course', 'c\'s', 'currently', 'dare', 'daren\'t', 'definitely', 'described', 'despite', 'did', 'didn\'t', 'different', 'directly', 'do', 'does', 'doesn\'t', 'doing', 'done', 'don\'t', 'down', 'downwards', 'during', 'each', 'edu', 'eg', 'eight', 'eighty', 'either', 'else', 'elsewhere', 'end', 'ending', 'enough', 'entirely', 'especially', 'et', 'etc', 'even', 'ever', 'evermore', 'every', 'everybody', 'everyone', 'everything', 'everywhere', 'ex', 'exactly', 'example', 'except', 'fairly', 'far', 'farther', 'few', 'fewer', 'fifth', 'first', 'five', 'followed', 'following', 'follows', 'for', 'forever', 'former', 'formerly', 'forth', 'forward', 'found', 'four', 'from', 'further', 'furthermore', 'get', 'gets', 'getting', 'given', 'gives', 'go', 'goes', 'going', 'gone', 'got', 'gotten', 'greetings', 'had', 'hadn\'t', 'half', 'happens', 'hardly', 'has', 'hasn\'t', 'have', 'haven\'t', 'having', 'he', 'he\'d', 'he\'ll', 'hello', 'help', 'hence', 'her', 'here', 'hereafter', 'hereby', 'herein', 'here\'s', 'hereupon', 'hers', 'herself', 'he\'s', 'hi', 'him', 'himself', 'his', 'hither', 'hopefully', 'how', 'howbeit', 'however', 'hundred', 'i\'d', 'ie', 'if', 'ignored', 'i\'ll', 'i\'m', 'immediate', 'in', 'inasmuch', 'inc', 'inc.', 'indeed', 'indicate', 'indicated', 'indicates', 'inner', 'inside', 'insofar', 'instead', 'into', 'inward', 'is', 'isn\'t', 'it', 'it\'d', 'it\'ll', 'its', 'it\'s', 'itself', 'i\'ve', 'just', 'k', 'keep', 'keeps', 'kept', 'know', 'known', 'knows', 'last', 'lately', 'later', 'latter', 'latterly', 'least', 'less', 'lest', 'let', 'let\'s', 'like', 'liked', 'likely', 'likewise', 'little', 'look', 'looking', 'looks', 'low', 'lower', 'ltd', 'made', 'mainly', 'make', 'makes', 'many', 'may', 'maybe', 'mayn\'t', 'me', 'mean', 'meantime', 'meanwhile', 'merely', 'might', 'mightn\'t', 'mine', 'minus', 'miss', 'more', 'moreover', 'most', 'mostly', 'mr', 'mrs', 'much', 'must', 'mustn\'t', 'my', 'myself', 'name', 'namely', 'nd', 'near', 'nearly', 'necessary', 'need', 'needn\'t', 'needs', 'neither', 'never', 'neverf', 'neverless', 'nevertheless', 'new', 'next', 'nine', 'ninety', 'no', 'nobody', 'non', 'none', 'nonetheless', 'noone', 'no-one', 'nor', 'normally', 'not', 'nothing', 'notwithstanding', 'novel', 'now', 'nowhere', 'obviously', 'of', 'off', 'often', 'oh', 'ok', 'okay', 'old', 'on', 'once', 'one', 'ones', 'one\'s', 'only', 'onto', 'opposite', 'or', 'other', 'others', 'otherwise', 'ought', 'oughtn\'t', 'our', 'ours', 'ourselves', 'out', 'outside', 'over', 'overall', 'own', 'particular', 'particularly', 'past', 'per', 'perhaps', 'placed', 'please', 'plus', 'possible', 'presumably', 'probably', 'provided', 'provides', 'que', 'quite', 'qv', 'rather', 'rd', 're', 'really', 'reasonably', 'recent', 'recently', 'regarding', 'regardless', 'regards', 'relatively', 'respectively', 'right', 'round', 'said', 'same', 'saw', 'say', 'saying', 'says', 'second', 'secondly', 'see', 'seeing', 'seem', 'seemed', 'seeming', 'seems', 'seen', 'self', 'selves', 'sensible', 'sent', 'serious', 'seriously', 'seven', 'several', 'shall', 'shan\'t', 'she', 'she\'d', 'she\'ll', 'she\'s', 'should', 'shouldn\'t', 'since', 'six', 'so', 'some', 'somebody', 'someday', 'somehow', 'someone', 'something', 'sometime', 'sometimes', 'somewhat', 'somewhere', 'soon', 'sorry', 'specified', 'specify', 'specifying', 'still', 'sub', 'such', 'sup', 'sure', 'take', 'taken', 'taking', 'tell', 'tends', 'th', 'than', 'thank', 'thanks', 'thanx', 'that', 'that\'ll', 'thats', 'that\'s', 'that\'ve', 'the', 'their', 'theirs', 'them', 'themselves', 'then', 'thence', 'there', 'thereafter', 'thereby', 'there\'d', 'therefore', 'therein', 'there\'ll', 'there\'re', 'theres', 'there\'s', 'thereupon', 'there\'ve', 'these', 'they', 'they\'d', 'they\'ll', 'they\'re', 'they\'ve', 'thing', 'things', 'think', 'third', 'thirty', 'this', 'thorough', 'thoroughly', 'those', 'though', 'three', 'through', 'throughout', 'thru', 'thus', 'till', 'to', 'together', 'too', 'took', 'toward', 'towards', 'tried', 'tries', 'truly', 'try', 'trying', 't\'s', 'twice', 'two', 'un', 'under', 'underneath', 'undoing', 'unfortunately', 'unless', 'unlike', 'unlikely', 'until', 'unto', 'up', 'upon', 'upwards', 'us', 'use', 'used', 'useful', 'uses', 'using', 'usually', 'v', 'value', 'various', 'versus', 'very', 'via', 'viz', 'vs', 'want', 'wants', 'was', 'wasn\'t', 'way', 'we', 'we\'d', 'welcome', 'well', 'we\'ll', 'went', 'were', 'we\'re', 'weren\'t', 'we\'ve', 'what', 'whatever', 'what\'ll', 'what\'s', 'what\'ve', 'when', 'whence', 'whenever', 'where', 'whereafter', 'whereas', 'whereby', 'wherein', 'where\'s', 'whereupon', 'wherever', 'whether', 'which', 'whichever', 'while', 'whilst', 'whither', 'who', 'who\'d', 'whoever', 'whole', 'who\'ll', 'whom', 'whomever', 'who\'s', 'whose', 'why', 'will', 'willing', 'wish', 'with', 'within', 'without', 'wonder', 'won\'t', 'would', 'wouldn\'t', 'yes', 'yet', 'you', 'you\'d', 'you\'ll', 'your', 'you\'re', 'yours', 'yourself', 'yourselves', 'you\'ve', 'zero', 'a', 'how\'s', 'i', 'when\'s', 'why\'s', 'b', 'c', 'd', 'e', 'f', 'g', 'h', 'j', 'l', 'm', 'n', 'o', 'p', 'q', 'r', 's', 't', 'u', 'uucp', 'w', 'x', 'y', 'z', 'I', 'www', 'amount', 'bill', 'bottom', 'call', 'computer', 'con', 'couldnt', 'cry', 'de', 'describe', 'detail', 'due', 'eleven', 'empty', 'fifteen', 'fifty', 'fill', 'find', 'fire', 'forty', 'front', 'full', 'give', 'hasnt', 'herse', 'himse', 'interest', 'itse”', 'mill', 'move', 'myse”', 'part', 'put', 'show', 'side', 'sincere', 'sixty', 'system', 'ten', 'thick', 'thin', 'top', 'twelve', 'twenty', 'abst', 'accordance', 'act', 'added', 'adopted', 'affected', 'affecting', 'affects', 'ah', 'announce', 'anymore', 'apparently', 'approximately', 'aren', 'arent', 'arise', 'auth', 'beginning', 'beginnings', 'begins', 'biol', 'briefly', 'ca', 'date', 'ed', 'effect', 'et-al', 'ff', 'fix', 'gave', 'giving', 'heres', 'hes', 'hid', 'home', 'id', 'im', 'immediately', 'importance', 'important', 'index', 'information', 'invention', 'itd', 'keys', 'kg', 'km', 'largely', 'lets', 'line', '\'ll', 'means', 'mg', 'million', 'ml', 'mug', 'na', 'nay', 'necessarily', 'nos', 'noted', 'obtain', 'obtained', 'omitted', 'ord', 'owing', 'page', 'pages', 'poorly', 'possibly', 'potentially', 'pp', 'predominantly', 'present', 'previously', 'primarily', 'promptly', 'proud', 'quickly', 'ran', 'readily', 'ref', 'refs', 'related', 'research', 'resulted', 'resulting', 'results', 'run', 'sec', 'section', 'shed', 'shes', 'showed', 'shown', 'showns', 'shows', 'significant', 'significantly', 'similar', 'similarly', 'slightly', 'somethan', 'specifically', 'state', 'states', 'stop', 'strongly', 'substantially', 'successfully', 'sufficiently', 'suggest', 'thered', 'thereof', 'therere', 'thereto', 'theyd', 'theyre', 'thou', 'thoughh', 'thousand', 'throug', 'til', 'tip', 'ts', 'ups', 'usefully', 'usefulness', '\'ve', 'vol', 'vols', 'wed', 'whats', 'wheres', 'whim', 'whod', 'whos', 'widely', 'words', 'world', 'youd', 'youre'];


        // Check if the query is wrapped in double quotes
        $isQuoted = preg_match('/^".+"$/', $sanitizedQuery);

        if (!$isQuoted) {
            // If the query is not wrapped in quotes, filter out the common words
            $queryWords = explode(' ', $sanitizedQuery);
            $filteredWords = array_filter($queryWords, function($word) use ($commonWords) {
                return !in_array(strtolower($word), $commonWords);
            });
            $filteredQuery = implode(' ', $filteredWords);
        } else {
            // If wrapped in quotes, use the query as is, keeping the common words
            $filteredQuery = $sanitizedQuery;
        }

        //         // Continue with the modified query
        // $codeSearchQuery = Snippet::query()
        //                             ->whereRaw("MATCH(title, description, keywords) AGAINST(? IN BOOLEAN MODE)", [$filteredQuery]);

        // Continue with the modified query
        $codeSearchQuery = Snippet::query()
                                    ->whereRaw("MATCH(title, description) AGAINST(? IN BOOLEAN MODE)", [$filteredQuery]);

        $codeSearchQuery = $this->sortingFunction($codeSearchQuery, $sortBy);

        $totalCount = $codeSearchQuery->count();
        $paginatedResults = $codeSearchQuery->paginate($perPage, ['*'], 'page', $page);

        return [
            'totalCount' => $totalCount,
            'results' => $paginatedResults
        ];
    }

    
    

    // Checks if the user has a subscription or not
    // Depending on the output, it shows search or blurred search
    public function searchChooser(Request $request){

        $isSubscriptionActive = $this->checkSubscriptionStatus();
        if($isSubscriptionActive){
            return $this->mainSearchFunction($request);
        } else{
            return $this->mainBlurredSearchFunction($request);
        }

    }

    private function findTagSuggestions($sanitizedQuery){

        // 1. Check if the query is wrapped in double quotes and strip them
        if (preg_match('/^"(.+)"$/', $sanitizedQuery, $matches)) {
            $sanitizedQuery = $matches[1];
        }

        // Get tag suggestions that do not exactly match the sanitized query
        $tagSuggestions = Tag::where('tag', 'LIKE',  '%' .  $sanitizedQuery . '%')
            ->where('tag', '!=', $sanitizedQuery) // Ensure suggestion is not the query itself
            ->distinct()
            ->take(8)
            ->pluck('tag');
    
        // Get title suggestions that are similar but not matching the sanitized query exactly
        $titleSuggestions = Snippet::where('title', 'LIKE', '%' . $sanitizedQuery . '%')
            ->where('title', '!=', $sanitizedQuery) // Ensure suggestion is not the query itself
            ->take(8)
            ->pluck('title');
    
        // Combine the suggestions, ensuring tag suggestions are first
        $combinedSuggestions = $tagSuggestions->merge($titleSuggestions);
    
        // Remove any duplicates
        $uniqueSuggestions = $combinedSuggestions->unique()->values();

        // If there's no unique suggestions, then query word by word
        if ($uniqueSuggestions->isEmpty()) {
            return $this->searchForIndividualWords($sanitizedQuery);
        }
        
        // Ensure we only return up to 8 suggestions
        return $uniqueSuggestions->shuffle()->take(8);
    }

    private function searchForIndividualWords($query) {
        // First, remove words that are explicitly not wanted (preceded by a '-' sign, ignoring spaces)
        $query = preg_replace('/\s*-\s*\w+/', '', $query);

        // Remove special characters and split by spaces
        $words = preg_split('/\s+/', preg_replace('/[^a-zA-Z0-9\s]/', ' ', $query));
    
        // Filter words to only include those longer than 3 characters
        $filteredWords = array_filter($words, function($word) {
            return strlen($word) > 3;
        });
    
        // Select only the first 3 words from the filtered list
        $selectedWords = array_slice($filteredWords, 0, 3);
    
        $wordSuggestions = collect();
    
        // Prepare queries for the selected words
        foreach ($selectedWords as $word) {
            $tagWordSuggestions = Tag::where('tag', 'LIKE', '%' . $word . '%')
                ->distinct()
                ->take(8)
                ->pluck('tag');
    
            $titleWordSuggestions = Snippet::where('title', 'LIKE', '%' . $word . '%')
                ->take(8)
                ->pluck('title');
    
            // Merge and collect suggestions for each word
            $wordSuggestions = $wordSuggestions->merge($tagWordSuggestions)->merge($titleWordSuggestions);
            // Early exit if enough suggestions are collected
            if ($wordSuggestions->count() >= 8) break;
        }

        $wordSuggestions = $wordSuggestions->reject(function ($suggestion) use ($query) {
            return strtolower($suggestion) === strtolower($query);
        });
    
        return $wordSuggestions->unique()->values()->shuffle()->take(8);
    }
    

    private function mainBlurredSearchFunction($request){
        $query = $request->input('q');

        // This cannot be called in the sanitize function
        if (strlen($query) > 85) {
            return redirect()->route('main')->with('error', 'Please enter a shorter query.');
        }

        // Check if 'q' is empty
        if (empty($query)) {
            return redirect()->route('main')->with('error', 'Please enter a search query.');
        }
    
        // Sanitize and validate the query
        [$isValid, $processedQuery] = $this->sanitizeAndValidateQuery($query);
        if (!$isValid) {
            // If validation failed, redirect with an error message
            return redirect()->route('main')->with('error', $processedQuery)->withInput();
        }
    
        // Determine if searching code or snippets
        $searchCodeFlag = $request->input('codeSearch') === "true";
    
        // Start measuring query time
        $start = microtime(true);

        try{
            // Perform the search
            $searchResults = $searchCodeFlag
                ? $this->searchCode($processedQuery, "10", "1", "default")
                : $this->searchSnippets($processedQuery, "10", "1", "default");
        } catch (\Exception $e) {
            return redirect()->route('main')->with('error', 'Please enter a valid query.');
        }

        // Stop measuring query time
        $end = microtime(true);
        $executionTime = number_format($end - $start, 3, '.', '');
    
        // Extract the results and the count
        $results = $searchResults['results'];
        $numOfResults = $searchResults['totalCount'];

        if($numOfResults > 100){
            return redirect()->route('main')->with('error', 'Too many results. Please refine your query.');
        }

        $tagSuggestions = $this->findTagSuggestions($query);

        // Return the search view for active subscriptions
        return view('blurredSearch', [
            'results' => $results,
            'numOfResults' => $numOfResults,
            'executionTime' => $executionTime,
            'searchQuery' => $query,
            'tagSuggestions' => $tagSuggestions
        ])->withHeaders([
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
    

    private function mainSearchFunction(Request $request)
    {
        $query = $request->input('q');

        // This cannot be called in the sanitize function
        if (strlen($query) > 70) {
            return redirect()->route('main')->with('error', 'Please enter a shorter query.');
        }

        // Check if 'q' is empty
        if (empty($query)) {
            return redirect()->route('main')->with('error', 'Please enter a search query.');
        }
    
        // Sanitize and validate the query
        [$isValid, $processedQuery] = $this->sanitizeAndValidateQuery($query);
        if (!$isValid) {
            // If validation failed, redirect with an error message
            return redirect()->route('main')->with('error', $processedQuery)->withInput();
        }
    
        // Define pagination parameters
        $perPage = 10;
        $page = $request->input('page', 1);
        $sortBy = $request->input('sortBy', 'default');
    
        // Determine if searching code or snippets
        $searchCodeFlag = $request->input('codeSearch') === "true";
    
        // Start measuring query time
        $start = microtime(true);

        try{
            // Perform the search
            $searchResults = $searchCodeFlag
                ? $this->searchCode($processedQuery, $perPage, $page, $sortBy)
                : $this->searchSnippets($processedQuery, $perPage, $page, $sortBy);
        } catch (\Exception $e) {
            return redirect()->route('main')->with('error', 'Please enter a valid query.');
        }
        // Stop measuring query time
        $end = microtime(true);
        $executionTime = number_format($end - $start, 3, '.', '');
    
        // Extract the results and the count
        $results = $searchResults['results'];
        $numOfResults = $searchResults['totalCount'];
        $lastPage = $results->lastPage(); // The maximum number of pages before it overexceeds 
    
        
        if ($numOfResults === 0 && $page > 1) { // Check if there's no results & $page is greater than 1
            return redirect()->route('main')->with('error', 'No results found.');
        }
        if ($page > $lastPage){ // Check if the requested page is beyond the last page
            return redirect()->route('main')->with('error', 'No results found.');
        }
        if($numOfResults > 100){
            return redirect()->route('main')->with('error', 'Too many results. Please refine your query.');
        }
        
        $tagSuggestions = $this->findTagSuggestions($query);

        // Return the search view for active subscriptions
        return view('search', [
            'results' => $results,
            'numOfResults' => $numOfResults,
            'executionTime' => $executionTime,
            'searchQuery' => $query,
            'tagSuggestions' => $tagSuggestions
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
    
        // Check if the length of the query is less than 3 characters
        if (strlen($query) < 3) {
            return [false, 'Please enter at least 3 characters.'];
        }
    
        // This deals with words like anti-analysis for example
        // Then replace all characters that are not letters, numbers, underscores, plus signs, dash signs, or double quotes with a space
        // Remove any - or + that come at the end of a word, even if there are multiple instances
        // Trim again to remove any white space that was casued from the sanitization
        $sanitizedQuery = preg_replace('/(?<=\w)-(?=\w)/', ' ', $query);
        $sanitizedQuery = preg_replace('/[^a-zA-Z0-9_+\-"* ]+/', ' ', $sanitizedQuery);
        $sanitizedQuery = preg_replace('/(\w)[\-\+]+(\s|$)/', '$1$2', $sanitizedQuery);
        $sanitizedQuery = trim($sanitizedQuery);

        // If a word has a wild card, make sure it's preceeded by 4 characters.
        if (preg_match_all('/(\*\s*\w+|\w+\s*\*)/', $sanitizedQuery, $matches)) {
            foreach ($matches[0] as $match) {
                // Directly check the match length without removing spaces
                $trimmedMatch = trim($match, " *"); // Trim only wildcards and spaces for accurate length check
                if (strlen($trimmedMatch) < 4) {
                    return [false, 'Words followed by a wildcard must be at least 4 characters long.'];
                }
            }
        }

        // This adjustment will ensure that any - or + at the end of words are removed from the query
        if (preg_match('/^[\s\-\+\*"]+$/', $sanitizedQuery)) {
            return [false, 'Please enter a valid query.'];
        }

        return [true, $sanitizedQuery];
    }
    
    

    public function searchSuggestions(Request $request){
        $query = $request->input('q');
    
        // Dash signs are allowed in the suggestions unlike the actual search function
        $sanitizedQuery = preg_replace('/[^\p{L}\p{N}_-]+/u', ' ', $query);
    
        // Remove leading spaces
        $sanitizedQuery = trim($sanitizedQuery);
    
        if (empty($sanitizedQuery)) {
            return response()->json([]);
        }
    
        // Perform a database query to get tag suggestions based on sanitized $query
        $tagSuggestions = Tag::where('tag', 'LIKE', $sanitizedQuery . '%')
        ->distinct('tag')
        ->take(8)
        ->pluck('tag'); // Assuming 'tag' is the field you want to suggest
    
        // Perform a database query to get title suggestions based on sanitized $query
        $titleSuggestions = Snippet::where('title', 'LIKE', '%' . $sanitizedQuery . '%')
        ->take(8)
        ->pluck('title');
    
        // Combine the two collections, ensuring tag suggestions are first
        $combinedSuggestions = $tagSuggestions->merge($titleSuggestions);
    
        // Remove any duplicates and take only the first 8
        $uniqueSuggestions = $combinedSuggestions->unique()->take(8);
    
        // Reset the keys to ensure a JSON array format
        $resetKeysSuggestions = $uniqueSuggestions->values();
    
        return response()->json($resetKeysSuggestions);
    }
    

    public function downloadExternalFile($folder, $file)
    {
        $isSubscriptionActive = $this->checkSubscriptionStatus();

        if ($isSubscriptionActive) {
            $filePath = storage_path("app/public/{$folder}/{$file}");
        
            if (File::exists($filePath)) {
                $content = File::get($filePath);
                $mimeType = File::mimeType($filePath);
        
                return Response::make($content, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="'.$file.'"'
                ]);
            }
        
            abort(404); // File not found
        } else {
            abort(403); // Subscription not active
        }
    }
    
}
