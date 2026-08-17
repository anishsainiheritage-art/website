<div class="fi-wi-stats-overview-stat relative flex items-center p-4 bg-white rounded-xl shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
    <div class="flex items-center gap-4 w-full">
        <!-- Icon -->
        <div class="flex-shrink-0 flex items-center justify-center w-12 h-12 rounded-full" style="background-color: rgba(201, 160, 99, 0.1); color: #c9a063;">
            @if ($getIcon())
                <x-filament::icon
                    :icon="$getIcon()"
                    class="w-6 h-6"
                />
            @endif
        </div>

        <!-- Content -->
        <div class="flex flex-col flex-1">
            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
                {{ $getLabel() }}
            </span>
            <span class="text-3xl font-semibold text-gray-950 dark:text-white leading-tight mt-1">
                {{ $getValue() }}
            </span>
            
            @if ($getDescription())
                <div class="flex items-center gap-1 mt-1 text-sm font-medium" style="color: {{ $getColor() === 'success' ? '#10b981' : ($getColor() === 'danger' ? '#ef4444' : '#6b7280') }}">
                    @if ($getDescriptionIcon())
                        <x-filament::icon
                            :icon="$getDescriptionIcon()"
                            class="w-4 h-4"
                        />
                    @endif
                    <span>{{ $getDescription() }}</span>
                </div>
            @endif
        </div>
    </div>
</div>
