<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\manuscripts;
use App\Models\journal;
use App\Models\indexings;
use App\Models\admins;
use App\Models\reviewer;
use App\Models\editor_data;
use App\Models\volumes;
use App\Models\issue;
use App\Models\articles;
use App\Models\book;
use App\Models\editor;
use App\Models\home_asset;
use App\Models\manuscript_status;
use App\Models\conference;
use Carbon;
use Illuminate\Support\Facades\Hash;
use DB;

class adminPanelController extends Controller
{
    //
    function login()
    {
        return view('adminpanel.login');
    }

    function adminIndex()
    {
        $HomeAssets = home_asset::where('active', 1)->first();

        $stats = [
            'journals'   => journal::count('j_id'),
            'articles'   => articles::where('status', 1)->count('id'),
            'downloads'  => (int) articles::sum('count'),
            'visitors'   => (int) DB::table('visitors')->sum('count'),
            'manuscripts'=> manuscripts::count(),
            'editors'    => editor::count(),
            'reviewers'  => reviewer::count(),
            'volumes'    => volumes::count(),
        ];

        // Manuscripts by status (null = not yet reviewed)
        $byStatus = manuscripts::select('status', DB::raw('count(*) as total'))->groupBy('status')->pluck('total', 'status');
        $manuscriptStatus = [
            'New'       => (int) ($byStatus[''] ?? 0),
            'Draft'     => (int) ($byStatus[1] ?? 0),
            'Accepted'  => (int) ($byStatus[0] ?? 0),
            'Published' => (int) ($byStatus[2] ?? 0),
            'Rejected'  => (int) ($byStatus[3] ?? 0),
        ];

        $recentManuscripts = manuscripts::orderBy('m_id', 'DESC')->limit(6)->get();

        // Published articles per journal
        $journalStats = DB::table('journals')
            ->leftJoin('volume', 'volume.j_id', '=', 'journals.j_id')
            ->leftJoin('article', function ($join) {
                $join->on('article.v_id', '=', 'volume.id')->where('article.status', 1);
            })
            ->select('journals.j_id', 'journals.j_name', 'journals.slug', 'journals.active',
                DB::raw('count(distinct volume.id) as volumes'),
                DB::raw('count(article.id) as articles'),
                DB::raw('coalesce(sum(article.count), 0) as downloads'))
            ->groupBy('journals.j_id', 'journals.j_name', 'journals.slug', 'journals.active')
            ->orderBy('journals.j_name')
            ->get();

        // Visitors over the last 14 days
        $visits = [];
        try {
            $rows = DB::table('visitors')
                ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(count) as total'))
                ->where('created_at', '>=', now()->subDays(13)->startOfDay())
                ->groupBy('day')
                ->pluck('total', 'day');
            for ($i = 13; $i >= 0; $i--) {
                $day = now()->subDays($i)->toDateString();
                $visits[$day] = (int) ($rows[$day] ?? 0);
            }
        } catch (\Throwable $e) {
            $visits = [];
        }

        $topArticles = articles::where('status', 1)->orderBy('count', 'DESC')->limit(5)->get(['name', 'slug', 'count']);

        return view('adminpanel.index', [
            'HomeAssets' => $HomeAssets,
            'stats' => $stats,
            'manuscriptStatus' => $manuscriptStatus,
            'recentManuscripts' => $recentManuscripts,
            'journalStats' => $journalStats,
            'visits' => $visits,
            'topArticles' => $topArticles,
            // kept for any older view code
            'countJournal' => $stats['journals'],
            'countArticle' => $stats['articles'],
            'countDownload' => $stats['downloads'],
        ]);
    }

    function allManuscript()
    {

        $manuscript = manuscripts::orderBy('m_id', 'DESC')->get();

        return view('adminpanel.all-manuscript', ['manuscript' => $manuscript]);
    }

