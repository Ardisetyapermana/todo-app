<div class="min-h-screen py-10 px-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="max-w-2xl mx-auto">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-4xl font-bold text-white mb-2 tracking-tight">✨ My Tasks</h1>
            <p class="text-purple-200 text-sm">Kelola tugasmu dengan mudah</p>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-3 mb-6">
            <div class="bg-white bg-opacity-20 backdrop-blur rounded-2xl p-4 text-center border border-white border-opacity-30">
                <p class="text-2xl font-bold text-white">{{ App\Models\Todo::count() }}</p>
                <p class="text-purple-200 text-xs mt-1">Total</p>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-blur rounded-2xl p-4 text-center border border-white border-opacity-30">
                <p class="text-2xl font-bold text-white">{{ App\Models\Todo::where('is_completed', false)->count() }}</p>
                <p class="text-purple-200 text-xs mt-1">Aktif</p>
            </div>
            <div class="bg-white bg-opacity-20 backdrop-blur rounded-2xl p-4 text-center border border-white border-opacity-30">
                <p class="text-2xl font-bold text-white">{{ App\Models\Todo::where('is_completed', true)->count() }}</p>
                <p class="text-purple-200 text-xs mt-1">Selesai</p>
            </div>
        </div>

        {{-- Form Tambah --}}
        <div class="bg-white rounded-3xl shadow-2xl p-6 mb-6">
            <h2 class="text-gray-700 font-semibold text-sm uppercase tracking-wider mb-4">Tambah Tugas Baru</h2>

            <input wire:model="title" type="text" placeholder="Apa yang perlu dikerjakan?"
                class="w-full border-0 bg-gray-50 rounded-2xl px-4 py-3 mb-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200" />

            <textarea wire:model="description" placeholder="Tambahkan deskripsi..."
                class="w-full border-0 bg-gray-50 rounded-2xl px-4 py-3 mb-3 text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200 resize-none" rows="2"></textarea>

        <div class="flex gap-3 mb-4 items-center">
    <div class="flex-1 relative">
    <select wire:model="priority"
        class="w-full appearance-none border border-gray-200 bg-white rounded-xl pl-10 pr-8 py-2.5 text-gray-600 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200 cursor-pointer shadow-sm">
            <option value="medium">Medium Priority</option>
            <option value="high">High Priority</option>
        </select>
        {{-- Icon kiri berubah sesuai pilihan --}}
        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none text-sm">
            @if($priority === 'low') 🟢
            @elseif($priority === 'medium') 🟡
            @else 🔴
            @endif
        </div>
        {{-- Chevron kanan --}}
        <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>

    <div class="flex-1 relative">
        <input wire:model="due_date" type="date"
            class="w-full appearance-none border-0 bg-gray-50 rounded-2xl pl-10 pr-4 py-3 text-gray-700 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200 cursor-pointer" />
        <div class="absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none">
            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
        </div>
    </div>
