<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CreateNews;
use HTMLPurifier_Config;
use HTMLPurifier;
use Illuminate\Support\Facades\Validator;
class NewsController extends Controller
{
    private function decodeUnicodeEscapes(string $s): string
    {
        // convert \uXXXX to &#xXXXX; then decode entities
        $s = preg_replace_callback('/\\\\u([0-9a-fA-F]{4})/', function ($m) {
            return '&#x' . $m[1] . ';';
        }, $s);

        // decode HTML entities like &lt; &gt; &amp;
        return html_entity_decode($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
    private function sanitizeInput(string $input): string
    {
        // 1. Normalize unicode escapes & HTML entities
        $normalized = $this->decodeUnicodeEscapes($input);

        // 2. Configure HTMLPurifier (whitelist-only)
        $config = HTMLPurifier_Config::createDefault();

        // Allow only a small set of safe tags and a safe set of attributes
        $config->set('HTML.Allowed', 'p,b,strong,i,em,u,ul,ol,li,a[href|rel|target],br');
        // Force URI schemes
        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
            'mailto' => true,
        ]);
        
        $config->set('Attr.EnableID', false);

        $purifier = new HTMLPurifier($config);

        $clean = $purifier->purify($normalized);

        $clean = preg_replace('/(href|src)\s*=\s*([\'"]?)\s*(javascript|data):[^\'"\s>]+/i', '', $clean);

        return $clean;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(CreateNews::latest()->get(), 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'author_name' => 'required|string|max:255',
            'headline' => 'required|string|max:255|unique:create_news,headline',
            'description' => 'required|string'
        ]);

        if($validator->fails()){
            return response()->json($validator->errors(), 422);
        }

        $data = [
            'author_name' => $this->sanitizeInput($request->author_name),
            'headline' => $this->sanitizeInput($request->headline),
            'description' => $this->sanitizeInput($request->description),
        ];

        $news = CreateNews::create($data);
        return response()->json($news, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $news = CreateNews::findOrFail($id);
        return response()->json($news, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $news = CreateNews::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'author_name' => 'required|string|max:255',
            'headline' => 'required|string|max:255|unique:create_news,headline,' . $id,
            'description' => 'required|string'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $news->update([
            'author_name' => $this->sanitizeInput($request->author_name),
            'headline' => $this->sanitizeInput($request->headline),
            'description' => $this->sanitizeInput($request->description),
        ]);

        return response()->json($news, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $news = CreateNews::findOrFail($id);
        $news->delete();
        return response()->json(['message' => 'News deleted successfully'], 200);
    }
}
