<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomeArticle;
use App\Models\articles;
use App\Models\journal;
use App\Models\visitor;
use App\Models\indexings;
use App\Models\home_asset;
use App\Models\manuscripts;
use App\Models\manuscript_status;
use DB;


class IndexController extends Controller
{
    //
    public function index(){
        $latestArticle = articles::where('status', 1)->limit(4)->orderBy("id", "desc")->get();
        $latestArticleThree = articles::where('status', 1)->limit(3)->orderBy("id", "desc")->get();
        $journals = journal::where('active', 1)->get();

        $indexings = indexings::where('active', 1)->get();
        

        //for counter section
        
        
        $v = new visitor;
        $v->count = 1;
        $v->ip_address = \Request::ip();
        $v->save();
        
        
         $countJournal = journal::count('j_id');
         $countArticle = articles::where('status', 1)->count('id') + 300;
         $countDownload = articles::sum('count');
         $countVisitor = visitor::sum('count');

        return view('index', ['latestArticle' => $latestArticle, 'latestArticleThree' => $latestArticleThree, 'journals'=>$journals, 
        'indexings'=>$indexings,
        'countJournal'=>$countJournal, 'countArticle'=>$countArticle, 'countDownload'=>$countDownload, 'countVisitor'=>$countVisitor]);
    }
   
    function search(Request $request)
    {
        // return $request->all();
        $query = $request->input('query');

        if (!$query) {
            return response()->json(['error' => 'Query parameter is required'], 400);
        }

        $results = manuscript_status::where('muuid', 'LIKE', "%{$query}%")->orderByDesc('id')->first(); // Adjust the field 'name' based on your model

        return response()->json($results);
    }
   

   function manuscript(){
        $journals = journal::get();
        return view('manuscript', ['journals'=>$journals]);
    }

    function viewmanuscript(Request $request , $id){
        $manuStatus = manuscript_status::where('muuid', $id)->orderBy('id')->get();
        abort_if($manuStatus->isEmpty(), 404);

        $getManufullDetails = manuscripts::where('muuid', $id)->firstOrFail();
        return view('view-manuscript', ['manudata'=>$manuStatus, 'getManufullDetails'=>$getManufullDetails]);
        // return redirect()->back();
    }
    
    
       function refund(){
        return view('refund');
    }

    

    function Peer(){
        return view('Peer');
    }

    function ethics(){
        return view('Ethics');
    }

    function about(){
        return view('about');
    }
    
    
    function contact(){
        return view('contact');
    }

    function authorGuidlines(){
        return $this->editablePolicyPage('author');
    }

    function submissionGuidelines(){
        return $this->editablePolicyPage('submission');
    }
    
    function editorsGuidlines(){
        return $this->editablePolicyPage('editor');
    }
    function reviewersGuidlines(){
        return $this->editablePolicyPage('reviewer');
    }
    
    
    function aboutUs(){
        return $this->editablePolicyPage('about');
    }
    function contactUs(){
        return $this->editablePolicyPage('contact');
    }
    function PublicationEthicsandMalpracticeStatement(){
        return $this->editablePolicyPage('PublicationEthicsandMalpracticeStatement');
    }
    function ManuscriptPreparationGuidelines(){
        return $this->editablePolicyPage('ManuscriptPreparationGuidelines');
    }
    function ResearchGuidelines(){
        return $this->editablePolicyPage('ResearchGuidelines');
    }
    function PeerReviewPolicy(){
        return $this->editablePolicyPage('PeerReviewPolicy');
    }
    function OpenAccessPolicy(){
        return $this->editablePolicyPage('OpenAccessPolicy');
    }
    function ProcessingFee(){
        return $this->editablePolicyPage('ProcessingFee');
    }
    function PrivacyPolicy(){
        return $this->editablePolicyPage('PrivacyPolicy');
    }

    public function editablePolicyPage($type)
    {
        $pages = \App\Http\Controllers\adminPanelController::pageTypes();
        abort_unless(isset($pages[$type]), 404);
        $data = DB::table('pages')->where('type', $type)->orderBy('id', 'desc')->first();
        return view('editable-policy-page', ['data' => $data, 'title' => $pages[$type][0]]);
    }



    function APAStyle(){
        return $this->editablePolicyPage('APAStyle');
    }
    function Writingagoodresearchpaper(){
        return $this->editablePolicyPage('Writingagoodresearchpaper');
    }
    function GoogleLanguageTranslator(){
        return $this->editablePolicyPage('GoogleLanguageTranslator');
    }
    
    
    


}
