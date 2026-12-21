<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Import\ImportCatalog;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportRequest;
use App\Queries\Admin\GetImportBatches;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ImportController extends Controller
{
    public function index(GetImportBatches $getImportBatches): View
    {
        return view('admin.imports.index', ['batches' => $getImportBatches()]);
    }

    public function create(): View
    {
        return view('admin.imports.create');
    }

    public function store(ImportRequest $request, ImportCatalog $importCatalog): RedirectResponse
    {
        $importCatalog($request->file('categories'), $request->file('inventory'));

        return to_route('admin.imports.index')->with('success', 'دادههای کاتالوگ وارد شدند.');
    }
}