    // status change of manuscript
    function updateManuscript(Request $request)
    {

        // return $request->selectedID;
        // $getRowValue = manuscripts::where('m_id', $request->selectedID)->first();

        // here selectedID is muuid
        $exists = manuscript_status::where('muuid', $request->selectedID)->exists();

        // if ($exists) {
            // $manuscriptStatus = new manuscript_status;
            // $manuscriptStatus->muuid = $request->selectedID;
            // $manuscriptStatus->status = $request->selectedStatus;
            // $manuscriptStatus->date = date('d-m-Y', strtotime(Carbon\Carbon::now()));

            // $manuscriptStatus->update();
        //     $updateISExist = manuscript_status::where('muuid', $request->selectedID)->update([
        //         'muuid' => $request->selectedID,
        //         'status' => $request->selectedStatus,
        //         'date' => date('d-m-Y', strtotime(Carbon\Carbon::now()))
        //     ]);
        // } else {
            $manuscriptStatus = new manuscript_status;
            $manuscriptStatus->muuid = $request->selectedID;
            $manuscriptStatus->status = $request->selectedStatus;
            $manuscriptStatus->date = date('d-m-Y', strtotime(Carbon\Carbon::now()));

            $manuscriptStatus->save();
        // }
        // return response()->json(['success' => $getRowValue]);;
        // $updateManuStatus = manuscript_status::insert($request->selectedID,$getRowValue);

        // return $updateManuStatus;

        $updaetValue = manuscripts::where('m_id', $request->selectedRowID)->update([
            'status' => $request->selectedStatus
        ]);
        // $insertStatus = manuscript_status::where()

        return response()->json(['success' => $updaetValue]);
        // return response()->json(['success' => 'done']);
    }

    function allEditorsRequest()
    {

        $editors = editor::orderBy('e_id', 'DESC')->get();

        return view('adminpanel.all-editors-request', ['editors' => $editors]);
    }

    function allReviewerRequest()
    {
        $reviewer = reviewer::orderBy('r_id', 'DESC')->get();
        return view('adminpanel.all-reviewer-request', ['reviewer' => $reviewer]);
    }

    function journalForm()
    {
        return view('adminpanel.add-journal', ['journal' => null]);
    }

    /** Shared validation for the add / edit journal form. */
    protected function journalRules($id = null)
    {
        return [
            'jname' => 'required|max:1000',
            'shortName' => 'required|alpha_dash|max:100|unique:journals,slug' . ($id ? ',' . $id . ',j_id' : ''),
            'abbr' => 'nullable|max:1000',
            'issn' => 'nullable|max:1000',
            'frequency' => 'nullable|max:1000',
            'language' => 'nullable|max:1000',
            'subject' => 'nullable|max:1000',
            'starting_year' => 'nullable|max:50',
            'format' => 'nullable|max:100',
            'chief' => 'nullable|max:1000',
            'publisher' => 'nullable|max:1000',
            'country' => 'nullable|max:1000',
            'aim' => 'nullable|max:60000',
        ];
    }

    /** Journal columns shared by add + edit. */
    protected function journalFields(Request $request)
    {
        return [
            'j_name' => strip_tags($request->jname),
            'slug' => strtolower(strip_tags($request->shortName)),
            'abbr_title' => strip_tags($request->abbr),
            'issn' => strip_tags($request->issn),
            'frequency' => strip_tags($request->frequency),
            'language' => strip_tags($request->language),
            'subject' => strip_tags($request->subject),
            'starting_year' => strip_tags($request->starting_year),
            'format' => strip_tags($request->format),
            'chief_editor' => strip_tags($request->chief),
            'publisher' => strip_tags($request->publisher),
            'country_of_origin' => strip_tags($request->country),
            'aim_and_scope' => $request->aim,
        ];
    }

