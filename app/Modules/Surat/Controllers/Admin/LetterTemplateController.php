<?php

namespace App\Modules\Surat\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Surat\Models\LetterTemplate;
use App\Modules\Surat\Requests\SaveTemplateRequest;
use App\Modules\Surat\Services\LetterTemplateRenderer;
use Illuminate\Http\RedirectResponse;

class LetterTemplateController extends Controller
{
    public function index()
    {
        return view('modules.surat.admin.templates', ['templates' => LetterTemplate::withCount('letterTypes')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('modules.surat.admin.template-form', ['template' => new LetterTemplate(['is_active' => true]), 'placeholders' => LetterTemplateRenderer::placeholders()]);
    }

    public function store(SaveTemplateRequest $request): RedirectResponse
    {
        LetterTemplate::create(['is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('surat.admin.templates.index')->with('success', 'Template dibuat.');
    }

    public function edit(LetterTemplate $template)
    {
        return view('modules.surat.admin.template-form', ['template' => $template, 'placeholders' => LetterTemplateRenderer::placeholders()]);
    }

    public function update(SaveTemplateRequest $request, LetterTemplate $template): RedirectResponse
    {
        $template->update(['is_active' => $request->boolean('is_active')] + $request->validated());

        return redirect()->route('surat.admin.templates.index')->with('success', 'Template diperbarui. Berlaku untuk pengajuan baru; pengajuan berjalan memakai isi yang sudah dibekukan.');
    }
}