</div>

            <button wire:click="addTodo" wire:loading.attr="disabled"
                class="w-full py-3 rounded-2xl font-semibold text-white transition-all duration-200 active:scale-95"
                style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <span wire:loading.remove wire:target="addTodo">+ Tambah Tugas</span>
                <span wire:loading wire:target="addTodo">⏳ Menyimpan...</span>
            </button>

            @error('title')
                <p class="text-red-400 text-sm mt-2 text-center">⚠️ {{ $message }}</p>
            @enderror
        </div>

        {{-- Filter --}}
        <div class="flex gap-2 mb-4 bg-white bg-opacity-20 p-1.5 rounded-2xl border border-white border-opacity-30">
            @foreach(['all' => 'Semua', 'active' => 'Aktif', 'completed' => 'Selesai'] as $key => $label)
                <button wire:click="$set('filter', '{{ $key }}')"
                    class="flex-1 py-2 rounded-xl text-sm font-medium transition-all duration-200
                        {{ $filter === $key ? 'bg-white text-purple-700 shadow-md' : 'text-white hover:bg-white hover:bg-opacity-20' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- List Todo --}}
        <div class="space-y-3">
            @forelse($todos as $todo)
                <div class="bg-white rounded-3xl shadow-lg p-5 transition-all duration-300 hover:shadow-xl hover:-translate-y-0.5">

                    @if($editingId === $todo->id)
                        {{-- Mode Edit --}}
                        <div class="space-y-3">
                            <input wire:model="editTitle" type="text"
                                class="w-full border-0 bg-gray-50 rounded-2xl px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200" />
                            <textarea wire:model="editDescription"
                                class="w-full border-0 bg-gray-50 rounded-2xl px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-400 resize-none transition-all duration-200" rows="2"></textarea>
                            <div class="flex gap-3">
                                <select wire:model="editPriority"
                                    class="flex-1 border-0 bg-gray-50 rounded-2xl px-4 py-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200">
                                    <option value="low">🟢 Low</option>
                                    <option value="medium">🟡 Medium</option>
                                    <option value="high">🔴 High</option>
                                </select>
                                <input wire:model="due_date" type="date"
    class="w-full appearance-none border border-gray-200 bg-white rounded-xl pl-10 pr-4 py-2.5 text-gray-600 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-purple-400 transition-all duration-200 cursor-pointer shadow-sm" />
                            </div>
                            <div class="flex gap-2 pt-1">
                                <button wire:click="saveEdit"
                                    class="flex-1 py-2.5 rounded-2xl text-sm font-semibold text-white transition-all duration-200 active:scale-95"
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    ✅ Simpan
                                </button>
                                <button wire:click="cancelEdit"
                                    class="flex-1 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-2xl text-sm font-semibold transition-all duration-200 active:scale-95">
                                    ✖ Batal
                                </button>
                            </div>
                        </div>
                    @else
                        {{-- Mode View --}}
                        <div class="flex items-start gap-4">
                            {{-- Checkbox --}}
                            <button wire:click="toggleComplete({{ $todo->id }})"
                                class="mt-0.5 w-6 h-6 rounded-full border-2 flex items-center justify-center flex-shrink-0 transition-all duration-200
                                    {{ $todo->is_completed ? 'bg-purple-500 border-purple-500' : 'border-gray-300 hover:border-purple-400' }}">
                                @if($todo->is_completed)
                                    <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </button>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-gray-800 {{ $todo->is_completed ? 'line-through text-gray-400' : '' }} transition-all duration-200">
                                    {{ $todo->title }}
                                </p>
                                @if($todo->description)
                                    <p class="text-sm text-gray-500 mt-0.5">{{ $todo->description }}</p>
                                @endif
                                <div class="flex gap-2 mt-2 flex-wrap items-center">
                                    @php
                                        $priorityConfig = [
                                            'high' => ['bg-red-50 text-red-500', '🔴'],
                                            'medium' => ['bg-yellow-50 text-yellow-600', '🟡'],
                                            'low' => ['bg-green-50 text-green-600', '🟢'],
                                        ];
                                        [$cls, $icon] = $priorityConfig[$todo->priority];
                                    @endphp
                                    <span class="text-xs px-3 py-1 rounded-full font-medium {{ $cls }}">
                                        {{ $icon }} {{ ucfirst($todo->priority) }}
                                    </span>
                                    @if($todo->due_date)
                                        <span class="text-xs text-gray-400 flex items-center gap-1">
                                            📅 {{ $todo->due_date->format('d M Y') }}
                                        </span>
                                    @endif
                                    @if($todo->is_completed)
                                        <span class="text-xs px-3 py-1 rounded-full font-medium bg-purple-50 text-purple-500">
                                            ✨ Selesai
                                        </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex gap-1 flex-shrink-0">
                                <button wire:click="startEdit({{ $todo->id }})"
                                    class="w-8 h-8 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-400 hover:text-blue-600 flex items-center justify-center transition-all duration-200 active:scale-90">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="deleteTodo({{ $todo->id }})"
                                    class="w-8 h-8 rounded-xl bg-red-50 hover:bg-red-100 text-red-400 hover:text-red-600 flex items-center justify-center transition-all duration-200 active:scale-90">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-16">
                    <p class="text-5xl mb-4">🎯</p>
                    <p class="text-white font-semibold text-lg">Belum ada tugas!</p>
                    <p class="text-purple-200 text-sm mt-1">Tambahkan tugas pertamamu di atas</p>
                </div>
            @endforelse
        </div>

        {{-- Footer --}}
        @if($todos->count() > 0)
            <p class="text-center text-purple-200 text-xs mt-6">
                {{ $todos->where('is_completed', true)->count() }} dari {{ $todos->count() }} tugas selesai
            </p>
        @endif

    </div>
</div>