    function addJournal(Request $request)
    {
        $request->validate($this->journalRules() + [
            'photo' => 'required|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $photo = time() . '.' . $request->photo->extension();

        $journal = new journal;
        foreach ($this->journalFields($request) as $column => $value) {
            $journal->$column = $value;
        }
        $journal->photo = $photo;
        $journal->ip_address = \Request::ip();
        $journal->save();

        $request->photo->move(base_path('public_html/assets/journals/img'), $photo);

        return redirect('Checkjournals')->with('message', 'Journal "' . $journal->j_name . '" added.');
    }

    function conference()
    {
        $confrence = conference::orderBy('id', 'DESC')->where('isActive' , 1)->get();

        return view('conference', ['confrence' => $confrence]);
    }

    function addConferenceinsert(Request $request)
    {
        $request->validate([
            'title' => 'required|max:1000',
            'file' => 'required|mimes:pdf,docx',
        ]);

        $namewithextension = $request->file->getClientOriginalName();

        $fileOriginalName = explode('.', $namewithextension)[0];

        $file = time() . '.' . $request->file->extension();

        $save = conference::insert([
            'title' => $request->title,
            'file' => $file
        ]);
        $request->file->move(base_path('public_html/assets/conference'), $file);
        return redirect('add-conference')->with('message', 'Your request Submitted successfully');
    }
    function updateconference(Request $request, $id)
    {
        $conference = conference::find($id);
        return view('adminpanel.update-conference', ['conference' => $conference]);
    }
    function updateconferenceData(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:200',
            'file' => 'required|mimes:pdf,docx',

        ]);
        $namewithextension = $request->file->getClientOriginalName();

        $fileOriginalName = explode('.', $namewithextension)[0];

        $file = time() . '.' . $request->file->extension();

        $conference = conference::find($id);
        $conference->title = strip_tags($request->title);
        $conference->file = $file;
        $conference->update();
        return redirect('add-conference')->with('message', 'Your request Submitted successfully');

    }
    function deleteconference(Request $request, $id){
          $journal = conference::where('id', $id)->update([
            'isActive' => 0
        ]);
        return redirect()->back()->with('message', 'Deleted');
    }

    function addconference()
    {
        $confrence = conference::orderBy('id', 'DESC')->where('isActive', 1)->get();
        return view('adminpanel.add-conference', ['confrence' => $confrence]);
    }
    function deleteJournals(Request $request, $id)
    {
        journal::where('j_id', $id)->update(['active' => 0]);
        return redirect()->back()->with('message', 'Journal hidden from the website. You can restore it any time.');
    }

    function restoreJournal(Request $request, $id)
    {
        journal::where('j_id', $id)->update(['active' => 1]);
        return redirect()->back()->with('message', 'Journal is live on the website again.');
    }

    function indexing()
    {
        $journals = journal::orderBy('j_name')->get();
        $indexing = indexings::where('active', 1)->orderBy('id', 'desc')->get()->groupBy('j_id');
        return view('adminpanel.SelectIndexing', ['journals' => $journals, 'indexing' => $indexing]);
    }

    function addIndexing(Request $request)
    {
        $request->validate([
            'journal' => 'required|max:100',
            'link' => 'max:1000',
            'photo' => 'required|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $photo = time() . '.' . $request->photo->extension();

        $indexing = new indexings;
        $indexing->j_id = strip_tags($request->journal);
        $indexing->link = strip_tags($request->link);
        $indexing->img = strip_tags($photo);
        $indexing->ip_address = \Request::ip();

        $indexing->save();

        $request->photo->move(base_path('public_html/assets/indexing/img'), $photo);

        return redirect('indexingList/' . $indexing->j_id)->with('message', 'Indexing logo added.');
    }

    function regis()
    {
        return view('adminpanel.register');
    }

    function addAdmin(Request $request)
    {
        $admin = new admins;
        $admin->username = $request->user;
        $admin->email = $request->email;
        $admin->pass = Hash::make($request->pass);

        $save = $admin->save();

        if ($save) {
            // return back()->with('message', 'Success');
            return redirect('login')->with('message', 'Success');
        } else {
            return back()->with('message', 'error');
        }
    }

    function check(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pass' => 'required|max:300',

        ]);
        $userInfo = admins::where('email', '=', $request->email)->first();

        if (!$userInfo) {
            return back()->with('message', 'Wrong email');
        } else {
            if (Hash::check($request->pass, $userInfo->pass)) {
                $request->session()->put('LoggedUser', $userInfo->id);
                return redirect('admin_index');
            } else {
                return back()->with('message', 'Wrong password');
            }
        }
    }

    function logout()
    {
        if (session()->has('LoggedUser')) {
            session()->pull('LoggedUser');
            return redirect('login');
        }
    }


    function viewer(Request $request, $id)
    {

        $manuscript = manuscripts::get()->where('m_id', $id);
        return view('adminpanel.viewer', ['manuscript' => $manuscript]);
    }

    function addEditors(Request $request)
    {
        $journal = journal::orderBy('j_name')->get();
        $editors = editor_data::orderby('id', 'desc')->where('active', '1')->get();

        return view('adminpanel.add-editors', ['journal' => $journal, 'editors' => $editors, 'selectedJournal' => $request->query('journal')]);
    }

