<?php

namespace App\Http\Controllers;

use App\Models\Articles;
use Illuminate\Support\Str;
use App\Models\TrendingKeywords;
use App\Models\Vendors;
use App\Models\ArticleComments;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use Carbon\Carbon;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    public function AddNewArticleOld(Request $request, $id = null)
    {

        // if (!empty($id)) {
        //     $keywords = TrendingKeywords::where('id', $id)->first();
        // } else {
        //     $keywords = TrendingKeywords::where('status', '0')->inRandomOrder()->first();
        // }

        if (!empty($id)) {
            $keywords = TrendingKeywords::where('id', $id)
                ->where('created_at', '>=', Carbon::now()->subDays(2))
                ->first();
        } else {
            $keywords = TrendingKeywords::where('status', '0')
                ->where('created_at', '>=', Carbon::now()->subDays(2))
                ->inRandomOrder()
                ->first();
        }


        $data['model'] = 'gpt-3.5-turbo-instruct';
        $data['prompt'] = 'write 1000 word article   on "' . $keywords['keywords'] . '" in english also translate hong kong version of same article, humanize and make article doesnt look like AI written - but keep it formal like an online article';
        $data['temperature'] = 0;
        $data['max_tokens'] = 2000;
        $data['top_p'] = 1;
        $data['frequency_penalty'] = 0.5;
        $data['presence_penalty'] = 0;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/completions");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . env("OPEN_AI_KEY"),
            "content-type: application/json"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $server_output = curl_exec($ch);

        curl_close($ch);

        if (!empty($server_output)) {

            $responsedata = json_decode($server_output);
            $replacer =  array("'", "‘", "’");
            if ($keywords['type'] == 'affiliate') {
                $description = '<p></p>' . $keywords['link'] . '' . nl2br($responsedata->choices[0]->text) . '<br />' . $keywords['link'];
            } else {
                $description = '<p></p>' . nl2br($responsedata->choices[0]->text);
            }

            $article = new Articles;
            $article->category_id = $keywords['category_id'];
            $article->title = str_replace($replacer, "", $keywords['keywords']);
            $article->slug = Str::slug($keywords['keywords']);
            $article->short_description = strip_tags($this->generateMixedTitleFromArticle($description)); //$this->limit_text(str_replace($replacer, "", $description), 20);
            $article->description = str_replace($replacer, "", $description);

            $imagedata['prompt'] = $keywords['keywords'];
            $imagedata['n'] = 1;
            $imagedata['size'] = '1024x1024';

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.openai.com/v1/images/generations",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_ENCODING => "",
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($imagedata),

                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer " . env("OPEN_AI_KEY"),
                    "content-type: application/json"
                ],
            ]);

            $imageresponse = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if (!$err) {
                $imageresponsedata = json_decode($imageresponse);
                $url = $imageresponsedata->data[0]->url;
                $img = date('dmyhis') . '.jpg';
                file_put_contents('assets/uploads/media/' . $img, file_get_contents($imageresponsedata->data[0]->url));

                file_put_contents('../../img/articleimg/' . $img, file_get_contents($imageresponsedata->data[0]->url));

                $article->feature_img = $img;
            } else {
                $article->feature_img = "";
            }

            $article->save();

            $keywords->status = '1';
            $keywords->save();
        }

        return redirect()->route('Articles');
    }

    public function AddNewArticle(Request $request, $id = null)
    {
        
        // yaze api key AIzaSyB4LojHDsMtGVBGM1prRJFykbNF4QtSCI4
        
        //deepseek KEy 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
        $apiKey = env('GOOGLE_GENERATIVE_LANGUAGE_API_KEY', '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');

        // --- Step 1: Fetch Trending Keyword ---
        if (!empty($id)) {
            $keywords = TrendingKeywords::where('id', $id)
                ->where('created_at', '>=', Carbon::now()->subDays(2))
                ->first();
        } else {
            $keywords = TrendingKeywords::where('status', '0')
                ->where('keywords', '!=', '')
                ->where('created_at', '>=', Carbon::now()->subDays(2))
                ->inRandomOrder()
                ->first();
        }

        if (!$keywords) {
            return redirect()->route('Articles')->with('error', 'No trending keyword found for article generation.');
        }

        // --- Step 2: Generate Article Text using Gemini 2.5 Flash ---
        // Refined prompt to explicitly avoid conversational text and ensure markers with newlines
         $promptText = 'Generate two versions of a 1000-word formal online article about "' . $keywords['keywords'] . '". 
            FIRST VERSION: 
            - English language
            - Formal tone
            - Humanized to not appear AI-written
            - Structured with headings and paragraphs
            - Begin immediately with "ENGLISH ARTICLE:\n" followed by the content
            
            SECOND VERSION:
            - Hong Kong-specific translation/version
            - Same length and structure
            - Tailored for Hong Kong audience
            - Begin immediately after English version ends with "\nHONG KONG ARTICLE:\n" followed by the content
            
            STRICT REQUIREMENTS:
            1. Output ONLY these two articles back-to-back with the specified markers
            2. NO introductory text, conclusions, or explanations
            3. NO section separators like "---" or "==="
            4. NO disclaimers about being an AI
            5. NO conversational text like "Here is your article"
            6. The response must begin with "ENGLISH ARTICLE:\n" and contain "\nHONG KONG ARTICLE:\n" exactly as shown
            
            Example of required output format:
            ENGLISH ARTICLE:
            [English content here...]
            
            HONG KONG ARTICLE:
            [Hong Kong content here...]';
            
 
        try {
        //$apiKey = env('OPENROUTER_API_KEY'); // Make sure to set this in your .env
        
        $textResponse = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Authorization' => 'Bearer ' . $apiKey,
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'deepseek/deepseek-r1:free',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $promptText // Your prompt text
                ]
            ],
            'temperature' => 0.7, // Similar to Gemini's parameter
            'max_tokens' => 2000  // Similar to Gemini's maxOutputTokens
        ]);
    
        if (!$textResponse->successful()) {
            \Log::error('Deepseek API Request Failed: ' . $textResponse->body());
            return redirect()->route('Articles')->with('error', 'Failed to generate article text from Deepseek API.');
        }
    
        $deepseekData = $textResponse->json();
       // print_r( $deepseekData);
       // exit;
        //dd($deepseekData);
        $generatedText = $deepseekData['choices'][0]['message']['content'] ?? '';
    
        // Check for empty generated text immediately after extraction
        if (empty($generatedText)) {
            \Log::error('Deepseek API Response Empty: '.$apiKey. ' JSON ' . json_encode($deepseekData));
            return redirect()->route('Articles')->with('error', 'Deepseek API returned empty article content.');
        }
    
        // --- Parsing Logic for English and Hong Kong Articles ---
        $englishArticle = '';
        $hongKongArticle = '';
    
        // Split into two parts at the HK article marker
        $parts = explode("\nHONG KONG ARTICLE:\n", $generatedText, 2);
    
        if (count($parts) === 2) {
            // English part should be before the HONG KONG ARTICLE: marker
            $englishPart = $parts[0];
            if (Str::startsWith($englishPart, "ENGLISH ARTICLE:\n")) {
                $englishArticle = Str::after($englishPart, "ENGLISH ARTICLE:\n");
            } else {
                // Fallback if marker not exactly at start
                $englishArticle = $englishPart;
            }
    
            // Hong Kong part is the second part
            $hongKongArticle = $parts[1];
        } else {
            // If "HONG KONG ARTICLE:" marker not found, assume it's all English
            if (Str::startsWith($generatedText, "ENGLISH ARTICLE:\n")) {
                $englishArticle = Str::after($generatedText, "ENGLISH ARTICLE:\n");
            } else {
                $englishArticle = $generatedText;
            }
            \Log::warning('Could not separate English and Hong Kong articles based on markers. Storing full text as English.');
            $hongKongArticle = '';
        }
    
        // --- Prepare Article Content for Saving ---
        $replacer = array("'", "‘", "’");
        
        $finalDesc = $englishArticle . '<br/>' . $hongKongArticle ;
    
        $finalEnglishDescription = nl2br($finalDesc);
        
        
        
        
    
        if ($keywords['type'] == 'affiliate') {
            // Wrap the English article with affiliate links
            $finalEnglishDescription = '<p></p>' . $keywords['link'] . '' . $finalEnglishDescription . '<br />' . $keywords['link'];
        }
    
        $article = new Articles;
        $article->category_id = $keywords['category_id'];
        $article->title = str_replace($replacer, "", $keywords['keywords']);
        $article->slug = Str::slug($keywords['keywords']);
        $article->short_description = strip_tags($this->generateMixedTitleFromArticle($finalEnglishDescription));
        $article->description = str_replace($replacer, "", $finalEnglishDescription);
    
        // Uncomment if you want to store Hong Kong version
        // $article->hong_kong_description = str_replace($replacer, "", nl2br($hongKongArticle));
    
        $article->feature_img = "";

        
        $client = new Client();
        
        $imgPrompt = 'Generate an image for ' . $keywords['keywords'];
        $response = $client->post('https://api.imagerouter.io/v1/openai/images/generations', [
            'headers' => [
                'Authorization' => 'Bearer ca915238dfc6bdc1ac5047ba77d0bd127b57d60d6735482ebf5eb791d67783e2',
                'Content-Type'  => 'application/json',
            ],
            'json' => [
                'prompt' => $imgPrompt,
                'model'  => 'black-forest-labs/FLUX-1-schnell:free',
            ],
        ]);
        
        // Optional: Get the response as array
        $imgData = json_decode($response->getBody(), true);
        
        if (isset($imgData['data'][0]['url'])) {
            $url = $imgData['data'][0]['url'];
            $img = date('dmyhis') . '.png';
            file_put_contents('assets/uploads/media/' . $img, file_get_contents($url));

            file_put_contents('../../img/articleimg/' . $img, file_get_contents($url));

            $article->feature_img = $img;
        } else {
            $article->feature_img = "";
        }
        
        $article->save();
        
        $keywords->status = '1';
        $keywords->save();
        
    
    } catch (\Exception $e) {
        \Log::error('An error occurred in AddNewArticle: ' . $e->getMessage());
        return redirect()->route('Articles')->with('error', 'An unexpected error occurred during article generation.');
    }

        return redirect()->route('Articles')->with('success', 'Article generated and saved successfully!');
    }

    public function AddNewArticleAffiliateOld(Request $request, $id = null)
    {

        if (!empty($id)) {
            $keywords = Vendors::where('id', $id)->first();
        } else {
            $keywords = Vendors::where('status', '1')->inRandomOrder()->first();
        }

        $logs = json_decode($keywords['log']);

        $data['model'] = 'gpt-3.5-turbo-instruct';
        $data['prompt'] = 'write 500 word article on "' . $logs->title . '" "' . $logs->description . '" on category of "' . $keywords['category'] . '" in english also translate hong kong version of same article';
        $data['temperature'] = 0;
        $data['max_tokens'] = 1000;
        $data['top_p'] = 1;
        $data['frequency_penalty'] = 0.5;
        $data['presence_penalty'] = 0;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/completions");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . env("OPEN_AI_KEY"),
            "content-type: application/json"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $server_output = curl_exec($ch);

        curl_close($ch);


        $data['model'] = 'gpt-3.5-turbo-instruct';
        $data['prompt'] = 'write 6 to 7 word catchy link 3 different title  with explaination mark in last through which user click to buy but dont use word click here or buy now  on"' . $logs->title . '" "' . $logs->description . '" on category of "' . $keywords['category'] . '"';
        $data['temperature'] = 0;
        $data['max_tokens'] = 2000;
        $data['top_p'] = 1;
        $data['frequency_penalty'] = 0.5;
        $data['presence_penalty'] = 0;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/completions");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . env("OPEN_AI_KEY"),
            "content-type: application/json"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $server_output_title = curl_exec($ch);

        curl_close($ch);



        if (!empty($server_output)) {

            $responsedata = json_decode($server_output);
            $responsedata_title = json_decode($server_output_title);
            $titles_all = explode("!", $responsedata_title->choices[0]->text);

            $title_replace = array("1. ", '"', "2. ");
            $title_title = trim(str_replace($title_replace, "", $titles_all[0]));
            print_r($title_title);
            if (!empty(trim($titles_all[1]))) {
                $title_title2 = trim(str_replace($title_replace, "", $titles_all[1]));
            } else {
                $title_title2 = $title_title;
            }
            $replacer =  array("'", "‘", "’");

            $article = $responsedata->choices[0]->text;

            // Tokenize the article into words
            $words = str_word_count($article, 1);

            // Filter words with more than 8 characters
            $filteredWords = array_filter($words, function ($word) {
                return strlen($word) > 8;
            });

            // Calculate term frequency (TF) for filtered words
            $wordFrequency = array_count_values($filteredWords);

            // Calculate inverse document frequency (IDF) for each word
            $idf = [];
            $totalDocuments = 1; // If you have multiple documents, adjust this accordingly

            foreach ($wordFrequency as $word => $_) {
                $documentsContainingWord = substr_count($article, $word);
                $idf[$word] = log($totalDocuments / ($documentsContainingWord + 1));
            }

            // Calculate TF-IDF score for each word
            $tfidf = [];
            foreach ($wordFrequency as $word => $tf) {
                $tfidf[$word] = $tf * $idf[$word];
            }

            // Sort words by their TF-IDF score in descending order
            arsort($tfidf);

            // Extract the top 5 prominent words
            $prominentWords = array_slice(array_keys($tfidf), 0, 5);

            // Replace prominent words with links
            foreach ($prominentWords as $word) {
                $linkUrl = $keywords['link'];
                $pattern = '/\b' . preg_quote($word, '/') . '\b/i';
                $replacement = '<a target="_blank" href="' . $linkUrl . '">' . $word . '</a>';
                $article = preg_replace($pattern, $replacement, $article);
            }

            $responsedata->choices[0]->text = $article;

            echo  $description = '<p></p><a target="_blank" href="' . $keywords['link'] . '" class="aff_title" >' . $title_title . '</a>' . nl2br($responsedata->choices[0]->text) . '<p></p><a target="_blank" href="' . $keywords['link'] . '" class="aff_title" >' . $title_title2 . '</a>';


            $article = new Articles;
            $article->category_id = 34;
            $article->title = $title_title;
            $article->slug = Str::slug($keywords['category'] . "-" . date("Ymds"));
            //$article->short_description = $this->limit_text(str_replace($replacer, "", $responsedata->choices[0]->text), 20);
            $article->short_description = strip_tags($this->generateMixedTitleFromArticle($description)); //$this->limit_text(str_replace($replacer, "", $description), 20);
            $article->description = str_replace($replacer, "", $description);

            // $imagedata['prompt'] = $keywords['category'];
            $imagedata['prompt'] = 'generate catchy product image on' . $logs->description . '" on category of "' . $keywords['category'] . '"';
            $imagedata['n'] = 1;
            $imagedata['size'] = '1024x1024';

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => "https://api.openai.com/v1/images/generations",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_ENCODING => "",
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($imagedata),

                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer " . env("OPEN_AI_KEY"),
                    "content-type: application/json"
                ],
            ]);

            $imageresponse = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if (!$err) {
                $imageresponsedata = json_decode($imageresponse);



                $url = $imageresponsedata->data[0]->url;
                $img = date('dmyhis') . '.jpg';
                file_put_contents('assets/uploads/media/' . $img, file_get_contents($imageresponsedata->data[0]->url));

                file_put_contents('../../img/articleimg/' . $img, file_get_contents($imageresponsedata->data[0]->url));

                $article->feature_img = $img;
            } else {
                $article->feature_img = "";
            }

            $article->save();

            $keywords->status = '1';
            $keywords->save();
        }


        //return redirect()->route('Articles');
    }
    
    
    public function AddNewArticleAffiliate(Request $request, $id = null)
    {

        $apiKey = env('GOOGLE_GENERATIVE_LANGUAGE_API_KEY', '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');

        if (!empty($id)) {
            $keywords = Vendors::where('id', $id)->first();
        } else {
            $keywords = Vendors::where('status', '1')->inRandomOrder()->first();
        }

        $logs = json_decode($keywords['log']);

        $promptText = 'Generate a 500-word formal online article about "' . $logs->title . '" "' . $logs->description . '" on category of "' . $keywords['category'] . '".
        
            - Suggest Title
            - English language
            - Formal tone
            - Humanized to not appear AI-written
            - Structured with headings and paragraphs
            - Begin immediately with "ENGLISH ARTICLE:\n" followed by the content
        
            STRICT REQUIREMENTS:
            1. Output ONLY this article
            2. NO introductory text, conclusions, or explanations
            3. NO section separators like "---" or "==="
            4. NO disclaimers about being an AI
            5. NO conversational text like "Here is your article"
            6. The response must begin with "ENGLISH ARTICLE:\n" and contain exactly as shown
            
            Example of required output format:
            ARTICLE TITLE:
            [Title Here]
            
            ENGLISH ARTICLE:
            [English content here...]';

        
        
        try {
        
            $textResponse = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $apiKey,
            ])->post('https://openrouter.ai/api/v1/chat/completions', [
                'model' => 'deepseek/deepseek-r1:free',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $promptText // Your prompt text
                    ]
                ],
                'temperature' => 0.7, // Similar to Gemini's parameter
                'max_tokens' => 2000  // Similar to Gemini's maxOutputTokens
            ]);
        
            if (!$textResponse->successful()) {
                \Log::error('Deepseek API Request Failed: ' . $textResponse->body());
                return redirect()->route('Articles')->with('error', 'Failed to generate article text from Deepseek API.');
            }
        
            $deepseekData = $textResponse->json();
           
            $generatedText = $deepseekData['choices'][0]['message']['content'] ?? '';
        
            // Check for empty generated text immediately after extraction
            if (empty($generatedText)) {
                \Log::error('Deepseek API Response Empty: '.$apiKey. ' JSON ' . json_encode($deepseekData));
                return redirect()->route('Articles')->with('error', 'Deepseek API returned empty article content.');
            }
        
            // --- Parsing Logic for English and Hong Kong Articles ---
            
            preg_match(
                '/ARTICLE TITLE:\s*(.*?)\s*ENGLISH ARTICLE:\s*(.*)/s',
                $generatedText,
                $matches
            );
            
            $title = trim($matches[1] ?? '');
            $englishArticle = trim($matches[2] ?? '');
            
            $englishArticle = $generatedText;
        
            if (Str::startsWith($englishArticle, "ENGLISH ARTICLE:\n")) {
                $englishArticle = Str::after($englishArticle, "ENGLISH ARTICLE:\n");
            }
        
            $finalEnglishDescription = nl2br($englishArticle);
            
        
            $article = $finalEnglishDescription;

            // Tokenize the article into words
            $words = str_word_count($article, 1);
            
            

            // Filter words with more than 8 characters
            $filteredWords = array_filter($words, function ($word) {
                return strlen($word) > 8;
            });
            
            

            // Calculate term frequency (TF) for filtered words
            $wordFrequency = array_count_values($filteredWords);

            // Calculate inverse document frequency (IDF) for each word
            $idf = [];
            $totalDocuments = 1; // If you have multiple documents, adjust this accordingly

            foreach ($wordFrequency as $word => $_) {
                $documentsContainingWord = substr_count($article, $word);
                $idf[$word] = log($totalDocuments / ($documentsContainingWord + 1));
            }

            // Calculate TF-IDF score for each word
            $tfidf = [];
            foreach ($wordFrequency as $word => $tf) {
                $tfidf[$word] = $tf * $idf[$word];
            }
            
            

            // Sort words by their TF-IDF score in descending order
            arsort($tfidf);

            // Extract the top 5 prominent words
            $prominentWords = array_slice(array_keys($tfidf), 0, 5);

            // Replace prominent words with links
            foreach ($prominentWords as $word) {
                $linkUrl = $keywords['link'];
                $pattern = '/\b' . preg_quote($word, '/') . '\b/i';
                $replacement = '<a target="_blank" href="' . $linkUrl . '">' . $word . '</a>';
                $finalEnglishDescription = preg_replace($pattern, $replacement, $finalEnglishDescription);
            }
            

            $description = '<p></p><a target="_blank" href="' . $keywords['link'] . '" class="aff_title" >' . $title . '</a>' . $finalEnglishDescription . '<p></p><a target="_blank" href="' . $keywords['link'] . '" class="aff_title" >' . $title . '</a>';
            

            
            $replacer =  array("'", "‘", "’");
        
            $article = new Articles;
            $article->category_id = 34;
            $article->title = $title;
            $article->slug = Str::slug($keywords['category'] . "-" . date("Ymds"));
            $article->short_description = strip_tags($this->generateMixedTitleFromArticle($description));
            $article->description = str_replace($replacer, "", $description);
        
            $article->feature_img = "";
    
            
            $client = new Client();
            
            $imgPrompt = 'generate catchy product image on' . $logs->description . '" on category of "' . $keywords['category'] . '"';
    
            $response = $client->post('https://api.imagerouter.io/v1/openai/images/generations', [
                'headers' => [
                    'Authorization' => 'Bearer ca915238dfc6bdc1ac5047ba77d0bd127b57d60d6735482ebf5eb791d67783e2',
                    'Content-Type'  => 'application/json',
                ],
                'json' => [
                    'prompt' => $imgPrompt,
                    'model'  => 'black-forest-labs/FLUX-1-schnell:free',
                ],
            ]);
            
            // Optional: Get the response as array
            $imgData = json_decode($response->getBody(), true);
            
            if (isset($imgData['data'][0]['url'])) {
                $url = $imgData['data'][0]['url'];
                $img = date('dmyhis') . '.png';
                file_put_contents('assets/uploads/media/' . $img, file_get_contents($url));
    
                file_put_contents('../../img/articleimg/' . $img, file_get_contents($url));
    
                $article->feature_img = $img;
            } else {
                $article->feature_img = "";
            }
            
            $article->save();
            
            $keywords->status = '1';
            $keywords->save();
        
    
        } catch (\Exception $e) {
            \Log::error('An error occurred in AddNewArticle: ' . $e->getMessage());
            return redirect()->route('Articles')->with('error', 'An unexpected error occurred during article generation.');
        }
    
        return redirect()->route('Articles')->with('success', 'Article generated and saved successfully!');
        
    }

    public function AddNewComment(Request $request, $id = null)
    {

        $data_article = Articles::where('status', '1')->inRandomOrder()->first();



        $data['model'] = 'gpt-3.5-turbo-instruct';
        $question_answer = array("question", "answer", "comment");
        echo $data['prompt'] = 'write a forum short ' . $question_answer[rand(0, 2)] . ' on  "' . $data_article['title'] . '" of "' . rand(15, 30) . '" words';

        $data['temperature'] = 0;
        $data['max_tokens'] = 2000;
        $data['top_p'] = 1;
        $data['frequency_penalty'] = 0.5;
        $data['presence_penalty'] = 0;

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/completions");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . env("OPEN_AI_KEY"),
            "content-type: application/json"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $server_output = curl_exec($ch);

        curl_close($ch);

        if (!empty($server_output)) {

            $name_arr = array("Ethan Anderson", "Olivia Carter", "Jackson Martinez", "Ava Thompson", "Liam Rodriguez", "Sophia Davis", "Noah Lee", "Emma Johnson", "Lucas Williams", "Mia Brown", "Benjamin Taylor", "Isabella Harris", "Mason Jackson", "Charlotte White", "Elijah Garcia", "Amelia Martinez", "Alexander Robinson", "Harper Clark", "James Hall", "Evelyn Scott", "Samuel Wright", "Abigail Rodriguez", "Daniel Turner", "Sofia Adams", "William Martinez", "Scarlett Miller", "Logan Thomas", "Grace Hernandez", "Aiden Allen", "Riley Walker", "Oliver King", "Chloe Lewis", "Henry Young", "Aubrey Martinez", "Michael Brooks", "Harper Foster", "Elijah Rogers", "Lily Watson", "Ethan Price", "Madison Bennett", "Jacob Lee", "Zoey Carter", "Alexander Smith", "Lillian Evans", "Benjamin Green", "Avery Phillips", "Liam Harris", "Ella Perez", "William Turner", "Sophia Martinez", "Carter Wright", "Natalie Johnson", "Andrew Martinez", "Grace Thompson", "David Davis", "Lily Jackson", "Christopher Smith", "Victoria Harris", "Leo Miller", "Ava Taylor", "Owen Brown", "Audrey Clark", "Samuel Thomas", "Zoe Robinson", "Caleb Anderson", "Stella Martinez", "Isaac Williams", "Hannah Carter", "Julian Johnson", "Eleanor Davis", "Wyatt Rodriguez", "Lucy Lee", "Jayden Thompson", "Penelope Harris", "Gabriel Martinez", "Addison White", "Nathan Wright", "Scarlett Adams", "Levi Smith", "Elizabeth Clark", "Owen Hall", "Isabelle Scott", "Dylan Turner", "Madelyn Adams", "Gabriel Martin", "Aurora Miller", "Luke Rodriguez", "Hazel Thompson", "Eli Davis", "Layla Lee", "Andrew Harris", "Zoe Williams", "Christopher Smith", "Chloe Martinez", "Lincoln Jackson", "Stella Taylor", "Jack Davis", "Bella Johnson", "Caleb Martinez", "Emily Wright", "Winston Chan", "Michelle Wong", "Jackson Lee", "Karen Ng", "Alex Liu", "Emily Cheung", "Marcus Ho", "Fiona Yip", "Lucas Ng", "Chloe Ma", "Kevin Kwok", "Olivia Wong", "Ethan Leung", "Natalie Tsang", "Henry Chan", "Isabella Cheng", "Adrian Lo", "Bella Cheung", "Daniel Fung", "Emily Wong", "William Ng", "Sophia Yuen", "Vincent Ho", "Grace Lam", "Leo Wong", "Lily Cheung", "Aaron Chan", "Emma Li", "Max Au", "Zoe Kwok", "Andrew Wong", "Eva Chiu", "Michael Lai", "Mia Ho", "Justin Leung", "Mia Ng", "Samuel Tam", "Ava Chu", "David Yip", "Chloe Wong", "Ryan Chan", "Hannah Ng", "Ethan Leung", "Lily Ho", "Alex Cheung", "Grace Wong", "Aaron Yuen", "Emily Lam", "Jack Lee", "Olivia Lau", "Christopher Chan", "Isabella Wong", "Nicholas Cheung", "Sophia Lai", "Samuel Ho", "Ella Ng", "Matthew Yip", "Lily Chan", "Joshua Wong", "Emma Tsang", "Ryan Au", "Ava Chiu", "Nathan Ho", "Grace Leung", "Leo Ng", "Chloe Lam", "Daniel Chan", "Emily Wong", "Ethan Cheung", "Mia Yip", "Lucas Lee", "Charlotte Fung", "Jackson Ho", "Sophia Tam", "William Ng", "Zoe Liu", "Aiden Chan", "Lily Yuen", "Benjamin Au", "Olivia Cheung", "Alexander Wong", "Mia Ho", "Henry Yip", "Eva Chan", "David Wong", "Chloe Cheung", "Michael Au", "Emily Ho", "Christopher Tsang", "Lily Ng", "Matthew Lee", "Grace Cheung", "Samuel Chiu", "Isabella Ng", "Andrew Ho", "Sophia Yip", "Benjamin Chan", "Ava Wong", "Lucas Yuen", "Emma Ho");
            $responsedata = json_decode($server_output);
            $replacer =  array("'", "‘", "’");
            $comments_with_name = $responsedata->choices[0]->text;

            $comment_text = (str_replace('"', "", $comments_with_name));
            echo $name = $name_arr[rand(0, count($name_arr) - 1)];

            if ($comment_text != "" && $name != "") {
                $comment = new ArticleComments;
                $comment->category_id = $data_article['category_id'];
                $comment->comment_text = trim(str_replace($replacer, "", $comment_text));
                $comment->name = $name;
                $comment->title = str_replace($replacer, "", $data_article['title']);

                $comment->comment_status = '2';
                $comment->save();
            }
        }
    }

    function limit_text($text, $limit)
    {
        if (str_word_count($text, 0) > $limit) {
            $words = str_word_count($text, 2);
            $pos   = array_keys($words);
            $text  = substr($text, 0, $pos[$limit]) . '...';
        }
        return $text;
    }


    function generateMixedTitleFromArticle($articleContent)
    {
        // Extract the first English sentence
        $englishSentence = $this->extractFirstEnglishWords($articleContent);

        // Extract the first Chinese sentence
        $chineseSentence = $this->extractFirstChineseWords($articleContent);

        // Combine both with a separator
        $mixedTitle = $englishSentence . ' -- ' . $chineseSentence;

        return $mixedTitle;
    }

    // Function to extract the first English sentence from the article content
    function extractFirstEnglishWords($content, $wordCount = 15)
    {
        // Remove punctuation and split the content into words
        $words = preg_split('/[\s]+/', $content);

        // Extract the first X words (default is 10)
        $firstWords = array_slice($words, 0, $wordCount);

        // Join the words back into a string
        return implode(' ', $firstWords);
    }

    function extractFirstChineseWords($content, $wordCount = 25)
    {
        // Match Chinese characters and split them into an array of characters
        if (preg_match_all('/[\x{4e00}-\x{9fa5}]/u', $content, $matches)) {
            $chineseCharacters = $matches[0];

            // Extract the first X Chinese characters (default is 10)
            $firstChineseWords = array_slice($chineseCharacters, 0, $wordCount);

            // Join the characters back into a string
            return implode(' ', $firstChineseWords);
        }

        return '';
    }
}
