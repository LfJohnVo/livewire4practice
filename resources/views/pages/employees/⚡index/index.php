<?php

use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Computed;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\Employee;

$component = new #[Title('Employees')] class extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $department = '';
    public $status = '';
    public $perPage = 10;
    public $sortField = 'first_name';
    public $sortDirection = 'asc';

    public $selected = [];
    public $selectAll = false;
    public $importFile;

    //modal state
    public $showDeleteModal = false;
    public $employeeToDelete = null;

    public function render()
    {
        $employees = Employee::search($this->search)
        ->department($this->department)
        ->status($this->status)
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate($this->perPage);
        return view('pages.employees.index', compact('employees'));
    }

    //Query string for URL persistence
    protected $queryString = [
        'search' => ['except' => ''],
        'department' => ['except' => ''],
        'status' => ['except' => ''],
        'sortField' => ['except' => 'first_name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    #[Computed]
    public function employees()
    {
        return Employee::query()
        ->when($this->search, function($query) {
            $query->search($this->search);
        })
        ->when($this->department, function($query) {
            $query->department($this->department);
        })
        ->when($this->status, function($query) {
            $query->status($this->status);
        })
        ->orderBy($this->sortField, $this->sortDirection)
        ->paginate($this->perPage);
    }

    #[Computed]
    public function departments()
    {
        return Employee::select('department')->distinct()->pluck('department');
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    //updated lifecycle hook reset pagnation
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedDepartment()
    {
        $this->resetPage();
    }

    public function updatedStatus()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['search', 'department', 'status', 'sortField', 'sortDirection']);
        $this->resetPage();
    }

    //Bulk actions
    public function updatedSelectAll($value)
    {
        if ($value) {
            $this->selected = $this->employees()->pluck('id')->map(fn($id) => (string) $id)->toArray();
        } else {
            $this->selected = [];
        }
    }

    public function updatedSelected()
    {
        $this->selectAll = count($this->selected) === $this->employees->total();
    }

    public function deleteSelected()
    {
        Employee::destroy($this->selected);
        $this->reset(['selected', 'selectAll']);
        $this->resetPage();
    }

    public function confirmDelete($employeeId)
    {
        $this->employeeToDelete = $employeeId;
        $this->showDeleteModal = true;
    }

    public function deleteEmployee()
    {
        if($this->employeeToDelete){
            Employee::findOrFail($this->employeeToDelete)->delete();
            $this->showDeleteModal = false;
            $this->employeeToDelete = null;

            session()->flash('success', 'Employee deleted successfully');
        }
    }

    public function bulkDelete()
    {
        Employee::whereIn('id', $this->selected)->delete();
        $this->selected = [];
        $this->selectAll = false;

        session()->flash('success', 'Selected employees deleted successfully');
    }
};
