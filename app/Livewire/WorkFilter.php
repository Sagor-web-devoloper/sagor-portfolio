<?php
namespace App\Livewire;
use App\Models\Project;
use Livewire\Component;

class WorkFilter extends Component
{
    public string $category = '';
    public string $search = '';

    public function render()
    {
        $projects = Project::query()
            ->when($this->category !== '', fn ($q) => $q->where('category', $this->category))
            ->when(trim($this->search) !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . trim($this->search) . '%')
                ->orWhere('summary', 'like', '%' . trim($this->search) . '%')
                ->orWhere('category', 'like', '%' . trim($this->search) . '%')))
            ->orderBy('sort')->get();

        return view('livewire.work-filter', [
            'projects' => $projects,
            'categories' => Project::whereNotNull('category')->distinct()->pluck('category'),
        ]);
    }
}
