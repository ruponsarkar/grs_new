<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\journal;
use App\Models\editor_data;
use App\Models\indexings;
use App\Models\volumes;
use App\Models\issue;
use App\Models\articles;
use App\Models\book;
use DB;

class JournalController extends Controller
{

    function journals(){
        $allJournals = journal::get()->where('active', 1);

        return view('journals', ['allJournals'=>$allJournals]);
    }


    function books(){
        $books = book::get()->where('active', 1);

        return view('book-list', ['books'=>$books]);
    }

 

    /**
     * Sidebar sections on the journal page. The key is the URL segment
     * (/journal-details/{slug}/{section}); the value is the tab id in the view.
     */
    const JOURNAL_SECTIONS = [
        'aims-scope'      => 'tab-aim',
        'current-issue'   => 'tab-current-issue',
        'editorial-board' => 'tab-board',
        'archives'        => 'tab-archives',
        'indexing'        => 'tab-indexing',
        'impact-factor'   => 'tab-impact',
        'certificates'    => 'tab-cert',
    ];

    function Journals_details(Request $request, $slug, $section = 'aims-scope'){

        if (!array_key_exists($section, self::JOURNAL_SECTIONS)) {
            abort(404);
        }

        $Journal_details = journal::select(['j_name','j_id','abbr_title','issn','frequency', 'subject', 'starting_year', 'format','language','chief_editor', 'publisher','country_of_origin', 'aim_and_scope', 'photo', 'slug'])
        ->where('slug', $slug)
        ->firstOrFail();

        $id = $Journal_details->j_id;

        $Chief_editors = editor_data::select(['image','name','university','details','profile'])
        ->where('type','=', 'chief')
        ->where('j_id', '=', $id)
        ->where('active', '=', 1)
        ->get();

        $ass_editors = editor_data::select(['image','name','university','details','profile'])
        ->where('type','=', 'ass')
        ->where('j_id', '=', $id)
        ->where('active', '=', 1)
        ->get();

        $indexing = indexings::select(['link','img'])
        ->where('j_id', '=', $id)
        ->get();

        $volume = volumes::select(['id', 'name'])
        ->where('j_id','=',$id)
        ->get();

        $currentIssue = DB::table('issues')
            ->join('volume', 'volume.id', '=', 'issues.v_id')
            ->where('volume.j_id', $id)
            ->where('issues.active', 1)
            ->orderBy('issues.id', 'desc')
            ->select('issues.id', 'issues.name', 'volume.id as volume_id', 'volume.name as volume_name')
            ->first();

        $impact = DB::table('impact')->where('j_id', $id)->where('isActive', 1)->get();
        $certificates = DB::table('certificates')->where('j_id', $id)->where('isActive', 1)->get();

        return view('journal-details', [
            'Journal_details' => $Journal_details,
            'Chief_editors' => $Chief_editors,
            'ass_editors' => $ass_editors,
            'indexing' => $indexing,
            'volume' => $volume,
            'currentIssue' => $currentIssue,
            'impact' => $impact,
            'certificates' => $certificates,
            'section' => $section,
            'sections' => self::JOURNAL_SECTIONS,
        ]);
    }

    /** Issues of one volume: /all_issues/{volumeId} */
    function allissuesList(Request $request, $id){

        $volume = volumes::select('id', 'j_id', 'name')->where('id', $id)->firstOrFail();

        $Journal_details = journal::where('j_id', $volume->j_id)->firstOrFail();

        $issues = issue::select(['name','id'])
        ->where('v_id','=', $volume->id)
        ->where('active', 1)
        ->get();

        $volumes = volumes::select(['id', 'name'])->where('j_id', $volume->j_id)->get();

        $indexed = indexings::where('j_id', $volume->j_id)->exists();

        return view('all_issues', [
            'Journal_details' => $Journal_details,
            'volume' => $volume,
            'volumes' => $volumes,
            'issues' => $issues,
            'indexed' => $indexed,
        ]);
    }

    /** Articles of one issue: /issues/{issueId} */
    function allIssues(Request $request, $id){

        $issue = issue::select('id', 'v_id', 'name')->where('id', $id)->firstOrFail();

        $volume = volumes::select('id', 'j_id', 'name')->where('id', $issue->v_id)->firstOrFail();

        $Journal_details = journal::where('j_id', $volume->j_id)->firstOrFail();

        $article = articles::select('id','name','aname','designation','doi','page','file','count', 'abstract', 'fileOriginalName', 'slug')
        ->where('i_id','=', $issue->id)
        ->where('v_id','=', $volume->id)
        ->where('status','=', 1)
        ->get();

        $otherIssues = issue::select(['name','id'])
        ->where('v_id', $volume->id)
        ->where('active', 1)
        ->get();

        $indexed = indexings::where('j_id', $volume->j_id)->exists();

        return view('issues', [
            'Journal_details' => $Journal_details,
            'volume' => $volume,
            'issue' => $issue,
            'otherIssues' => $otherIssues,
            'article' => $article,
            'indexed' => $indexed,
        ]);
    }

    /** Redirect to the newest active issue across the journals. */
    function currentIssue($slug = null)
    {
        $issueId = DB::table('issues')
            ->join('volume', 'volume.id', '=', 'issues.v_id')
            ->join('journals', 'journals.j_id', '=', 'volume.j_id')
            ->where('issues.active', 1)
            ->where('journals.active', 1)
            ->when($slug, function ($query) use ($slug) { $query->where('journals.slug', $slug); })
            ->orderBy('issues.id', 'desc')
            ->value('issues.id');

        if ($issueId) return redirect('issues/' . $issueId);
        return redirect($slug ? 'journal-details/' . $slug . '/archives' : 'journals');
    }

    function countDownload(Request $request){
        // echo $request->id;
        $preCount = articles::where('id','=',$request->id)->first('count');
        $article = articles::where('id','=', $request->id)->update([
            'count' => 1 + $preCount->count
            ]);
            return "Counted";
            // return redirect()->back();
    }

    function article($slug){
        // Fetched separately so same-named columns (id, name, slug, language…) don't overwrite each other
        $article = DB::table('article')->where('slug', $slug)->first();
        abort_if(!$article, 404);

        $issue   = DB::table('issues')->where('id', $article->i_id)->first();
        $volume  = $issue ? DB::table('volume')->where('id', $issue->v_id)->first() : null;
        $journal = $volume ? DB::table('journals')->where('j_id', $volume->j_id)->first() : null;
        abort_if(!$journal, 404);

        // Other articles in the same issue
        $related = DB::table('article')
            ->select('name', 'slug', 'aname')
            ->where('i_id', $article->i_id)
            ->where('status', 1)
            ->where('id', '!=', $article->id)
            ->orderBy('id')
            ->limit(5)
            ->get();

        $indexed = DB::table('indexing')->where('j_id', $journal->j_id)->exists();

        return view('viewArticle', compact('article', 'issue', 'volume', 'journal', 'related', 'indexed'));
    }
    





}
