<x-filament-widgets::widget>
    <style>
        .stats-grid-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            width: 100%;
        }
        @media (max-width: 1024px) {
            .stats-grid-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (max-width: 640px) {
            .stats-grid-container {
                grid-template-columns: 1fr;
            }
        }
        .stat-card-luxury {
            background: #ffffff;
            border-radius: 12px;
            padding: 20px 22px;
            border: 1px solid #eedec7;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.25s ease-in-out;
        }
        .stat-card-luxury:hover {
            transform: translateY(-3px);
            border-color: #c9a063;
            box-shadow: 0 10px 25px rgba(201, 160, 99, 0.15);
        }
        .stat-icon-wrapper {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: linear-gradient(135deg, #faf4eb 0%, #f4e4cd 100%);
            border: 1px solid #e7d2b4;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b38443;
            flex-shrink: 0;
        }
    </style>

    <div class="stats-grid-container">
        @foreach ($this->getCachedStats() as $stat)
            <div class="stat-card-luxury">
                <!-- Large Circular Icon -->
                <div class="stat-icon-wrapper">
                    @if ($icon = $stat->getIcon())
                        <x-filament::icon
                            :icon="$icon"
                            class="w-7 h-7"
                        />
                    @endif
                </div>

                <!-- Text Content -->
                <div style="display: flex; flex-direction: column; flex: 1; min-width: 0;">
                    <span style="font-size: 11px; font-weight: 700; color: #8c7866; text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        {{ $stat->getLabel() }}
                    </span>
                    <span style="font-size: 28px; font-weight: 800; color: #1a1615; margin-top: 2px; line-height: 1.1;">
                        {{ $stat->getValue() }}
                    </span>
                    
                    @if ($description = $stat->getDescription())
                        @php
                            $color = $stat->getColor() ?? 'gray';
                            $hex = match($color) {
                                'success' => '#10b981',
                                'danger' => '#ef4444',
                                default => '#6b7280',
                            };
                        @endphp
                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 5px; font-size: 12px; font-weight: 600; color: {{ $hex }};">
                            @if ($descIcon = $stat->getDescriptionIcon())
                                <x-filament::icon
                                    :icon="$descIcon"
                                    class="w-4 h-4"
                                />
                            @endif
                            <span>{{ $description }}</span>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-filament-widgets::widget>
