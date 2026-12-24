<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Concerns\RendersViews;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\AdminResources;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
class ResourceController extends Controller
{
    use RendersViews;

    private function config(string $resource, Request $request): array
    {
        $config = AdminResources::get($resource);
        abort_if($config === null, 404);
        if (!empty($config['admin_only'])) {
            abort_unless($request->user()?->isAdmin(), 403, 'Only admins can manage this section.');
        }
        return $config;
    }

    public function index(Request $request, string $resource)
    {
        $config = $this->config($resource, $request);
        $model = $config['model'];
        $query = $model::query();
        if (in_array('sort', (new $model)->getFillable(), true)) $query->orderBy('sort');
        return $this->renderView('admin.resource.index', [
            'resource' => $resource, 'config' => $config,
            'items' => $query->latest('id')->paginate(20),
        ]);
    }

    public function create(Request $request, string $resource)
    {
        $config = $this->config($resource, $request);
        return $this->renderView('admin.resource.form', $this->formData($resource, $config, null));
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource, $request);
        $data = $this->validated($request, $config, null);
        $config['model']::create($data);
        return redirect()->route('admin.index', $resource)->with('success', $config['label'] . ': created.');
    }

    public function edit(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource, $request);
        $item = $config['model']::findOrFail($id);
        if ($resource === 'clients') $item->load(['milestones', 'files', 'messages.user', 'user']);
        return $this->renderView('admin.resource.form', $this->formData($resource, $config, $item));
    }

    public function update(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource, $request);
        $item = $config['model']::findOrFail($id);
        $item->update($this->validated($request, $config, $item));
        return redirect()->route('admin.index', $resource)->with('success', $config['label'] . ': updated.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $config = $this->config($resource, $request);
        $config['model']::findOrFail($id)->delete();
        return redirect()->route('admin.index', $resource)->with('success', $config['label'] . ': deleted.');
    }

    private function formData(string $resource, array $config, $item): array
    {
        return [
            'resource' => $resource, 'config' => $config, 'fields' => $config['fields'], 'item' => $item,
            // Helper lists for form selects (e.g. choosing the client for a client project)
            'clientUsers' => $resource === 'clients' ? User::where('role', 'client')->orderBy('name')->get() : collect(),
        ];
    }

    private function validated(Request $request, array $config, $item): array
    {
        $rules = [];
        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            $required = !empty($field['required']);
            // Password is required only when creating a user.
            if ($field['type'] === 'password') $required = $item === null;
            $rule = [$required ? 'required' : 'nullable'];
            $rule[] = match ($field['type']) {
                'number' => 'integer',
                'checkbox' => 'boolean',
                'email' => 'email',
                'url' => 'url',
                'datetime' => 'date',
                'json' => 'nullable', // string or array, normalized below
                'select' => Rule::in($field['options'] ?? []),
                default => 'string',
            };
            if ($name === 'email' && $config['model'] === User::class) {
                $rule[] = Rule::unique('users', 'email')->ignore($item?->id);
            }
            if ($name === 'slug') {
                $table = (new $config['model'])->getTable();
                $rule[] = Rule::unique($table, 'slug')->ignore($item?->id);
            }
            if ($name === 'user_id') $rule[] = 'exists:users,id';
            if ($name === 'rating') $rule[] = 'between:1,5';
            if ($name === 'progress') $rule[] = 'between:0,100';
            $rules[$name] = array_values(array_unique($rule, SORT_REGULAR));
        }
        // JSON fields may arrive as array (API) or string (form): allow both.
        foreach ($config['fields'] as $field) {
            if ($field['type'] === 'json') $rules[$field['name']] = ['nullable'];
        }
        $data = $request->validate($rules);

        foreach ($config['fields'] as $field) {
            $name = $field['name'];
            if ($field['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($field['type'] === 'json') {
                $data[$name] = $this->normalizeJson($request->input($name));
            } elseif ($field['type'] === 'number') {
                $data[$name] = isset($data[$name]) && $data[$name] !== null ? (int) $data[$name] : null;
            } elseif ($field['type'] === 'password') {
                if (empty($data[$name])) unset($data[$name]);
                else $data[$name] = Hash::make($data[$name]);
            }
        }
        // Auto-slug from title/name when blank.
        $names = array_column($config['fields'], 'name');
        if (in_array('slug', $names, true) && empty($data['slug'])) {
            $base = $data['title'] ?? $data['name'] ?? ($item->title ?? 'item');
            $data['slug'] = $this->uniqueSlug($config['model'], Str::slug($base), $item?->id);
        }
        // Non-nullable numeric columns get sane defaults when left blank.
        foreach (['sort' => 0, 'rating' => 5, 'progress' => 0] as $col => $default) {
            if (array_key_exists($col, $data) && $data[$col] === null) $data[$col] = $default;
        }
        return $data;
    }

    private function normalizeJson(mixed $value): ?array
    {
        if ($value === null || $value === '') return null;
        if (is_array($value)) return array_values(array_filter(array_map(fn ($v) => is_string($v) ? trim($v) : $v, $value), fn ($v) => $v !== '' && $v !== null));
        $decoded = json_decode($value, true);
        if (is_array($decoded)) return $decoded;
        $lines = preg_split('/\r\n|\r|\n/', $value);
        return array_values(array_filter(array_map('trim', $lines), fn ($v) => $v !== ''));
    }

    private function uniqueSlug(string $model, string $slug, ?int $ignoreId): string
    {
        $base = $slug !== '' ? $slug : 'item';
        $candidate = $base; $i = 2;
        while ($model::where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base . '-' . $i++;
        }
        return $candidate;
    }
}
