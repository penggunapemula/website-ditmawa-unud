<?php

namespace App\Http\Controllers\Operator;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Aspiration;
use App\Models\DirectorateDocument;
use App\Models\ExternalLink;
use App\Models\Media;
use App\Operator\Registry;
use App\Support\ActivityLogger;
use App\Support\DocumentFile;
use App\Support\Img;
use App\Support\MediaStore;
use App\Support\Trash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ToolsController extends Controller
{
    /** Pratinjau berkas untuk operator, termasuk dokumen yang belum ditampilkan ke publik. */
    public function document(DirectorateDocument $document)
    {
        $disk = Storage::disk('public');
        abort_unless($disk->exists($document->file_path), 404);

        return $document->mime_type === 'application/pdf'
            ? $disk->response($document->file_path, $document->original_filename)
            : $disk->download($document->file_path, $document->original_filename);
    }

    public function media(Request $request)
    {
        return view('operator.media', ['items' => Media::when($request->query('q'), fn ($q, $t) => $q->where('name', 'like', "%{$t}%"))->latest('id')->paginate(30)->withQueryString()]);
    }

    public function mediaStore(Request $request)
    {
        $request->validate(['files' => 'required|array|max:20', 'files.*' => ['file', 'extensions:jpg,jpeg,png,webp,'.implode(',', array_keys(DocumentFile::MIMES)), 'mimetypes:image/jpeg,image/png,image/webp,'.implode(',', [...DocumentFile::MIMES, ...DocumentFile::CONTAINERS]), 'max:4096']]);
        foreach ($request->file('files') as $file) {
            MediaStore::put($file, 'media');
        }

        return back()->with('success', 'Berkas diunggah ke pustaka.');
    }

    public function mediaDestroy(Media $media)
    {
        if ($this->inUse($media->path)) {
            return back()->with('error', 'Berkas masih dipakai konten dan tidak dihapus.');
        }
        Storage::disk('public')->delete([$media->path, ...array_map(fn (int $w) => Img::variant($media->path, $w), Img::WIDTHS)]);
        $media->delete();

        return back()->with('success', 'Berkas dihapus.');
    }

    private function inUse(string $path): bool
    {
        $schema = Schema::getFacadeRoot();
        foreach (['news' => ['thumbnail', 'featured_image'], 'agendas' => ['poster'], 'services' => ['image', 'attachment'], 'galleries' => ['cover_image'], 'gallery_images' => ['image_path'], 'banners' => ['image'], 'stories' => ['photo'], 'achievements' => ['photo'], 'organizations' => ['logo'], 'organizational_positions' => ['photo'], 'external_links' => ['logo'], 'documents' => ['file_path'], 'announcements' => ['attachment'], 'website_settings' => ['value']] as $table => $columns) {
            foreach ($columns as $column) {
                if ($schema->hasColumn($table, $column) && \DB::table($table)->where($column, $path)->exists()) {
                    return true;
                }
            }
        }

        return false;
    }

    public function logs(Request $request)
    {
        return view('operator.logs', ['items' => ActivityLog::with('user')->when($request->query('q'), fn ($q, $t) => $q->where('description', 'like', "%{$t}%"))->latest('id')->paginate(30)->withQueryString()]);
    }

    public function trash()
    {
        return view('operator.trash', ['items' => Trash::all()]);
    }

    public function restore(string $section, int $id)
    {
        $resource = Registry::get($section);
        $item = $resource->model::onlyTrashed()->findOrFail($id);
        $item->restore();
        ActivityLogger::log("{$section}.restored", "Memulihkan {$resource->label}: {$resource->title($item)}", $item);

        return back()->with('success', 'Data dipulihkan.');
    }

    public function aspirations(Request $request)
    {
        return view('operator.aspirations.index', [
            'items' => Aspiration::when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
                ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w->where('ticket', 'like', "%{$t}%")->orWhere('body', 'like', "%{$t}%")))
                ->latest('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function aspiration(Aspiration $aspiration)
    {
        return view('operator.aspirations.show', ['item' => $aspiration]);
    }

    public function aspirationUpdate(Request $request, Aspiration $aspiration)
    {
        $data = $request->validate(['status' => 'required|in:'.implode(',', Aspiration::STATUS), 'reply' => 'nullable|string|max:5000']);
        $aspiration->update($data + ['replied_at' => filled($data['reply'] ?? null) ? now() : $aspiration->replied_at]);
        ActivityLogger::log('aspiration.updated', "Menanggapi tiket {$aspiration->ticket}", $aspiration);

        return back()->with('success', 'Tanggapan disimpan.');
    }

    public function attachment(Aspiration $aspiration)
    {
        abort_unless($aspiration->attachment && Storage::disk('local')->exists($aspiration->attachment), 404);

        return Storage::disk('local')->download($aspiration->attachment, "{$aspiration->ticket}.".pathinfo($aspiration->attachment, PATHINFO_EXTENSION));
    }

    public function account()
    {
        return view('operator.account');
    }

    public function accountUpdate(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => "required|email|max:255|unique:users,email,{$user->id}",
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => ['nullable', 'confirmed', Password::min(10)],
        ]);
        $user->fill(['name' => $data['name'], 'email' => $data['email']]);
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();
        ActivityLogger::log('account.updated', 'Memperbarui profil akun');

        return back()->with('success', 'Profil diperbarui.');
    }

    public function testLink(ExternalLink $link)
    {
        // Hanya alamat publik yang diperiksa agar tidak menjangkau jaringan internal.
        $host = parse_url($link->url, PHP_URL_HOST);
        $ip = $host ? gethostbyname($host) : '';
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            $result = 'Gagal: alamat tidak dapat ditemukan';
        } else {
            try {
                $status = Http::timeout(8)->withOptions(['allow_redirects' => false])->get($link->url)->status();
                $result = $status < 400 ? "Terbuka ({$status})" : "Gagal: kode {$status}";
            } catch (\Throwable) {
                $result = 'Gagal: tidak ada jawaban';
            }
        }
        $link->update(['checked_at' => now(), 'check_result' => $result]);

        return back()->with(str_starts_with($result, 'Gagal') ? 'error' : 'success', "{$link->name}: {$result}");
    }
}