    function editors(Request $request)
    {

        $request->validate([
            'name' => 'required|max:200',
            'university' => 'max:3000',
            'details' => 'max:3000',
            'type' => 'required|max:10',
            'journal' => 'required|max:500',
            'profile' => 'max:2000',
            'photo' => 'required|mimes:jpeg,jpg,png',

        ]);


        $photo = time() . '.' . $request->photo->extension();

        $editor = new editor_data;
        $editor->name = strip_tags($request->name);
        $editor->university = strip_tags($request->university);
        $editor->details = strip_tags($request->details);
        $editor->type = strip_tags($request->type);
        $editor->j_id = strip_tags($request->journal);
        $editor->profile = strip_tags($request->profile);
        $editor->image = strip_tags($photo);

        $editor->ip_address = \Request::ip();

        $editor->save();
        $request->photo->move(base_path('public_html/assets/img/editor-img'), $photo);






        return redirect('addEditors')->with('message', 'Editor "' . $editor->name . '" added.');
    }

    function edit_editor(Request $request, $id)
    {

        $editors = editor_data::findOrFail($id);
        $journal = journal::orderBy('j_name')->get();

        return view('adminpanel.edit_editors', ['editors' => $editors, 'journal' => $journal]);
    }


    function updateEditors(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:200',
            'university' => 'max:3000',
            'details' => 'max:3000',
            'type' => 'required|in:chief,ass',
            'journal' => 'required|max:500',
            'profile' => 'max:2000',
            'photo' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $editor = editor_data::findOrFail($id);
        $editor->name = strip_tags($request->name);
        $editor->university = strip_tags($request->university);
        $editor->details = strip_tags($request->details);
        $editor->type = strip_tags($request->type);
        $editor->j_id = strip_tags($request->journal);
        $editor->profile = strip_tags($request->profile);
        if ($request->hasFile('photo')) {
            $photo = time() . '.' . $request->photo->extension();
            $request->photo->move(base_path('public_html/assets/img/editor-img'), $photo);
            $editor->image = $photo;
        }
        $editor->ip_address = \Request::ip();
        $editor->update();

        return redirect('addEditors')->with('message', 'Editor "' . $editor->name . '" updated.');
    }


    function delete_editors(Request $request, $id)
    {

        $editor_data = editor_data::find($id);
        $editor_data->active = 0;
        $editor_data->update();

        return redirect()->back()->with('message', 'Editor removed from the board.');
    }

    function addVolume(Request $request)
    {
        $journal = journal::orderBy('j_name')->get();

        $volume = volumes::join("journals", "journals.j_id", "=", "volume.j_id")
            ->select('volume.*', 'journals.j_name', 'journals.slug')
            ->orderby('volume.id', 'desc')->get();

        $issueCounts = DB::table('issues')->where('active', 1)->select('v_id', DB::raw('count(*) as total'))->groupBy('v_id')->pluck('total', 'v_id');
        $articleCounts = DB::table('article')->where('status', 1)->select('v_id', DB::raw('count(*) as total'))->groupBy('v_id')->pluck('total', 'v_id');

        return view('adminpanel.add-volume', [
            'journal' => $journal,
            'volume' => $volume,
            'issueCounts' => $issueCounts,
            'articleCounts' => $articleCounts,
            'selectedJournal' => $request->query('journal'),
        ]);
    }


