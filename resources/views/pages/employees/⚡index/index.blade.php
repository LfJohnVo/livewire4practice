<div class="px-4 sm-px-6 lg:px-8">
    {{-- header --}}
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-gray-900">Employees</h1>
            <p class="mt-2 text-sm text-gray-700">A list of all the employees including their name, email and phone
                number.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none flex flex-wrap items-center gap-2">
            <!-- Export / Import Actions -->
            <button wire:click="exportExcel"
                class="block rounded-md bg-green-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-green-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-green-600">
                Export Excel
            </button>
            <button wire:click="exportPdf"
                class="block rounded-md bg-red-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                Export PDF
            </button>

            <label
                class="block rounded-md bg-yellow-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-yellow-500 cursor-pointer focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-yellow-600">
                Import Excel
                <input type="file" wire:model.live="importFile" class="hidden" accept=".xlsx,.xls,.csv">
            </label>

            <button href="#"
                class="block rounded-md bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Add employee
            </button>
        </div>
    </div>

    <!-- Progress Bar for Uploads & General Actions -->
    <div x-data="{ uploading: false, progress: 0 }" x-on:livewire-upload-start="uploading = true"
        x-on:livewire-upload-finish="uploading = false; progress = 0;" x-on:livewire-upload-error="uploading = false"
        x-on:livewire-upload-progress="progress = $event.detail.progress" class="mt-4">
        
        <!-- Upload Progress -->
        <div x-show="uploading" x-cloak>
            <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                <div class="bg-indigo-600 h-2.5 rounded-full transition-all duration-300"
                    x-bind:style="`width: ${progress}%`"></div>
            </div>
            <div class="text-sm text-gray-500 mt-1" x-text="`Uploading: ${progress}%`"></div>
        </div>

        <!-- General Action Progress -->
        <div x-show="!uploading" x-cloak>
            <div wire:loading class="w-full transition-all duration-300">
                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                    <div class="bg-indigo-600 h-2.5 rounded-full w-full animate-pulse"></div>
                </div>
                <div class="text-sm text-gray-500 mt-1">Processing action...</div>
            </div>
        </div>
    </div>

    <!-- Bulk Actions Toolbar -->
    @if (count($selected) > 0)
        <div
            class="mt-4 bg-indigo-50 p-3 rounded-md shadow-sm border border-indigo-100 flex items-center justify-between transition-all">
            <span class="text-sm font-medium text-indigo-700">{{ count($selected) }} employees selected</span>
            <button wire:click="bulkDelete" wire:confirm="Are you sure you want to delete these employees?"
                class="rounded-md bg-red-600 px-3 py-1.5 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                Delete Selected
            </button>
        </div>
    @endif

    {{-- Search Bar --}}
    <div class="mt-4 sm:flex sm:items-center sm:justify-between">
        <div class="w-full sm:max-w-xs relative rounded-md shadow-sm">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <input type="text" wire:model.live.debounce.300ms="search" id="search" class="block w-full rounded-md border-0 py-1.5 pl-10 text-gray-900 ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6" placeholder="Search employees...">
        </div>
    </div>

    {{-- table --}}
    <div class="mt-8 flow-root">
        <div class="-mx-4 -my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="py-3.5 pl-4 pr-3 sm:pl-6 w-12 text-center text-sm font-semibold text-gray-900">
                                    <input type="checkbox" wire:model.live="selectAll"
                                        class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                </th>
                                <th scope="col" class="py-3.5 px-3 text-left text-sm font-semibold text-gray-900">
                                    Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Email</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Phone</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Department</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Position</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Salary</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Hire Date</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">
                                    Status</th>
                                <th scope="col"
                                    class="relative py-3.5 pl-3 pr-4 text-center text-sm font-semibold text-gray-900 sm:pr-6">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach ($employees as $employee)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 sm:pl-6 text-center">
                                        <input type="checkbox" wire:model.live="selected" value="{{ $employee->id }}" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                                    </td>
                                    <td class="whitespace-nowrap py-4 px-3 text-sm font-medium text-gray-900">
                                        {{ $employee->full_name }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->email }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->phone }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->department }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->position }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">${{ is_numeric($employee->salary) ? number_format((float)$employee->salary, 2) : $employee->salary }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">{{ $employee->hire_date }}</td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ $employee->status === 'active' ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10' }}">
                                            {{ ucfirst($employee->status) }}
                                        </span>
                                    </td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex items-center justify-end space-x-3">
                                            <a href="#" class="text-indigo-600 hover:text-indigo-900 font-semibold">Edit</a>
                                            <button wire:click="confirmDelete({{ $employee->id }})" class="text-red-600 hover:text-red-900 font-semibold">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- pagination --}}
    <div class="mt-4">
        {{ $employees->links() }}
    </div>

    {{-- add flash notifications --}}
    @if (session()->has('success'))
        <div class="mt-4 bg-green-50 border border-green-200 rounded-md p-3">
            <p class="text-sm text-green-700">{{ session('success') }}</p>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mt-4 bg-red-50 border border-red-200 rounded-md p-3">
            <p class="text-sm text-red-700">{{ session('error') }}</p>
        </div>
    @endif

</div>
