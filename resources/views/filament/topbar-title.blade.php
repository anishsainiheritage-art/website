<div x-data="{ title: document.title.split(' - ')[0] }" 
     x-on:livewire:navigated.window="setTimeout(() => { title = document.title.split(' - ')[0] }, 10)"
     class="flex items-center">
    <h1 class="text-xl md:text-2xl font-serif text-gray-900 ml-2" 
        style="font-family: 'Times New Roman', serif; margin-left: 0.5rem;"
        x-text="title">
    </h1>
</div>
