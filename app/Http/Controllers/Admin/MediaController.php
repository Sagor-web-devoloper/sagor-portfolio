<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class MediaController extends Controller
{
    use RendersViews;
    public function index()
    {
        return $this->renderView('admin.media', ['media' => Media::latest()->paginate(30)]);
    }
    public function store(Request $request)
    {
        $request->validate([
            // Images only, max 5MB. SVG excluded to avoid stored-XSS via scripted SVG.
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
            'name' => ['nullable', 'string', 'max:160'],
        ]);
        $file = $request->file('file');
        $path = $file->store('media', 'public');
        Media::create([
            'name' => $request->string('name')->toString() ?: $file->getClientOriginalName(),
            'path' => $path,
            'mime' => $file->getMimeType(),
        ]);
        return back()->with('success', 'Image uploaded.');
    }
    public function destroy(Media $media)
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();
        return back()->with('success', 'Media deleted.');
    }
}
