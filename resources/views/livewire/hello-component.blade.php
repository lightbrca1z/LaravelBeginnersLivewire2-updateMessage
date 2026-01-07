<div class="bg-white rounded-lg shadow-xs">
    <div class="mb-6">
        <p class="text-sm text-zinc-500 mb-2">This is livewire component.</p>
        <h1 class="text-2xl font-semibold text-zinc-900">{{ $message }}</h1>
    </div>
    
    <div class="mt-6">
        <button 
            type="button"
            wire:click="updateMessage" 
            class="w-fit px-5 py-2 bg-[#2563eb] text-white rounded-md font-medium hover:bg-[#1d4ed8] active:bg-[#1e40af] transition-colors duration-200 cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#2563eb] focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed"
            style="background-color: #2563eb;"
        >
            Update Message
        </button>
    </div>
</div>
