<?php

namespace App\Livewire\Admin;

use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Department')]
#[Layout('layouts.app')]
class DepartmentManagement extends Component
{
    use WithPagination;

    // ── Filters ───────────────────────────────────────────────────────────────
    public string $search       = '';
    public string $statusFilter = '';

    // ── Modal ─────────────────────────────────────────────────────────────────
    public bool    $showModal = false;
    public string  $modalMode = 'create';   // create | edit
    public ?string $editId    = null;

    // ── Form ──────────────────────────────────────────────────────────────────
    public array $form = [
        'code'        => '',
        'name'        => '',
        'description' => '',
        'is_active'   => true,
    ];

    // ── Delete ────────────────────────────────────────────────────────────────
    public bool    $deleteModal = false;
    public ?string $deleteId    = null;

    // ─────────────────────────────────────────────────────────────────────────

    public function updatingSearch(): void       { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }

    // ── Modal ─────────────────────────────────────────────────────────────────
    public function openModal(?string $id = null): void
    {
        $this->resetValidation();

        if ($id) {
            $dept            = Department::findOrFail($id);
            $this->modalMode = 'edit';
            $this->editId    = $id;
            $this->form      = [
                'code'        => $dept->code,
                'name'        => $dept->name,
                'description' => $dept->description ?? '',
                'is_active'   => $dept->is_active,
            ];
        } else {
            $this->modalMode = 'create';
            $this->editId    = null;
            $this->form      = [
                'code'        => '',
                'name'        => '',
                'description' => '',
                'is_active'   => true,
            ];
        }

        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetValidation();
    }

    // ── Validation ────────────────────────────────────────────────────────────
    protected function rules(): array
    {
        $uniqueCode = 'unique:departments,code';

        if ($this->modalMode === 'edit' && $this->editId) {
            $uniqueCode .= ',' . $this->editId;
        }

        return [
            'form.code'        => "required|string|max:10|{$uniqueCode}|regex:/^[A-Z0-9]+$/",
            'form.name'        => 'required|string|max:100',
            'form.description' => 'nullable|string|max:500',
            'form.is_active'   => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'form.code.required' => 'Department code is required.',
            'form.code.unique'   => 'The code has already been taken.',
            'form.code.regex'    => 'The code may only contain uppercase letters and numbers.',
            'form.code.max'      => 'The code may not be greater than 10 characters.',
            'form.name.required' => 'Department name is required.',
        ];
    }

    // ── CRUD ──────────────────────────────────────────────────────────────────
    public function create(): void
    {
        $this->validate();

        Department::create([
            'code'        => strtoupper($this->form['code']),
            'name'        => $this->form['name'],
            'description' => $this->form['description'] ?: null,
            'is_active'   => $this->form['is_active'],
        ]);

        $this->closeModal();
        $this->resetPage();
        $this->dispatch('toast', message: 'Department successfully added.', type: 'success');
    }

    public function update(): void
    {
        $this->validate();

        Department::findOrFail($this->editId)->update([
            'code'        => strtoupper($this->form['code']),
            'name'        => $this->form['name'],
            'description' => $this->form['description'] ?: null,
            'is_active'   => $this->form['is_active'],
        ]);

        $this->closeModal();
        $this->dispatch('toast', message: 'Department successfully updated.', type: 'success');
    }

    public function toggleActive(string $id): void
    {
        $dept            = Department::findOrFail($id);
        $dept->is_active = !$dept->is_active;
        $dept->save();

        $label = $dept->is_active ? 'enabled' : 'disabled';
        $this->dispatch('toast', message: "Department {$label}.", type: 'info');
    }

    public function confirmDelete(string $id): void
    {
        $this->deleteId    = $id;
        $this->deleteModal = true;
    }

    public function delete(): void
    {
        Department::findOrFail($this->deleteId)->delete();

        $this->deleteModal = false;
        $this->deleteId    = null;

        $this->dispatch('toast', message: 'Department successfully deleted.', type: 'error');
    }

    // ── Render ────────────────────────────────────────────────────────────────
    public function render(): \Illuminate\View\View
    {
        $departments = Department::query()
            ->when($this->search, fn($q) =>
                $q->where(fn($q) =>
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('code', 'like', "%{$this->search}%")
                ))
            ->when($this->statusFilter !== '', fn($q) =>
                $q->where('is_active', (bool) $this->statusFilter)
            )
            ->latest()
            ->paginate(10);

        return view('livewire.admin.department-management', [
            'departments' => $departments,
            'total'       => Department::count(),
        ]);
    }
}