    function addVolumeData(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'journal' => 'required|max:50',
        ]);


        $volumes = new volumes;
        $volumes->name = strip_tags($request->name);
        $volumes->j_id = strip_tags($request->journal);


        $volumes->ip_address = \Request::ip();

        $volumes->save();


        return redirect('add-volume?journal=' . $volumes->j_id)->with('message', 'Volume "' . $volumes->name . '" added.');
    }

    function updateVolume(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:volume,id',
            'name' => 'required|string|max:255',
        ]);
        volumes::where('id', $request->id)->update(['name' => strip_tags($request->name)]);
        return back()->with('message', 'Volume renamed.');
    }

    function addIssues(Request $request, $id)
    {
        $volume = volumes::where('id', $id)->firstOrFail();
        $journal = journal::where('j_id', $volume->j_id)->first();

        $issues = issue::where('active', 1)->where('v_id', $id)->orderBy('id')->get();
        $articleCounts = DB::table('article')->where('status', 1)->where('v_id', $id)
            ->select('i_id', DB::raw('count(*) as total'))->groupBy('i_id')->pluck('total', 'i_id');

        return view('adminpanel.add-issues', compact('id', 'issues', 'volume', 'journal', 'articleCounts'));
    }
    function updateIssues(Request $request){
        // return $request->all();
        // Validate the request data
        $request->validate([
            'id' => 'required|exists:issues,id',
            'name' => 'required|string|max:255',
        ]);

        // try {
            // Find the issue by ID and update the name
            $issue = issue::find($request->id);
            $issue->name = $request->name;
            $issue->save();

            return redirect()->back()->with('message', 'Issue renamed.');
        // } catch (\Exception $e) {
            // Log the error and return a response
            // \Log::error('Error updating issue: ' . $e->getMessage());

        //     return response()->json(['success' => false, 'message' => 'Error updating issue.'], 500);
        // }
    }
    function deleteissues(Request $request, $id){
        issue::findOrFail($id)->update([
            'active' => 0
        ]);
        return redirect()->back()->with('message', 'Issue removed.');
    }


    function addIssuesData(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $issues = new issue;
      
        $issues->name = strip_tags($request->name);
        $issues->v_id = $id;
        $issues->ip_address = \Request::ip();
        $issues->save();

        $issues = issue::get()->where('v_id', $id);

        return back()->with('message', 'Issue "' . $request->name . '" added.');
    }

    function addArticle(Request $request, $id)
    {
        $v_id = issue::where('id', $id)->firstOrFail();
        $volume = volumes::where('id', $v_id->v_id)->first();
        $journal = $volume ? journal::where('j_id', $volume->j_id)->first() : null;

        $article = articles::where('i_id', $id)
            ->where('status', '=', 1)->orderBy('id', 'desc')->get();

        return view('adminpanel.add-article', ['v_id' => $v_id, 'issue' => $v_id, 'volume' => $volume, 'journal' => $journal, 'article' => $article, 'id' => $id]);
    }


    function addArticleData(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:500',
            'aname' => 'required|max:500',
            'designation' => 'max:500',
            'doi' => 'max:50',
            'page' => 'max:100',
            'file' => 'required|mimes:pdf,docx',
        ]);


        $namewithextension = $request->file->getClientOriginalName();

        $fileOriginalName = explode('.', $namewithextension)[0];

        $v_id = issue::get()->where('id', $id)->first();

        $file = time() . '.' . $request->file->extension();


        $string = str_replace(' ', '-', $request->name);  //replace space
        $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $string); //remove special char

        // check slug 
        $check = articles::where('slug', $slug)->first();
        if ($check) {
            $slug = $slug . '-' . time();
        }

        $articles = new articles;
        $articles->name = $request->name;
        
        $articles->sr_no = $request->sr_no;
        $articles->cited_by = $request->cited_by;
        $articles->language = $request->language;
        $articles->licence = $request->licence;
        $articles->received = $request->received;
        $articles->revised = $request->revised;
        $articles->accepted = $request->accepted;


        $articles->slug = $slug;
        $articles->aname = strip_tags($request->aname);
        $articles->published_date = $request->published_date;
        $articles->googleScholar = $request->googleScholar;
        $articles->abstract = $request->abstract;
        $articles->keywords = $request->keywords;
        $articles->fileOriginalName = $fileOriginalName;
        $articles->designation = strip_tags($request->designation);
        $articles->doi = strip_tags($request->doi);
        $articles->page = strip_tags($request->page);
        $articles->file = strip_tags($file);
        $articles->i_id = $id;
        $articles->v_id = $v_id->v_id;

        $articles->ip_address = \Request::ip();

        $articles->save();
        $request->file->move(base_path('public_html/assets/articles/'), $file);


        return back()->with('message', 'Article added.');
    }




    function updateArticle(Request $request, $id)
    {
        $article = articles::findOrFail($id);
        $issue = issue::where('id', $article->i_id)->first();
        $volume = $issue ? volumes::where('id', $issue->v_id)->first() : null;
        $journal = $volume ? journal::where('j_id', $volume->j_id)->first() : null;

        return view('adminpanel.update-article', ['articles' => $article, 'issue' => $issue, 'volume' => $volume, 'journal' => $journal]);
    }

    function updateArticleData(Request $request, $id)
    {

        $request->validate([
            'name' => 'required|max:500',
            'aname' => 'required|max:500',
            'designation' => 'max:500',
            'doi' => 'max:50',
            'page' => 'max:100',
            'file' => 'mimes:pdf,docx',
        ]);
        if ($request->file) {

            $namewithextension = $request->file->getClientOriginalName();

            $fileOriginalName = explode('.', $namewithextension)[0];

            $v_id = issue::get()->where('id', $id)->first();

            $file = time() . '.' . $request->file->extension();
        }

        $updateArticle = articles::find($id);
        $updateArticle->name = strip_tags($request->name);
        $updateArticle->aname = strip_tags($request->aname);


        $updateArticle->sr_no = $request->sr_no;
        $updateArticle->cited_by = $request->cited_by;
        $updateArticle->language = $request->language;
        $updateArticle->licence = $request->licence;
        $updateArticle->received = $request->received;
        $updateArticle->revised = $request->revised;
        $updateArticle->accepted = $request->accepted;
        $updateArticle->abstract = $request->abstract;




        $updateArticle->designation = strip_tags($request->designation);
        $updateArticle->published_date = $request->published_date;
        $updateArticle->googleScholar = $request->googleScholar;
        $updateArticle->keywords = $request->keywords;
        $updateArticle->doi = strip_tags($request->doi);
        $updateArticle->page = strip_tags($request->page);
        if ($request->file) {
            $updateArticle->file = strip_tags($file);
            $updateArticle->fileOriginalName = $fileOriginalName;
        }

        $updateArticle->ip_address = \Request::ip();

        $updateArticle->update();
        if ($request->file) {
            $request->file->move(base_path('public_html/assets/articles/'), $file);
        }
        return back()->with('message', 'Article saved.');
    }

    function Checkjournals()
    {
        $journal = journal::orderBy('active', 'desc')->orderBy('j_name')->get();

        $volumes = DB::table('volume')->select('j_id', DB::raw('count(*) as total'))->groupBy('j_id')->pluck('total', 'j_id');
        $articles = DB::table('article')->join('volume', 'volume.id', '=', 'article.v_id')
            ->where('article.status', 1)->select('volume.j_id', DB::raw('count(*) as total'))
            ->groupBy('volume.j_id')->pluck('total', 'j_id');
        $editors = DB::table('editors_data')->where('active', 1)->select('j_id', DB::raw('count(*) as total'))->groupBy('j_id')->pluck('total', 'j_id');

        return view('adminpanel.all-journals', compact('journal', 'volumes', 'articles', 'editors'));
    }

    function updateJournals(Request $request, $id)
    {
        $journal = journal::where('j_id', $id)->firstOrFail();

        return view('adminpanel.update-journals', ['journal' => $journal]);
    }

    function updateJournalsData(Request $request, $id)
    {
        $journal = journal::where('j_id', $id)->firstOrFail();
        $request->validate($this->journalRules($journal->j_id));

        journal::where('j_id', $id)->update($this->journalFields($request));

        return redirect('update-journals/' . $id)->with('message', 'Journal details saved.');
    }

    function book()
    {
        $books = book::get();

        return view('adminpanel.book', ['books' => $books]);
    }

    function addBook(Request $request)
    {
        $request->validate([
            'title' => 'required|max:100',
            'editors' => 'required|max:300',
            'scopes' => 'max:1000',
            'photo' => 'required|mimes:jpg, jpeg, png',

        ]);

        $photo = time() . '.' . $request->photo->extension();

        $book = new book;
        $book->title = strip_tags($request->title);
        $book->editors = strip_tags($request->editors);
        // $book->scopes = strip_tags($request->scopes);
        $book->photo = strip_tags($photo);

        $book->ip_address = \Request::ip();

        $book->save();
        $request->photo->move(base_path('public_html/assets/img/books'), $photo);


        return back()->with('message', 'Added');
    }

    function updateJournalPhoto(Request $request, $id)
    {
        // The old form never sent the journal id, so cover changes were silently lost; use the route id.
        $request->validate(['photo' => 'required|mimes:jpeg,jpg,png,webp|max:4096']);

        $photo = time() . '.' . $request->photo->extension();
        $request->photo->move(base_path('public_html/assets/journals/img'), $photo);

        journal::where('j_id', $id)->update(['photo' => $photo]);

        return back()->with('message', 'Cover image updated.');
    }



    function deleteArticle(Request $request)
    {
        // Soft delete: status 0 hides it from the website (the row is kept)
        articles::where('id', '=', $request->id)->update([
            'status' => 0
        ]);
        return back()->with('message', 'Article removed from the website. (Reference: ARTICLE ' . $request->id . ')');
    }

    function indexingList($id)
    {
        $journal = journal::where('j_id', $id)->firstOrFail();
        $indexing = indexings::where('j_id', $id)->where('active', 1)->orderBy('id', 'desc')->get();
        $journals = journal::where('j_id', $id)->get();
        return view('adminpanel.indexing', ['journals' => $journals, 'journal' => $journal, 'indexing' => $indexing]);
    }

    function UpdateIndexing(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:indexing,id',
            'link' => 'nullable|max:1000',
            'photo' => 'nullable|mimes:jpeg,jpg,png,webp|max:4096',
        ]);

        $changes = [];
        if ($request->has('link')) {
            $changes['link'] = strip_tags((string) $request->link);
        }
        if ($request->hasFile('photo')) {
            $photo = time() . '.' . $request->photo->extension();
            $request->photo->move(base_path('public_html/assets/indexing/img'), $photo);
            $changes['img'] = $photo;
        }
        if ($changes) {
            indexings::where('id', $request->id)->update($changes);
        }
        return redirect()->back()->with('message', 'Indexing updated.');
    }

    function DeleteIndexing($id)
    {
        // Query update: `active` is not in the model's $fillable, so Model::update() silently ignored it
        indexings::where('id', $id)->update([
            'active' => 0
        ]);
        return redirect()->back()->with('message', 'Indexing removed.');
    }

    function changeHomeAsset(Request $request)
    {

        $id = 1;

        if ($request->logo) {

            $photo = time() . '.' . $request->logo->extension();
            // $photo = logo.png;
            $logo = home_asset::find($id)->update([
                'logo' => $photo
            ]);
            $request->logo->move(base_path('public_html/assets/homeAssets'), $photo);
            return redirect()->back()->with('message', 'Updated');
        }
        if ($request->banner) {

            $photo = time() . '.' . $request->banner->extension();
            // $photo = banner.jpg;
            $banner = home_asset::find($id)->update([
                'banner' => $photo
            ]);
            $request->banner->move(base_path('public_html/assets/homeAssets'), $photo);
            return redirect()->back()->with('message', 'Updated');
        }
    }

    function makeSlug()
    {

        $all = articles::get();

        $count = 0;
        foreach ($all as $data) {
            if (!$data->slug) {

                $string = str_replace(' ', '-', $data->name);  //replace space
                $slug = preg_replace('/[^A-Za-z0-9\-]/', '', $string); //remove special char

                // check slug 
                $check = articles::where('slug', $slug)->first();
                if ($check) {
                    $slug = $slug . '-' . time();
                }

                $update = articles::where('id', $data->id)->update([
                    'slug'=> $slug
                ]);
                $count = $count+1;
            }
        }

        return $count .' data updated';



    }

    /**
     * Editable content pages: type => [admin label, public URL path].
     * The public site reads the latest row for each type from the `pages` table.
     */
    public static function pageTypes()
    {
        return [
            'about'   => ['About Us', 'about'],
            'contact' => ['Contact Us', 'contactUs'],
            'author'  => ['Author Guidelines', 'authorGuidlines'],
            'editor'  => ['Editor Guidelines', 'editorsGuidlines'],
            'reviewer'=> ['Reviewer Guidelines', 'reviewersGuidlines'],
            'PeerReviewPolicy' => ['Peer Review Process', 'peer-review-process'],
            'OpenAccessPolicy' => ['Open Access Policy', 'OpenAccessPolicy'],
            'ProcessingFee'    => ['Article Processing Charges', 'article-processing-charges'],
            'PrivacyPolicy'    => ['Privacy Policy', 'PrivacyPolicy'],
            'PublicationEthicsandMalpracticeStatement' => ['Publication Ethics', 'publication-ethics'],
            'CopyrightPolicy' => ['Copyright Policy', 'copyright-policy'],
            'TermsAndConditions' => ['Terms and Conditions', 'terms-and-conditions'],
            'CancellationAndRefundPolicy' => ['Cancellation and Refund Policy', 'cancellation-refund-policy'],
            'CorrectionPolicy' => ['Correction Policy', 'correction-policy'],
            'PlagiarismPolicy' => ['Plagiarism Policy', 'plagiarism-policy'],
            'WaiverPolicy' => ['Waiver Policy', 'waiver-policy'],
            'ManuscriptPreparationGuidelines' => ['Manuscript Preparation', 'ManuscriptPreparationGuidelines'],
            'APAStyle' => ['APA Style', 'APAStyle'],
            'Writingagoodresearchpaper' => ['Writing a Good Paper', 'Writingagoodresearchpaper'],
            'ResearchGuidelines' => ['Research Guidelines', 'ResearchGuidelines'],
            'GoogleLanguageTranslator' => ['Google Language Translator', 'GoogleLanguageTranslator'],
        ];
    }

    function savePageData(Request $request){
        $request->validate([
            'type' => 'required|in:' . implode(',', array_keys(self::pageTypes())),
            'data' => 'nullable|string',
        ]);

        // A new row per save keeps the previous versions in the table
        DB::table('pages')->insert([
            'type'=> $request->type,
            'data'=> $request->data
        ]);
        return redirect('addpages/' . $request->type)->with('message', self::pageTypes()[$request->type][0] . ' page updated.');
    }

    function addpages($type){
        $pages = self::pageTypes();
        abort_unless(array_key_exists($type, $pages), 404);

        $data = DB::table('pages')->where('type', $type)->orderBy('id', 'desc')->first();
        return view('adminpanel.pages.page-editor', ['type'=> $type, 'data'=> $data, 'pages' => $pages]);
    }


    function impact($id){

        $journal = journal::where('j_id', $id)->firstOrFail();

        $data = DB::table('impact')->where('j_id', $id)->where('isActive', 1)->get();;
        return view('adminpanel.add-impact', ['id'=> $id, 'datas'=> $data, 'journal'=>$journal]);
    }
    function certificate($id){

        $journal = journal::where('j_id', $id)->firstOrFail();

        $data = DB::table('certificates')->where('j_id', $id)->where('isActive', 1)->get();
        return view('adminpanel.add-certificate', ['id'=> $id, 'datas'=> $data, 'journal'=>$journal]);
    }

    function addcertificate(Request $request){

        $request->validate([
            'id' => 'required|exists:journals,j_id',
            'title' => 'required|max:1000',
            // images only: this folder is publicly served
            'file' => 'required|mimes:jpeg,jpg,png,webp|max:6144',
        ]);

        $namewithextension = $request->file->getClientOriginalName();

        $fileOriginalName = explode('.', $namewithextension)[0];

        $file = time() . '.' . $request->file->extension();

        $save = DB::table('certificates')->insert([
            'title' => $request->title,
            'file' => $file,
            'j_id'=>$request->id
        ]);


        $request->file->move(base_path('public_html/assets/certificate'), $file);
        return redirect()->back()->with('message', 'Certificate uploaded.');

    }
    
    function addimpact(Request $request){
        $request->validate([
            'id' => 'required|exists:journals,j_id',
            'name' => 'required|max:255',
            'link' => 'nullable|url|max:1000',
        ]);
        $save = DB::table('impact')->insert([
            'name'=>$request->name,
            'link' => $request->link,
            'j_id' =>$request->id
        ]);

       return redirect()->back()->with('message', 'Impact factor added.');
    }


    function delete_certificate(Request $request, $id){
        $update=DB::table('certificates')->where('id', $id)->update([
            'isActive'=> 0
        ]);

        return redirect()->back()->with('message', 'Certificate removed.');
    }

    function delete_impact(Request $request, $id){
        $update=DB::table('impact')->where('id', $id)->update([
            'isActive'=> 0
        ]);

        return redirect()->back()->with('message', 'Impact factor removed.');
    }









}
