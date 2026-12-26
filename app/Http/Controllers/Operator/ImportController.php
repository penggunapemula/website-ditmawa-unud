<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Operator\Registry;
use App\Operator\Resource;
use App\Support\ActivityLogger;
use App\Support\Navigation;
use App\Support\Sheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportController extends Controller
{
    public function form(string $section)
    {
        return view('operator.import', ['resource' => $this->resource($section), 'preview' => null]);
    }

    public function template(string $section)
    {
        $resource = $this->resource($section);

        return response()->streamDownload(function () use ($resource) {
            echo "\xEF\xBB\xBF".implode(',', array_map(fn ($h) => "\"$h\"", $resource->import))."\n";
        }, "templat-{$section}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function preview(Request $request, string $section)
    {
        $resource = $this->resource($section);
        $request->validate(['file' => 'required|file|extensions:csv,xlsx|max:2048']);
        $rows = Sheet::read($request->file('file')->getRealPath(), strtolower($request->file('file')->getClientOriginalExtension()));
        $header = array_map(fn ($h) => mb_strtolower(trim((string) $h)), array_shift($rows) ?? []);
        $map = [];
        foreach ($resource->import as $column => $title) {
            $index = array_search(mb_strtolower($title), $header, true);
            if ($index !== false) {
                $map[$column] = $index;
            }
        }
        $rules = $this->rules($resource);
        $valid = $errors = [];
        foreach (array_slice($rows, 0, 500) as $number => $row) {
            if (implode('', $row) === '') {
                continue;
            }
            $data = [];
            foreach ($resource->import as $column => $title) {
                $value = trim((string) ($row[$map[$column] ?? -1] ?? ''));
                // Excel menyimpan tanggal sebagai nomor seri.
                if (str_ends_with($column, '_at') || str_ends_with($column, '_date')) {
                    $value = is_numeric($value) ? gmdate('Y-m-d', (int) (((float) $value - 25569) * 86400)) : $value;
                }
                $data[$column] = $value === '' ? null : $value;
            }
            $validator = Validator::make($data, $rules, [], $resource->import);
            $validator->fails() ? $errors[$number + 2] = implode(' ', $validator->errors()->all()) : $valid[] = $data;
        }
        $request->session()->put("import.$section", $valid);

        return view('operator.import', ['resource' => $resource, 'preview' => compact('valid', 'errors', 'map')]);
    }

    public function store(Request $request, string $section)
    {
        $resource = $this->resource($section);
        $rows = $request->session()->pull("import.$section", []);
        foreach ($rows as $row) {
            $resource->model::create($resource->importRow($row));
        }
        ActivityLogger::log("{$section}.imported", 'Mengimpor '.count($rows)." {$resource->label}");

        return redirect(Navigation::url($section))->with('success', count($rows).' baris diimpor sebagai draf.');
    }

    private function rules(Resource $resource): array
    {
        $rules = [];
        foreach ($resource->fields(null) as $field) {
            if (isset($resource->import[$field->name])) {
                // Pilihan berbasis ID diperiksa lewat nama di bawah.
                $rules[$field->name] = $field->rules;
            }
        }
        foreach (['category' => 'nullable|string|max:100', 'level' => 'required|string|exists:achievement_levels,name'] as $column => $rule) {
            if (isset($resource->import[$column])) {
                $rules[$column] = $rule;
            }
        }

        return $rules;
    }

    private function resource(string $section): Resource
    {
        $resource = Registry::get($section);
        abort_unless($resource->import, 404);

        return $resource;
    }
}
