<?php

namespace App\Http\Controllers;

use App\Models\Issue;

class IssueController extends Controller
{
    public function show(Issue $issue)
    {
        $issue->load(['volume', 'publishedArticles']);

        return view('issues.show', compact('issue'));
    }

    public function current()
    {
        $issue = Issue::current()
            ->with(['volume', 'publishedArticles'])
            ->first();

        return view('issues.current', compact('issue'));
    }
}
