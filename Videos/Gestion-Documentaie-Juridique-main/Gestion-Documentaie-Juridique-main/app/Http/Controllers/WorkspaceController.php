<?php

namespace App\Http\Controllers;

use App\Support\WorkspaceUi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkspaceController extends Controller
{
    public function __construct(
        private readonly WorkspaceUi $workspaceUi,
    ) {
    }

    public function search(Request $request): View
    {
        $term = trim((string) $request->query('q', ''));

        return view('workspace.search', [
            'term' => $term,
            'documents' => $this->workspaceUi->searchDocuments($request->user(), $term),
        ]);
    }

    public function notifications(Request $request): View
    {
        return view('workspace.notifications', [
            'items' => $this->workspaceUi->notifications($request->user()),
        ]);
    }
}
